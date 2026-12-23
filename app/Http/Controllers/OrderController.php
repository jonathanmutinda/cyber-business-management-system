<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\DesignPrinting;
use App\Models\Education;
use App\Models\ECitizen;
use App\Models\Government;
use App\Models\TSC;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request, MpesaService $mpesaService)
    {
        /*
        |--------------------------------------------------------------------------
        | STEP 1: Validate POS input
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:20'],

            'items' => ['required', 'array', 'min:1'],

            'items.*.catalogue_type' => [
                'required',
                'in:product,design_printing,education,ecitizen,government,tsc',
            ],

            'items.*.catalogue_item_id' => [
                'required',
                'integer',
                'min:1',
            ],

            'items.*.selection' => ['required', 'string'],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'items.*.quoted_unit_price' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'payments.cash' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'payments.mpesa' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);

        $cashAmount = (float) ($validated['payments']['cash'] ?? 0);
        $mpesaAmount = (float) ($validated['payments']['mpesa'] ?? 0);

        /*
        |--------------------------------------------------------------------------
        | STEP 2: Validate payment details
        |--------------------------------------------------------------------------
        */

        if ($mpesaAmount > 0 && empty($validated['customer_phone'])) {
            throw ValidationException::withMessages([
                'customer_phone' => 'A customer phone number is required for M-PESA payment.',
            ]);
        }

        // Daraja STK Push accepts whole-shilling amounts.
        if ($mpesaAmount > 0 && floor($mpesaAmount) != $mpesaAmount) {
            throw ValidationException::withMessages([
                'payments.mpesa' => 'M-PESA payment must be a whole amount in Kenyan shillings.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 3: Create order and payment records
        |--------------------------------------------------------------------------
        |
        | STK Push is deliberately NOT initiated inside this transaction.
        | We first commit the order and pending payment to the database.
        |
        */

        $result = DB::transaction(function () use (
            $validated,
            $cashAmount,
            $mpesaAmount
        ) {

            $preparedItems = [];
            $mpesaPayment = null;
            $subtotal = 0;
            $reservedProductQuantities = [];

            /*
            |--------------------------------------------------------------------------
            | Verify catalogue items and stock
            |--------------------------------------------------------------------------
            */

            foreach ($validated['items'] as $itemData) {

                $type = $itemData['catalogue_type'];
                $itemId = (int) $itemData['catalogue_item_id'];
                $quantity = (int) $itemData['quantity'];

                $model = match ($type) {
                    'product' => Product::class,
                    'design_printing' => DesignPrinting::class,
                    'education' => Education::class,
                    'ecitizen' => ECitizen::class,
                    'government' => Government::class,
                    'tsc' => TSC::class,
                };

                $query = $model::query();

                if ($type === 'product') {
                    $query->lockForUpdate();
                }

                if ($type === 'design_printing') {
                    $query->where('is_active', true);
                }

                $catalogueItem = $query->find($itemId);

                if (!$catalogueItem) {
                    throw ValidationException::withMessages([
                        'items' => 'One or more selected items are unavailable. Refresh the page and try again.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Product availability and stock validation
                |--------------------------------------------------------------------------
                */

                if ($type === 'product') {

                    if (!$catalogueItem->is_active) {
                        throw ValidationException::withMessages([
                            'items' => $catalogueItem->name . ' is inactive.',
                        ]);
                    }

                    $reservedProductQuantities[$itemId] =
                        ($reservedProductQuantities[$itemId] ?? 0) + $quantity;

                    if (
                        $catalogueItem->stock_quantity <
                        $reservedProductQuantities[$itemId]
                    ) {
                        throw ValidationException::withMessages([
                            'items' => 'Insufficient stock for ' .
                                $catalogueItem->name .
                                '. Available quantity: ' .
                                max(
                                    0,
                                    $catalogueItem->stock_quantity -
                                    ($reservedProductQuantities[$itemId] - $quantity)
                                ),
                        ]);
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Determine authoritative unit price
                |--------------------------------------------------------------------------
                */

                if ($type === 'design_printing') {

                    $minimumQuantity = (int) $catalogueItem->minimum_quantity;

                    if ($quantity < $minimumQuantity) {
                        throw ValidationException::withMessages([
                            'items' => $catalogueItem->name .
                                ' requires a minimum quantity of ' .
                                $minimumQuantity . '.',
                        ]);
                    }

                    if ($catalogueItem->pricing_type === 'quotation') {
                        $unitPrice = (float) $itemData['quoted_unit_price'];
                    } else {
                        $unitPrice = (float) $catalogueItem->price;
                    }

                } else {

                    $unitPrice = (float) $catalogueItem->price;

                }

                if ($unitPrice <= 0) {
                    throw ValidationException::withMessages([
                        'items' => 'Invalid price for ' . $catalogueItem->name . '.',
                    ]);
                }

                $lineTotal = $unitPrice * $quantity;

                $subtotal += $lineTotal;

                $preparedItems[] = [
                    'type' => $type,
                    'id' => $itemId,
                    'name' => $catalogueItem->name,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | Validate combined payment amount
            |--------------------------------------------------------------------------
            */

            if (($cashAmount + $mpesaAmount) > $subtotal) {
                throw ValidationException::withMessages([
                    'payments' => 'The combined payment cannot exceed the order total.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Calculate completed payments only
            |--------------------------------------------------------------------------
            */

            $amountPaid = $cashAmount;

            $balanceDue = max($subtotal - $amountPaid, 0);

            $paymentStatus = match (true) {
                $amountPaid >= $subtotal => 'paid',
                $amountPaid > 0 => 'partial',
                default => 'pending',
            };

            /*
            |--------------------------------------------------------------------------
            | Create order
            |--------------------------------------------------------------------------
            */

            $order = Order::create([
                'order_number' => 'SK-' . now()->format('Ymd') . '-' .
                    Str::upper(Str::random(6)),

                'customer_name' => $validated['customer_name'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,

                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'total_amount' => $subtotal,

                'amount_paid' => $amountPaid,
                'balance_due' => $balanceDue,

                'payment_status' => $paymentStatus,

                'created_by' => auth()->id(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | Save order items and reduce stock
            |--------------------------------------------------------------------------
            */

            foreach ($preparedItems as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'catalogue_type' => $item['type'],
                    'catalogue_item_id' => $item['id'],
                    'item_name' => $item['name'],
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'line_total' => $item['line_total'],
                ]);

                if ($item['type'] === 'product') {
                    Product::whereKey($item['id'])
                        ->decrement('stock_quantity', $item['quantity']);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Save completed cash payment
            |--------------------------------------------------------------------------
            */

            if ($cashAmount > 0) {

                Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => 'cash',
                    'amount' => $cashAmount,
                    'status' => 'completed',
                    'paid_at' => now(),
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Save pending M-PESA payment
            |--------------------------------------------------------------------------
            */

            if ($mpesaAmount > 0) {

                $mpesaPayment = Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => 'mpesa',
                    'amount' => $mpesaAmount,
                    'status' => 'pending',
                    'phone_number' => $validated['customer_phone'],
                ]);
            }

            return [
                'order' => $order,
                'mpesa_payment' => $mpesaPayment,
            ];

        });

        /*
        |--------------------------------------------------------------------------
        | STEP 4: Retrieve committed records
        |--------------------------------------------------------------------------
        */

        $order = $result['order'];
        $mpesaPayment = $result['mpesa_payment'];

        /*
        |--------------------------------------------------------------------------
        | STEP 5: Initiate M-PESA STK Push
        |--------------------------------------------------------------------------
        |
        | This runs only after the database transaction commits.
        |
        */

        if ($mpesaPayment) {

            try {

                $callbackUrl = config('services.daraja.callback_url');

                if (empty($callbackUrl) || !str_starts_with($callbackUrl, 'https://')) {
                    throw new \RuntimeException(
                        'A valid public HTTPS M-PESA callback URL has not been configured.'
                    );
                }

                $response = $mpesaService->initiateStkPush(
                    $mpesaPayment->phone_number,
                    (int) $mpesaPayment->amount,
                    $order->order_number,
                    'Payment for ' . $order->order_number,
                    $callbackUrl
                );

                /*
                |--------------------------------------------------------------------------
                | Check Safaricom response
                |--------------------------------------------------------------------------
                */

                if (
                    (string) ($response['ResponseCode'] ?? '') !== '0' ||
                    empty($response['CheckoutRequestID']) ||
                    empty($response['MerchantRequestID'])
                ) {

                    $mpesaPayment->update([
                        'status' => 'failed',
                        'result_description' => $response['ResponseDescription']
                            ?? 'Safaricom did not accept the STK Push request.',
                    ]);

                    Log::warning('M-PESA STK Push was not accepted.', [
                        'order_id' => $order->id,
                        'payment_id' => $mpesaPayment->id,
                        'response' => $response,
                    ]);

                    return redirect()
                        ->route('pos.index')
                        ->with(
                            'error',
                            'Order created, but Safaricom could not initiate the M-PESA payment. Please check the transaction before retrying.'
                        );
                }

                /*
                |--------------------------------------------------------------------------
                | Save Safaricom request identifiers
                |--------------------------------------------------------------------------
                */

                $mpesaPayment->update([
                    'merchant_request_id' => $response['MerchantRequestID'],
                    'checkout_request_id' => $response['CheckoutRequestID'],
                    'result_description' => $response['ResponseDescription'] ?? 'STK Push sent successfully.',
                ]);

                Log::info('M-PESA STK Push initiated.', [
                    'order_id' => $order->id,
                    'payment_id' => $mpesaPayment->id,
                    'checkout_request_id' => $response['CheckoutRequestID'],
                ]);

                return redirect()
                    ->route('pos.index')
                    ->with(
                        'success',
                        'Order ' . $order->order_number .
                        ' created. An M-PESA payment prompt has been sent to ' .
                        $mpesaPayment->phone_number .
                        '. Please ask the customer to enter their PIN.'
                    );

            } catch (\Throwable $e) {

                Log::error('M-PESA STK Push initiation error.', [
                    'order_id' => $order->id,
                    'payment_id' => $mpesaPayment->id,
                    'message' => $e->getMessage(),
                ]);

                // Keep the payment pending because the request outcome
                // may be uncertain if the connection failed.

                $mpesaPayment->update([
                    'result_description' => 'STK Push initiation could not be confirmed. ' .
                        $e->getMessage(),
                ]);

                return redirect()
                    ->route('pos.index')
                    ->with(
                        'error',
                        'Order created, but the M-PESA request could not be confirmed. Check the payment record before attempting another request.'
                    );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 6: Cash-only order response
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('pos.index')
            ->with(
                'success',
                'Order ' . $order->order_number . ' was created successfully.'
            );
    }
}
