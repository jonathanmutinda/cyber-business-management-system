
@extends('layouts.business-dashboard')

@section('title', 'Edit Online Inquiry')

@section('content')

<div class="mx-auto max-w-5xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800">
                Edit Online Inquiry
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Update customer information and inquiry details.
            </p>
        </div>

        <a href="{{ route('online-inquiries.show', $onlineInquiry) }}"
           class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">

            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Back to Inquiry

        </a>

    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">

            <p class="mb-2 font-semibold">
                Please correct the following errors:
            </p>

            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- EDIT FORM --}}
    <form action="{{ route('online-inquiries.update', $onlineInquiry) }}"
          method="POST"
          class="space-y-6">

        @csrf
        @method('PUT')

        {{-- CUSTOMER INFORMATION --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">

                <h2 class="font-semibold text-slate-800">
                    Customer Information
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Customer contact details.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">

                <div>
                    <label for="full_name" class="mb-2 block text-sm font-medium text-slate-700">
                        Full Name <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="{{ old('full_name', $onlineInquiry->full_name) }}"
                        required
                        maxlength="255"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500"
                    >
                </div>

                <div>
                    <label for="phone_number" class="mb-2 block text-sm font-medium text-slate-700">
                        Phone Number <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="tel"
                        id="phone_number"
                        name="phone_number"
                        value="{{ old('phone_number', $onlineInquiry->phone_number) }}"
                        required
                        maxlength="30"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="email" class="mb-2 block text-sm font-medium text-slate-700">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $onlineInquiry->email) }}"
                        maxlength="255"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500"
                    >
                </div>

            </div>

        </div>

        {{-- INQUIRY INFORMATION --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">

                <h2 class="font-semibold text-slate-800">
                    Inquiry Information
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Product or service requested by the customer.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">

                <div>
                    <label for="category" class="mb-2 block text-sm font-medium text-slate-700">
                        Category <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="category"
                        name="category"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500"
                    >
                        @foreach(['Printing', 'Graphic Design', 'Binding & Lamination', 'Stationery'] as $category)
                            <option value="{{ $category }}"
                                @selected(old('category', $onlineInquiry->category) === $category)>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="item_service" class="mb-2 block text-sm font-medium text-slate-700">
                        Item / Service <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="item_service"
                        name="item_service"
                        value="{{ old('item_service', $onlineInquiry->item_service) }}"
                        required
                        maxlength="255"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500"
                    >
                </div>

                <div>
                    <label for="quantity" class="mb-2 block text-sm font-medium text-slate-700">
                        Quantity
                    </label>

                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="1"
                        value="{{ old('quantity', $onlineInquiry->quantity ?? 1) }}"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500"
                    >
                </div>

                <div>
                    <label for="delivery_method" class="mb-2 block text-sm font-medium text-slate-700">
                        Delivery / Pickup Method
                    </label>

                    <select
                        id="delivery_method"
                        name="delivery_method"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500"
                    >
                        <option value="">Select a method</option>

                        @foreach([
                            'Pickup at Matiliku Shop',
                            'Local Town Delivery',
                            'Courier Delivery'
                        ] as $method)

                            <option value="{{ $method }}"
                                @selected(old('delivery_method', $onlineInquiry->delivery_method) === $method)>
                                {{ $method }}
                            </option>

                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="required_date" class="mb-2 block text-sm font-medium text-slate-700">
                        Required Date
                    </label>

                    <input
                        type="date"
                        id="required_date"
                        name="required_date"
                        value="{{ old('required_date', $onlineInquiry->required_date?->format('Y-m-d')) }}"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="order_details" class="mb-2 block text-sm font-medium text-slate-700">
                        Order Details & Instructions <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        id="order_details"
                        name="order_details"
                        rows="5"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500"
                    >{{ old('order_details', $onlineInquiry->order_details) }}</textarea>
                </div>

            </div>

        </div>

        {{-- FORM ACTIONS --}}
        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

            <a href="{{ route('online-inquiries.index') }}"
               class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                Cancel
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-sky-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-sky-800">

                <span class="material-symbols-outlined text-lg">save</span>
                Save Changes

            </button>

        </div>

    </form>

</div>

@endsection
