
@extends('layouts.business-dashboard')

@section('title', 'All Transactions')
@section('page-title', 'All Transactions')
@section('page-subtitle', 'View and manage all orders, payments and transactions.')

@section('content')

<div class="mx-auto w-full max-w-[1600px] space-y-6 px-4 py-6 sm:px-6 lg:px-8 xl:px-10">

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-sm text-gray-500">Total Orders</p>
            <h3 class="text-2xl font-bold text-gray-900 mt-2">
                {{ number_format($summary['total_orders']) }}
            </h3>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-sm text-gray-500">Total Collected</p>
            <h3 class="text-2xl font-bold text-green-600 mt-2">
                KSh {{ number_format($summary['total_collected'], 2) }}
            </h3>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-sm text-gray-500">Cash Received</p>
            <h3 class="text-2xl font-bold text-gray-900 mt-2">
                KSh {{ number_format($summary['cash_received'], 2) }}
            </h3>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-sm text-gray-500">M-PESA Received</p>
            <h3 class="text-2xl font-bold text-green-600 mt-2">
                KSh {{ number_format($summary['mpesa_received'], 2) }}
            </h3>
        </div>

    </div>

    {{-- TRANSACTIONS TABLE CARD --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

        {{-- HEADER --}}
        <div class="p-5 border-b border-gray-200">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        Transaction Records
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        All recorded orders and their payment details.
                    </p>
                </div>

                <div class="text-sm text-gray-500">
                    {{ $transactions->total() }} records found
                </div>

            </div>
        </div>

        {{-- FILTERS --}}
        <form method="GET" action="{{ route('transactions.index') }}"
              class="p-5 bg-gray-50 border-b border-gray-200">

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

                <div class="xl:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Search transactions
                    </label>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Order ID, customer, product, phone..."
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Payment Mode
                    </label>

                    <select
                        name="payment_method"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">All Modes</option>
                        <option value="cash" @selected(request('payment_method') === 'cash')>
                            Cash
                        </option>
                        <option value="mpesa" @selected(request('payment_method') === 'mpesa')>
                            M-PESA
                        </option>
                        <option value="mixed" @selected(request('payment_method') === 'mixed')>
                            Cash + M-PESA
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Payment Status
                    </label>

                    <select
                        name="status"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">All Statuses</option>
                        <option value="paid" @selected(request('status') === 'paid')>
                            Paid
                        </option>
                        <option value="partial" @selected(request('status') === 'partial')>
                            Partial
                        </option>
                        <option value="pending" @selected(request('status') === 'pending')>
                            Pending
                        </option>
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button
                        type="submit"
                        class="flex-1 px-4 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700"
                    >
                        Search
                    </button>

                    <a
                        href="{{ route('transactions.index') }}"
                        class="px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg text-sm hover:bg-white"
                    >
                        Reset
                    </a>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Date From
                    </label>

                    <input
                        type="date"
                        name="date_from"
                        value="{{ request('date_from') }}"
                        class="w-full rounded-lg border-gray-300 text-sm"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Date To
                    </label>

                    <input
                        type="date"
                        name="date_to"
                        value="{{ request('date_to') }}"
                        class="w-full rounded-lg border-gray-300 text-sm"
                    >
                </div>

            </div>

        </form>

        {{-- TABLE --}}
        <div class="overflow-x-auto">

            <table class="min-w-[1500px] w-full text-sm text-left">

                <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">

                    <tr>
                        <th class="px-5 py-4">Order ID</th>
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-5 py-4">Product / Service</th>
                        <th class="px-5 py-4 text-right">Total Amount</th>
                        <th class="px-5 py-4 text-right">Amount Paid</th>
                        <th class="px-5 py-4 text-right">Balance</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Payment Mode</th>
                        <th class="px-5 py-4">Transaction Done By</th>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4 text-center">Action</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($transactions as $transaction)

                        @php
                            $methods = $transaction->payments
                                ->pluck('payment_method')
                                ->unique();

                            $paymentMode = match (true) {
                                $methods->contains('cash') && $methods->contains('mpesa')
                                    => 'Cash + M-PESA',

                                $methods->contains('cash') => 'Cash',

                                $methods->contains('mpesa') => 'M-PESA',

                                default => 'Unpaid',
                            };
                        @endphp

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-5 py-4 font-semibold text-blue-700 whitespace-nowrap">
                                {{ $transaction->order_number }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-900">
                                    {{ $transaction->customer_name ?: 'Walk-in Customer' }}
                                </div>

                                <div class="text-xs text-gray-500 mt-1">
                                    {{ $transaction->customer_phone ?: 'No phone provided' }}
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <div class="space-y-1">
                                    @foreach ($transaction->items as $item)
                                        <div class="text-gray-700">
                                            {{ $item->item_name }}
                                            <span class="text-gray-400">
                                                × {{ $item->quantity }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>

                            <td class="px-5 py-4 text-right font-medium whitespace-nowrap">
                                KSh {{ number_format($transaction->total_amount, 2) }}
                            </td>

                            <td class="px-5 py-4 text-right text-green-700 font-medium whitespace-nowrap">
                                KSh {{ number_format($transaction->amount_paid, 2) }}
                            </td>

                            <td class="px-5 py-4 text-right font-medium whitespace-nowrap
                                {{ $transaction->balance_due > 0 ? 'text-red-600' : 'text-gray-700' }}">
                                KSh {{ number_format($transaction->balance_due, 2) }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($transaction->payment_status === 'paid')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                        Paid
                                    </span>
                                @elseif ($transaction->payment_status === 'partial')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                        Partial
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        Pending
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ $paymentMode }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ $transaction->creator?->name ?? 'Unknown' }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-gray-600">
                                {{ $transaction->created_at->format('d M Y') }}
                                <div class="text-xs text-gray-400">
                                    {{ $transaction->created_at->format('h:i A') }}
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <button
                                        type="button"
                                        disabled
                                        title="View transaction will be enabled in the next step"
                                        class="p-2 rounded-lg text-blue-600 bg-blue-50 opacity-60 cursor-not-allowed"
                                    >
                                        <span class="material-symbols-outlined text-lg">
                                            visibility
                                        </span>
                                    </button>

                                    <button
                                        type="button"
                                        disabled
                                        title="Delete transaction will be enabled in the next step"
                                        class="p-2 rounded-lg text-red-600 bg-red-50 opacity-60 cursor-not-allowed"
                                    >
                                        <span class="material-symbols-outlined text-lg">
                                            delete
                                        </span>
                                    </button>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="11" class="px-5 py-12 text-center">

                                <div class="flex flex-col items-center">

                                    <span class="material-symbols-outlined text-4xl text-gray-300">
                                        receipt_long
                                    </span>

                                    <p class="mt-3 font-medium text-gray-700">
                                        No transactions found
                                    </p>

                                    <p class="text-sm text-gray-500 mt-1">
                                        Try adjusting your search or filters.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if ($transactions->hasPages())

            <div class="p-5 border-t border-gray-200">
                {{ $transactions->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
