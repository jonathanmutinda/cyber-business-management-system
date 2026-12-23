 @extends('layouts.business-dashboard')

@section('title', 'Customers')

@section('content')
<div class="space-y-6 px-4 pt-6 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#102544]">
                Customers
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Manage and view customers from your orders and online inquiries.
            </p>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Customers</p>
                    <h3 class="mt-2 text-3xl font-bold text-[#102544]">
                        {{ number_format($summary['total_customers'] ?? 0) }}
                    </h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H2v-2a4 4 0 014-4h3m6-5a4 4 0 11-8 0 4 4 0 018 0zm6 0a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">All registered customer records</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">With Email</p>
                    <h3 class="mt-2 text-3xl font-bold text-emerald-600">
                        {{ number_format($summary['customers_with_email'] ?? 0) }}
                    </h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 7l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Customers with email addresses</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Without Email</p>
                    <h3 class="mt-2 text-3xl font-bold text-amber-600">
                        {{ number_format($summary['customers_without_email'] ?? 0) }}
                    </h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M18 6L6 18M6 6l12 12M12 22a10 10 0 110-20 10 10 0 010 20z" />
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Customers without email addresses</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Search Results</p>
                    <h3 class="mt-2 text-3xl font-bold text-[#F07828]">
                        {{ number_format($customers->total()) }}
                    </h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-[#F07828]">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M21 21l-4.5-4.5m2-5.5a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z" />
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">
                {{ $search ? 'Matching your search' : 'Customers available in this directory' }}
            </p>
        </div>

    </div>

    {{-- Customers directory --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Table heading and search --}}
        <div class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#102544]">Customer Directory</h2>
                <p class="mt-1 text-sm text-slate-500">
                    A central list of your customers and their contact information.
                </p>
            </div>

            <form action="{{ route('customers.index') }}" method="GET" class="w-full sm:max-w-md">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M21 21l-4.5-4.5m2-5.5a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z" />
                    </svg>

                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search name, phone or email..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-24 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100"
                    >

                    <button
                        type="submit"
                        class="absolute right-1.5 top-1/2 -translate-y-1/2 rounded-lg bg-[#102544] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#1B416E]"
                    >
                        Search
                    </button>
                </div>
            </form>
        </div>

        {{-- Active search --}}
        @if($search)
            <div class="flex items-center justify-between border-b border-slate-100 bg-blue-50/50 px-5 py-3">
                <p class="text-sm text-slate-600">
                    Showing results for:
                    <span class="font-semibold text-[#102544]">{{ $search }}</span>
                </p>
                <a href="{{ route('customers.index') }}"
                    class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                    Clear search
                </a>
            </div>
        @endif

        {{-- Customers table --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Customer
                        </th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Phone Number
                        </th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Email Address
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Status
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($customers as $customer)
                        @php
                            $initials = collect(explode(' ', trim($customer->name)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                ->implode('');
                        @endphp

                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-[#102544]">
                                        {{ $initials ?: 'C' }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800">
                                            {{ $customer->name }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-slate-400">
                                            Customer #{{ $customer->id }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <a href="tel:{{ $customer->phone }}"
                                    class="text-sm font-medium text-slate-700 hover:text-blue-600">
                                    {{ $customer->phone }}
                                </a>
                            </td>

                            <td class="px-6 py-4">
                                @if($customer->email)
                                    <a href="mailto:{{ $customer->email }}"
                                        class="text-sm text-slate-600 hover:text-blue-600">
                                        {{ $customer->email }}
                                    </a>
                                @else
                                    <span class="text-sm italic text-slate-400">
                                        Not provided
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Registered
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M21 21l-4.5-4.5m2-5.5a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z" />
                                    </svg>
                                </div>

                                @if($search)
                                    <h3 class="mt-4 text-base font-bold text-slate-800">
                                        No matching customers found
                                    </h3>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Try searching with a different name, phone number or email.
                                    </p>
                                    <a href="{{ route('customers.index') }}"
                                        class="mt-4 inline-flex text-sm font-semibold text-blue-600 hover:text-blue-800">
                                        Clear search
                                    </a>
                                @else
                                    <h3 class="mt-4 text-base font-bold text-slate-800">
                                        No customers yet
                                    </h3>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Customers will appear here when orders or online inquiries are recorded.
                                    </p>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($customers->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $customers->links() }}
            </div>
        @endif

        {{-- Table footer --}}
        @if($customers->total() > 0)
            <div class="border-t border-slate-100 bg-slate-50/70 px-5 py-3">
                <p class="text-xs text-slate-500">
                    Showing
                    <span class="font-semibold text-slate-700">{{ $customers->firstItem() }}</span>
                    to
                    <span class="font-semibold text-slate-700">{{ $customers->lastItem() }}</span>
                    of
                    <span class="font-semibold text-slate-700">{{ $customers->total() }}</span>
                    customers
                </p>
            </div>
        @endif

    </div>
</div>
@endsection