
@extends('layouts.business-dashboard')

@section('title', 'View Online Inquiry')

@section('content')

<div class="mx-auto max-w-5xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800">
                Inquiry Details
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                View the information submitted by the customer.
            </p>
        </div>

        <div class="flex items-center gap-2">

            <a href="{{ route('online-inquiries.edit', $onlineInquiry) }}"
               class="inline-flex items-center gap-2 rounded-lg bg-amber-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-amber-600">

                <span class="material-symbols-outlined text-lg">edit</span>
                Edit Inquiry

            </a>

            <a href="{{ route('online-inquiries.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">

                <span class="material-symbols-outlined text-lg">arrow_back</span>
                Back

            </a>

        </div>

    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- CUSTOMER INFORMATION --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">

            <div class="flex items-center gap-3">

                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-sky-100 text-sky-700">
                    <span class="material-symbols-outlined text-2xl">person</span>
                </div>

                <div>
                    <h2 class="font-semibold text-slate-800">
                        Customer Information
                    </h2>

                    <p class="text-xs text-slate-500">
                        Contact details provided in the inquiry form.
                    </p>
                </div>

            </div>

        </div>

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Full Name
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $onlineInquiry->full_name }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Phone Number
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $onlineInquiry->phone_number }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Email Address
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $onlineInquiry->email ?: 'Not provided' }}
                </p>
            </div>

        </div>

    </div>

    {{-- REQUEST INFORMATION --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">

            <div class="flex items-center gap-3">

                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                    <span class="material-symbols-outlined text-2xl">assignment</span>
                </div>

                <div>
                    <h2 class="font-semibold text-slate-800">
                        Inquiry Information
                    </h2>

                    <p class="text-xs text-slate-500">
                        Product or service requested by the customer.
                    </p>
                </div>

            </div>

        </div>

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Category
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $onlineInquiry->category }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Item / Service
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $onlineInquiry->item_service }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Quantity
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $onlineInquiry->quantity ?? 1 }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Delivery / Pickup Method
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $onlineInquiry->delivery_method ?: 'Not specified' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Required Date
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $onlineInquiry->required_date?->format('d M Y') ?? 'Not specified' }}
                </p>
            </div>

        </div>

    </div>

    {{-- CUSTOMER INSTRUCTIONS --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">

            <h2 class="font-semibold text-slate-800">
                Order Details & Instructions
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Additional information provided by the customer.
            </p>

        </div>

        <div class="p-6">

            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                {{ $onlineInquiry->order_details }}
            </p>

        </div>

    </div>

    {{-- SUBMISSION INFORMATION --}}
    <div class="rounded-xl border border-slate-200 bg-white px-6 py-4 shadow-sm">

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Submitted On
                </p>

                <p class="mt-2 text-sm font-medium text-slate-700">
                    {{ $onlineInquiry->created_at?->format('d M Y, h:i A') }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Last Updated
                </p>

                <p class="mt-2 text-sm font-medium text-slate-700">
                    {{ $onlineInquiry->updated_at?->format('d M Y, h:i A') }}
                </p>
            </div>

        </div>

    </div>

</div>

@endsection
