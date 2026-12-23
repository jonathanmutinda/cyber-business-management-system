<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MpesaCallbackController extends Controller
{
    public function handle(Request $request)
    {
        $callback = $request->input('Body.stkCallback');

        if (!is_array($callback)) {
            Log::warning('Invalid M-PESA callback received.');

            return response()->json([
                'ResultCode' => 1,
                'ResultDesc' => 'Invalid callback data.',
            ], 400);
        }

        $checkoutRequestId = $callback['CheckoutRequestID'] ?? null;

        if (!is_string($checkoutRequestId) || $checkoutRequestId === '') {
            Log::warning('M-PESA callback missing CheckoutRequestID.');

            return response()->json([
                'ResultCode' => 1,
                'ResultDesc' => 'Missing checkout request ID.',
            ], 400);
        }

        try {
            DB::transaction(function () use ($callback, $checkoutRequestId) {

                $payment = Payment::where(
                    'checkout_request_id',
                    $checkoutRequestId
                )->lockForUpdate()->first();

                if (!$payment) {
                    Log::warning('M-PESA callback payment not found.', [
                        'checkout_request_id' => $checkoutRequestId,
                    ]);

                    return;
                }

                if ($payment->payment_method !== 'mpesa') {
                    Log::warning('M-PESA callback received for non-M-PESA payment.', [
                        'payment_id' => $payment->id,
                    ]);

                    return;
                }

                // Prevent duplicate processing of terminal payment statuses.
                if (in_array($payment->status, ['completed', 'failed'], true)) {
                    return;
                }

                if (
    !isset($callback['ResultCode']) ||
    !is_numeric($callback['ResultCode']) ||
    (string) (int) $callback['ResultCode'] !== (string) $callback['ResultCode']
) {
    Log::warning('Invalid M-PESA result code.', [
        'checkout_request_id' => $checkoutRequestId,
    ]);

    return response()->json([
        'ResultCode' => 1,
        'ResultDesc' => 'Invalid result code.',
    ], 400);
}

$resultCode = (int) $callback['ResultCode'];

                $resultDescription = $callback['ResultDesc']
                    ?? 'Unknown M-PESA result.';

                // Save the callback information before further validation.
                $payment->result_code = $resultCode;
                $payment->result_description = $resultDescription;
                $payment->callback_payload = json_encode($callback);

                // Verify the merchant request ID when available.
                $callbackMerchantId = $callback['MerchantRequestID'] ?? null;

                if (
                    $payment->merchant_request_id &&
                    $callbackMerchantId !== $payment->merchant_request_id
                ) {
                    $payment->result_description =
                        'Merchant request ID mismatch.';

                    $payment->save();

                    Log::warning('M-PESA merchant request ID mismatch.', [
                        'payment_id' => $payment->id,
                    ]);

                    return;
                }

                if ($resultCode === 0) {

                    $metadata = collect(
                        $callback['CallbackMetadata']['Item'] ?? []
                    )->keyBy('Name');

                    $receiptNumber = $metadata->get('MpesaReceiptNumber')['Value'] ?? null;

                    $amountReceived = (float) (
                        $metadata->get('Amount')['Value'] ?? 0
                    );

                    if (!$receiptNumber || $amountReceived <= 0) {

                        $payment->result_description =
                            'Successful callback received, but payment metadata is incomplete.';

                        $payment->save();

                        Log::error('Incomplete M-PESA success callback.', [
                            'checkout_request_id' => $checkoutRequestId,
                        ]);

                        return;
                    }

                    // Verify the received amount.
                    if (
                        round($amountReceived, 2) !==
                        round((float) $payment->amount, 2)
                    ) {
                        $payment->result_description =
                            'Payment amount mismatch. Manual reconciliation required.';

                        $payment->save();

                        Log::error('M-PESA payment amount mismatch.', [
                            'checkout_request_id' => $checkoutRequestId,
                            'expected' => $payment->amount,
                            'received' => $amountReceived,
                        ]);

                        return;
                    }

                    // Prevent the same M-PESA receipt being used twice.
                    $receiptExists = Payment::where(
                        'transaction_reference',
                        $receiptNumber
                    )->where('id', '!=', $payment->id)->exists();

                    if ($receiptExists) {
                        $payment->result_description =
                            'Duplicate M-PESA receipt detected.';

                        $payment->save();

                        Log::error('Duplicate M-PESA receipt detected.', [
                            'receipt_number' => $receiptNumber,
                        ]);

                        return;
                    }

                    $payment->status = 'completed';
                    $payment->transaction_reference = $receiptNumber;
                    $payment->paid_at = now();

                } else {

                    $payment->status = 'failed';

                }

                $payment->save();

                // Recalculate the associated order.
                $order = $payment->order()
                    ->lockForUpdate()
                    ->first();

                if (!$order) {
                    Log::error('M-PESA payment has no associated order.', [
                        'payment_id' => $payment->id,
                    ]);

                    return;
                }

                $amountPaid = (float) $order->payments()
                    ->where('status', 'completed')
                    ->sum('amount');

                $totalAmount = (float) $order->total_amount;

                $order->amount_paid = $amountPaid;
                $order->balance_due = max(
                    $totalAmount - $amountPaid,
                    0
                );

                $order->payment_status = match (true) {
                    $amountPaid >= $totalAmount => 'paid',
                    $amountPaid > 0 => 'partial',
                    default => 'pending',
                };

                $order->save();
            });

        } catch (\Throwable $e) {

            Log::error('M-PESA callback processing failed.', [
                'checkout_request_id' => $checkoutRequestId,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'ResultCode' => 1,
                'ResultDesc' => 'Callback processing failed.',
            ], 500);
        }

        return response()->json([
            'ResultCode' => 0,
            'ResultDesc' => 'Callback processed.',
        ]);
    }
}
