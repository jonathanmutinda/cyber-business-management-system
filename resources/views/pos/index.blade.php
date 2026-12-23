
@extends('layouts.business-dashboard')

@section('title', 'Quick Counter / POS')
@section('page-title', 'Quick Counter / POS')
@section('page-subtitle', 'Create walk-in orders and process customer payments.')

@section('content')

<div class="space-y-6">
    @if (session('success'))
    <div class="flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-800">
        <span class="material-symbols-outlined text-green-600">
            check_circle
        </span>

        <span>{{ session('success') }}</span>
    </div>
@endif

    <form
        id="posForm"
        method="POST"
        action="{{ route('pos.orders.store') }}"
        class="grid grid-cols-1 xl:grid-cols-2 gap-6"
    >
        @csrf

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="xl:col-span-2 rounded-lg border border-red-200 bg-red-50 p-4">
                <h3 class="font-semibold text-red-800">
                    Please correct the following errors:
                </h3>

                <ul class="mt-2 list-disc pl-5 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- LEFT CARD: ORDER ENTRY --}}
        <div class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">

            <div class="border-b border-gray-200 px-6 py-5">
                <h2 class="text-lg font-semibold text-gray-900">
                    Walk-In Order & POS Entry
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Add customer details and select the products or services.
                </p>
            </div>

            <div class="space-y-6 p-6">

                {{-- CUSTOMER DETAILS --}}
                <div>
                    <h3 class="mb-4 text-sm font-semibold text-gray-800">
                        Customer Information
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label for="customer_name"
                                   class="mb-2 block text-sm font-medium text-gray-700">
                                Customer Name
                            </label>

                            <input
                                type="text"
                                id="customer_name"
                                name="customer_name"
                                value="{{ old('customer_name') }}"
                                maxlength="255"
                                placeholder="Enter customer name"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                        </div>

                        <div>
                            <label for="customer_phone"
                                   class="mb-2 block text-sm font-medium text-gray-700">
                                Phone / WhatsApp
                            </label>

                            <input
                                type="tel"
                                id="customer_phone"
                                name="customer_phone"
                                value="{{ old('customer_phone') }}"
                                maxlength="20"
                                placeholder="e.g. 0712345678"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                        </div>

                    </div>
                </div>

                <div class="border-t border-gray-100"></div>

                {{-- ORDER ITEMS --}}
                <div>

                    <div class="mb-4 flex items-center justify-between gap-3">

                        <div>
                            <h3 class="text-sm font-semibold text-gray-800">
                                Order Items
                            </h3>

                            <p class="mt-1 text-xs text-gray-500">
                                Add one or more products or services.
                            </p>
                        </div>

                        <button
                            type="button"
                            id="addItemButton"
                            class="inline-flex items-center gap-2 rounded-lg bg-sky-600 px-3 py-2 text-sm font-medium text-white transition hover:bg-sky-700"
                        >
                            <span class="material-symbols-outlined text-lg">add</span>
                            Add Item
                        </button>

                    </div>

                    <div id="orderItems" class="space-y-4"></div>

                    <p
                        id="emptyItemsMessage"
                        class="rounded-lg border border-dashed border-gray-300 p-5 text-center text-sm text-gray-500"
                    >
                        No items added yet. Select Add Item to begin.
                    </p>

                </div>

                <div class="border-t border-gray-100"></div>

                {{-- PAYMENT DETAILS --}}
                <div>

                    <h3 class="mb-4 text-sm font-semibold text-gray-800">
                        Payment Information
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label for="cash_amount"
                                   class="mb-2 block text-sm font-medium text-gray-700">
                                Cash Amount (KSh)
                            </label>

                            <input
                                type="number"
                                id="cash_amount"
                                name="payments[cash]"
                                min="0"
                                step="0.01"
                                value="0"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                        </div>

                        <div>
                            <label for="mpesa_payment_amount"
                                   class="mb-2 block text-sm font-medium text-gray-700">
                                M-PESA Amount (KSh)
                            </label>

                            <input
                                type="number"
                                id="mpesa_payment_amount"
                                name="payments[mpesa]"
                                min="0"
                                step="0.01"
                                value="0"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                        </div>

                    </div>

                    <p class="mt-2 text-xs text-gray-500">
                        You can receive payment through cash, M-PESA, or both.
                        Any unpaid amount will remain as the order balance.
                    </p>

                </div>

                {{-- ORDER SUMMARY --}}
                <div class="rounded-xl bg-gray-50 p-5">

                    <h3 class="mb-4 text-sm font-semibold text-gray-800">
                        Order Summary
                    </h3>

                    <div class="space-y-3 text-sm">

                        <div class="flex justify-between">
                            <span class="text-gray-500">Subtotal</span>

                            <span id="subtotalDisplay"
                                  class="font-medium text-gray-900">
                                KSh 0.00
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">Total Amount</span>

                            <span id="totalDisplay"
                                  class="font-semibold text-gray-900">
                                KSh 0.00
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">Amount Paid Now</span>

                            <span id="paidDisplay"
                                  class="font-medium text-gray-900">
                                KSh 0.00
                            </span>
                        </div>

                        <div class="border-t border-gray-200 pt-3 flex justify-between">

                            <span class="font-semibold text-gray-800">
                                Balance Due
                            </span>

                            <span id="balanceDisplay"
                                  class="text-lg font-bold text-sky-700">
                                KSh 0.00
                            </span>

                        </div>

                    </div>
                </div>

                {{-- ACTION BUTTONS --}}
                <div class="flex flex-col sm:flex-row justify-end gap-3">

                    <button
                        type="reset"
                        id="resetButton"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                    >
                        Clear Form
                    </button>

                    <button
                        type="submit"
                        id="processOrderButton"
                        disabled
                        class="rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700 opacity-50 cursor-not-allowed"
                    >
                        Process Order
                    </button>

                </div>

            </div>
        </div>

        {{-- RIGHT CARD: M-PESA --}}
        <div
            id="mpesaCard"
            class="hidden rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden h-fit"
        >

            <div class="border-b border-gray-200 px-6 py-5">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50">
                        <span class="material-symbols-outlined text-2xl text-green-600">
                            phone_android
                        </span>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            M-PESA STK Push
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Send a payment request to the customer's phone.
                        </p>
                    </div>

                </div>

            </div>

            <div class="space-y-6 p-6">

                <div class="rounded-xl border border-green-100 bg-green-50 p-5">

                    <p class="text-sm font-medium text-green-800">
                        Payment Request Details
                    </p>

                    <p class="mt-1 text-xs text-green-700">
                        These details are automatically taken from the order entry.
                    </p>

                    <div class="mt-5 space-y-4">

                        <div>
                            <label for="mpesaPhone"
                                   class="mb-2 block text-sm font-medium text-gray-700">
                                Customer Phone Number
                            </label>

                            <input
                                type="text"
                                id="mpesaPhone"
                                readonly
                                placeholder="Customer phone will appear here"
                                class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm text-gray-700"
                            >
                        </div>

                        <div>
                            <label for="mpesaAmount"
                                   class="mb-2 block text-sm font-medium text-gray-700">
                                Payment Amount
                            </label>

                            <div class="relative">

                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-medium text-gray-500">
                                    KSh
                                </span>

                                <input
                                    type="text"
                                    id="mpesaAmount"
                                    readonly
                                    value="0.00"
                                    class="w-full rounded-lg border border-gray-200 bg-white py-3 pl-14 pr-4 text-sm font-semibold text-gray-900"
                                >

                            </div>
                        </div>

                    </div>
                </div>

                <div class="rounded-lg border border-gray-200 p-4">

                    <div class="flex items-start gap-3">

                        <span class="material-symbols-outlined text-green-600">
                            info
                        </span>

                        <p class="text-xs leading-5 text-gray-600">
                            The customer will receive an M-PESA payment prompt
                            on their phone. The order will only be marked as
                            paid after Safaricom confirms the transaction.
                        </p>

                    </div>

                </div>

                <button
                    type="button"
                    id="stkPushButton"
                    disabled
                    class="w-full rounded-lg bg-green-600 px-5 py-3 text-sm font-semibold text-white opacity-50 cursor-not-allowed"
                >
                    Send M-PESA Request
                </button>

                <p class="text-center text-xs text-gray-400">
                    M-PESA integration will be activated after order processing
                    and payment persistence are implemented.
                </p>

            </div>
        </div>

    </form>

</div>

{{-- CATALOGUE DATA --}}
@php
    $posCatalogues = [
        'products' => $products->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'price' => (float) $item->price,
                'type' => 'product',
                'stock' => $item->stock_quantity,
                'pricing_type' => 'fixed',
            ];
        })->values(),

        'designPrintings' => $designPrintings->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->price !== null ? (float) $item->price : null,
                'type' => 'design_printing',
                'stock' => null,
                'pricing_type' => $item->pricing_type,
                'minimum_quantity' => $item->minimum_quantity,
            ];
        })->values(),

        'education' => $educationServices->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'price' => (float) $item->price,
                'type' => 'education',
                'stock' => null,
                'pricing_type' => 'fixed',
            ];
        })->values(),

        'ecitizen' => $ecitizenServices->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'price' => (float) $item->price,
                'type' => 'ecitizen',
                'stock' => null,
                'pricing_type' => 'fixed',
            ];
        })->values(),

        'government' => $governmentServices->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'price' => (float) $item->price,
                'type' => 'government',
                'stock' => null,
                'pricing_type' => 'fixed',
            ];
        })->values(),

        'tsc' => $tscServices->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'price' => (float) $item->price,
                'type' => 'tsc',
                'stock' => null,
                'pricing_type' => 'fixed',
            ];
        })->values(),
    ];
@endphp

<script>
    const posCatalogues = {{ Illuminate\Support\Js::from($posCatalogues) }};
</script>

{{-- POS INTERACTION --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const posForm = document.getElementById('posForm');

    const orderItems = document.getElementById('orderItems');
    const addItemButton = document.getElementById('addItemButton');
    const emptyItemsMessage = document.getElementById('emptyItemsMessage');

    const cashAmount = document.getElementById('cash_amount');
    const mpesaPaymentAmount = document.getElementById('mpesa_payment_amount');

    const mpesaCard = document.getElementById('mpesaCard');
    const customerPhone = document.getElementById('customer_phone');
    const mpesaPhone = document.getElementById('mpesaPhone');
    const mpesaAmount = document.getElementById('mpesaAmount');

    const processOrderButton = document.getElementById('processOrderButton');
    const stkPushButton = document.getElementById('stkPushButton');

    let itemIndex = 0;

    const money = amount => 'KSh ' + Number(amount || 0).toLocaleString(
        'en-KE',
        {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }
    );

    function getAllItems() {
        return [
            ...posCatalogues.products,
            ...posCatalogues.designPrintings,
            ...posCatalogues.education,
            ...posCatalogues.ecitizen,
            ...posCatalogues.government,
            ...posCatalogues.tsc,
        ];
    }

    function addOrderItem() {

        const currentIndex = itemIndex++;

        const row = document.createElement('div');

        row.className = 'rounded-xl border border-gray-200 p-4 space-y-4 order-item';

        row.innerHTML = `
            <div class="flex items-center justify-between">

                <span class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                    Order Item
                </span>

                <button
                    type="button"
                    class="remove-item flex items-center gap-1 text-xs font-medium text-red-600 hover:text-red-700"
                >
                    <span class="material-symbols-outlined text-base">delete</span>
                    Remove
                </button>

            </div>

            <input
                type="hidden"
                name="items[${currentIndex}][catalogue_type]"
                class="item-type"
            >

            <input
                type="hidden"
                name="items[${currentIndex}][catalogue_item_id]"
                class="item-id"
            >

            <div>

                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Product / Service
                </label>

                <select
                    name="items[${currentIndex}][selection]"
                    class="item-select w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm"
                    required
                >
                    <option value="">Select product or service</option>
                </select>

            </div>

            <div class="grid grid-cols-2 gap-3">

                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Quantity
                    </label>

                    <input
                        type="number"
                        name="items[${currentIndex}][quantity]"
                        min="1"
                        value="1"
                        required
                        class="item-quantity w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm"
                    >

                </div>

                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Unit Price (KSh)
                    </label>

                    <input
                        type="number"
                        name="items[${currentIndex}][quoted_unit_price]"
                        min="0"
                        step="0.01"
                        placeholder="0.00"
                        required
                        class="item-price w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm"
                    >

                </div>

            </div>

            <div class="flex justify-between border-t border-gray-100 pt-3 text-sm">

                <span class="text-gray-500">Line Total</span>

                <span class="item-total font-semibold text-gray-900">
                    KSh 0.00
                </span>

            </div>

            <p class="item-stock text-xs text-gray-500"></p>
        `;

        const select = row.querySelector('.item-select');
        const quantity = row.querySelector('.item-quantity');
        const price = row.querySelector('.item-price');

        const typeInput = row.querySelector('.item-type');
        const idInput = row.querySelector('.item-id');

        const stock = row.querySelector('.item-stock');

        getAllItems().forEach(item => {

            const option = document.createElement('option');

            option.value = item.type + ':' + item.id;

            option.textContent =
                item.name + ' (' + item.type.replace('_', ' ') + ')';

            select.appendChild(option);

        });

        select.addEventListener('change', function () {

            const selected = getAllItems().find(item =>
                this.value === item.type + ':' + item.id
            );

            if (!selected) {

                typeInput.value = '';
                idInput.value = '';

                price.value = '';
                price.readOnly = false;

                quantity.value = 1;
                quantity.min = 1;

                stock.textContent = '';

                updateLineTotal(row);
                updateSummary();

                return;
            }

            typeInput.value = selected.type;
            idInput.value = selected.id;

            if (
                selected.pricing_type === 'quotation' ||
                selected.price === null
            ) {

                price.value = '';
                price.readOnly = false;
                price.placeholder = 'Enter quoted price';

            } else {

                price.value = selected.price.toFixed(2);
                price.readOnly = true;

            }

            quantity.min = selected.minimum_quantity || 1;
            quantity.value = selected.minimum_quantity || 1;

            stock.textContent = selected.stock !== null
                ? 'Available stock: ' + selected.stock
                : '';

            updateLineTotal(row);
            updateSummary();

        });

        quantity.addEventListener('input', function () {
            updateLineTotal(row);
            updateSummary();
        });

        price.addEventListener('input', function () {
            updateLineTotal(row);
            updateSummary();
        });

        row.querySelector('.remove-item').addEventListener('click', function () {

            row.remove();

            updateEmptyMessage();
            updateSummary();

        });

        orderItems.appendChild(row);

        updateEmptyMessage();
        updateSummary();

    }

    function updateLineTotal(row) {

        const quantity = Number(
            row.querySelector('.item-quantity').value
        ) || 0;

        const price = Number(
            row.querySelector('.item-price').value
        ) || 0;

        row.querySelector('.item-total').textContent =
            money(quantity * price);

    }

    function updateEmptyMessage() {

        emptyItemsMessage.classList.toggle(
            'hidden',
            orderItems.querySelectorAll('.order-item').length > 0
        );

    }

    function updateSummary() {

        let subtotal = 0;

        let validItems = true;

        orderItems.querySelectorAll('.order-item').forEach(row => {

            const selected = row.querySelector('.item-select').value;

            const quantity = Number(
                row.querySelector('.item-quantity').value
            );

            const price = Number(
                row.querySelector('.item-price').value
            );

            if (
                !selected ||
                !Number.isInteger(quantity) ||
                quantity < 1 ||
                !Number.isFinite(price) ||
                price <= 0
            ) {
                validItems = false;
            }

            if (
                selected &&
                Number.isInteger(quantity) &&
                quantity > 0 &&
                Number.isFinite(price) &&
                price > 0
            ) {
                subtotal += quantity * price;
            }

        });

        const cashPaid = Number(cashAmount.value);
        const mpesaPaid = Number(mpesaPaymentAmount.value);

        const validPayments =
            Number.isFinite(cashPaid) &&
            Number.isFinite(mpesaPaid) &&
            cashPaid >= 0 &&
            mpesaPaid >= 0;

        const paid = validPayments
            ? cashPaid + mpesaPaid
            : 0;

        const balance = Math.max(subtotal - paid, 0);

        document.getElementById('subtotalDisplay').textContent =
            money(subtotal);

        document.getElementById('totalDisplay').textContent =
            money(subtotal);

        document.getElementById('paidDisplay').textContent =
            money(paid);

        document.getElementById('balanceDisplay').textContent =
            money(balance);

        // M-PESA uses only the M-PESA portion.
        mpesaPhone.value = customerPhone.value.trim();

        mpesaAmount.value = mpesaPaid.toFixed(2);

        // Show the M-PESA card only when an amount is entered.
        mpesaCard.classList.toggle(
            'hidden',
            !(mpesaPaid > 0)
        );

        const hasItems =
            orderItems.querySelectorAll('.order-item').length > 0;

        const validOrder =
            hasItems &&
            validItems &&
            subtotal > 0 &&
            validPayments &&
            paid <= subtotal;

        processOrderButton.disabled = !validOrder;

        processOrderButton.classList.toggle(
            'opacity-50',
            !validOrder
        );

        processOrderButton.classList.toggle(
            'cursor-not-allowed',
            !validOrder
        );

        // STK Push will be enabled after saved-order integration.
        const validMpesa =
            mpesaPaid > 0 &&
            mpesaPaid <= subtotal &&
            customerPhone.value.trim() !== '';

        stkPushButton.disabled = true;

        stkPushButton.classList.add(
            'opacity-50',
            'cursor-not-allowed'
        );

    }

    // ADD ITEM
    addItemButton.addEventListener('click', addOrderItem);

    // PAYMENT INPUTS
    cashAmount.addEventListener('input', updateSummary);

    mpesaPaymentAmount.addEventListener('input', updateSummary);

    customerPhone.addEventListener('input', updateSummary);

    // FORM RESET
    posForm.addEventListener('reset', function () {

        setTimeout(function () {

            orderItems.innerHTML = '';

            itemIndex = 0;

            mpesaCard.classList.add('hidden');

            mpesaPhone.value = '';
            mpesaAmount.value = '0.00';

            updateEmptyMessage();
            updateSummary();

        }, 0);

    });

    // PREVENT MULTIPLE SUBMISSIONS
    posForm.addEventListener('submit', function (event) {

        updateSummary();

        if (processOrderButton.disabled) {

            event.preventDefault();

            return;
        }

        processOrderButton.disabled = true;
        processOrderButton.textContent = 'Processing...';

    });

    // INITIALISE POS
    // INITIALISE POS
addOrderItem();
updateSummary();

// Restore button state after page navigation.
processOrderButton.textContent = 'Process Order';
processOrderButton.disabled = true;
processOrderButton.classList.add(
    'opacity-50',
    'cursor-not-allowed'
);
});
</script>

@endsection
