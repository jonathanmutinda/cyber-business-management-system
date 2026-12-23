<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\AuditLogService;

class OrderObserver
{
    public function created(Order $order): void
    {
        AuditLogService::record(
            action: 'order.created',
            description: 'New order ' . $order->order_number . ' was created.',
            subject: $order,
            reference: $order->order_number,
            properties: [
                'customer_name' => $order->customer_name,
                'total_amount' => $order->total_amount,
                'amount_paid' => $order->amount_paid,
                'balance_due' => $order->balance_due,
                'payment_status' => $order->payment_status,
            ],
            userId: $order->created_by,
        );
    }
}
