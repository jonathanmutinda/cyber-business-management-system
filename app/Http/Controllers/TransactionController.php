<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query()
            ->with([
                'items',
                'payments',
                'creator',
            ]);

        // Search orders, customers, products, staff and references.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhereHas('items', function ($itemQuery) use ($search) {
                        $itemQuery->where(
                            'item_name',
                            'like',
                            "%{$search}%"
                        );
                    })
                    ->orWhereHas('payments', function ($paymentQuery) use ($search) {
                        $paymentQuery->where(
                            'transaction_reference',
                            'like',
                            "%{$search}%"
                        );
                    })
                    ->orWhereHas('creator', function ($creatorQuery) use ($search) {
                        $creatorQuery->where(
                            'name',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        // Filter by payment method.
        if ($request->payment_method === 'cash') {
            $query->whereHas('payments', function ($q) {
                $q->where('payment_method', 'cash');
            });
        }

        if ($request->payment_method === 'mpesa') {
            $query->whereHas('payments', function ($q) {
                $q->where('payment_method', 'mpesa');
            });
        }

        if ($request->payment_method === 'mixed') {
            $query
                ->whereHas('payments', function ($q) {
                    $q->where('payment_method', 'cash');
                })
                ->whereHas('payments', function ($q) {
                    $q->where('payment_method', 'mpesa');
                });
        }

        // Filter by order payment status.
        if ($request->filled('status')) {
            $query->where(
                'payment_status',
                $request->status
            );
        }

        // Filter by transaction date.
        if ($request->filled('date_from')) {
            $query->whereDate(
                'created_at',
                '>=',
                $request->date_from
            );
        }

        if ($request->filled('date_to')) {
            $query->whereDate(
                'created_at',
                '<=',
                $request->date_to
            );
        }

        $transactions = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Overall transaction summaries.
        $summary = [
            'total_orders' => Order::count(),

            'total_collected' => Payment::where('status', 'completed')
                ->sum('amount'),

            'cash_received' => Payment::where('payment_method', 'cash')
                ->where('status', 'completed')
                ->sum('amount'),

            'mpesa_received' => Payment::where('payment_method', 'mpesa')
                ->where('status', 'completed')
                ->sum('amount'),

            'pending_payments' => Payment::where('status', 'pending')
                ->sum('amount'),
        ];

        return view('transactions.index', compact(
            'transactions',
            'summary'
        ));
    }
}
