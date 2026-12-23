
@extends('layouts.business-dashboard')

@section('title', 'Business Dashboard')
@section('page-title', 'Dashboard Overview')
@section('page-subtitle', 'Business operations summary · Matiliku Shopping Centre')

@section('content')

<div class="dashboard-shell mx-4 mt-6 min-h-screen space-y-8 rounded-3xl bg-gradient-to-br from-sky-50 via-white to-red-50/70 p-4 sm:mx-6 sm:p-6 lg:mx-8">

    {{-- =========================================================
         BUSINESS SUMMARY
    ========================================================== --}}

    <section>
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-[#102544]">
                    Business Summary
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    An overview of your business operations.
                </p>
            </div>

            <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                <span class="h-2 w-2 rounded-full bg-green-500"></span>
                Live database figures
            </span>
        </div>

        <div class="dashboard-summary-grid grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

            {{-- Total Products --}}
            <a href="{{ route('products.index') }}"
               class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Total Products
                        </p>

                        <h3 class="mt-3 text-3xl font-bold text-[#102544]">
                            {{ number_format($totalProducts) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <span class="material-symbols-outlined text-2xl">
                            inventory_2
                        </span>
                    </div>
                </div>

                <p class="mt-4 flex items-center gap-1 text-xs font-semibold text-blue-700">
                    View products
                    <span class="material-symbols-outlined text-base">arrow_forward</span>
                </p>
            </a>

            {{-- Total Services --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Total Services
                        </p>

                        <h3 class="mt-3 text-3xl font-bold text-[#102544]">
                            {{ number_format($totalServices) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-700">
                        <span class="material-symbols-outlined text-2xl">
                            design_services
                        </span>
                    </div>
                </div>

                <p class="mt-4 text-xs text-gray-500">
                    Across all five service categories
                </p>
            </div>

            {{-- Total Customers --}}
            <a href="{{ route('customers.index') }}"
               class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Total Customers
                        </p>

                        <h3 class="mt-3 text-3xl font-bold text-[#102544]">
                            {{ number_format($totalCustomers) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                        <span class="material-symbols-outlined text-2xl">
                            groups
                        </span>
                    </div>
                </div>

                <p class="mt-4 flex items-center gap-1 text-xs font-semibold text-orange-600">
                    View customers
                    <span class="material-symbols-outlined text-base">arrow_forward</span>
                </p>
            </a>

            {{-- Online Inquiries --}}
            <a href="{{ route('online-inquiries.index') }}"
               class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Online Inquiries
                        </p>

                        <h3 class="mt-3 text-3xl font-bold text-[#102544]">
                            {{ number_format($totalInquiries) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 text-cyan-700">
                        <span class="material-symbols-outlined text-2xl">
                            contact_support
                        </span>
                    </div>
                </div>

                <p class="mt-4 flex items-center gap-1 text-xs font-semibold text-cyan-700">
                    Manage inquiries
                    <span class="material-symbols-outlined text-base">arrow_forward</span>
                </p>
            </a>

            {{-- Pending Orders --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Orders with Outstanding Balance
                        </p>

                        <h3 class="mt-3 text-3xl font-bold text-[#102544]">
                            {{ number_format($pendingOrders) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                        <span class="material-symbols-outlined text-2xl">
                            pending_actions
                        </span>
                    </div>
                </div>

                <p class="mt-4 text-xs text-gray-500">
                    Unpaid or partially paid orders
                </p>
            </div>

            {{-- Low Stock --}}
            <a href="{{ route('products.index') }}"
               class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Low-Stock Products
                        </p>

                        <h3 class="mt-3 text-3xl font-bold {{ $lowStockProducts > 0 ? 'text-red-600' : 'text-[#102544]' }}">
                            {{ number_format($lowStockProducts) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $lowStockProducts > 0 ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-700' }}">
                        <span class="material-symbols-outlined text-2xl">
                            inventory
                        </span>
                    </div>
                </div>

                <p class="mt-4 flex items-center gap-1 text-xs font-semibold {{ $lowStockProducts > 0 ? 'text-red-600' : 'text-green-700' }}">
                    {{ $lowStockProducts > 0 ? 'Review stock levels' : 'Stock levels look good' }}
                    <span class="material-symbols-outlined text-base">arrow_forward</span>
                </p>
            </a>

        </div>
    </section>


    {{-- =========================================================
         QUICK LINKS
    ========================================================== --}}

    <section>
        <div class="mb-5">
            <h2 class="text-lg font-bold text-[#102544]">
                Quick Links
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Quickly access frequently used business operations.
            </p>
        </div>

       <div class="dashboard-quick-grid grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">

            {{-- POS --}}
            <a href="{{ route('pos.index') }}"
               class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition hover:border-[#F07828] hover:shadow-sm">
                <span class="material-symbols-outlined text-2xl text-[#F07828]">
                    point_of_sale
                </span>
                <span class="text-sm font-semibold text-[#102544]">
                    Quick Counter / POS
                </span>
            </a>

            {{-- Customers --}}
            <a href="{{ route('customers.index') }}"
               class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition hover:border-[#F07828] hover:shadow-sm">
                <span class="material-symbols-outlined text-2xl text-blue-700">
                    groups
                </span>
                <span class="text-sm font-semibold text-[#102544]">
                    Customers
                </span>
            </a>

          {{-- Products & Inventory --}}
@if(auth()->user()->isAdmin())
    <a href="{{ route('products.index') }}"
       class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition hover:border-[#F07828] hover:shadow-sm">
        <span class="material-symbols-outlined text-2xl text-green-700">
            inventory_2
        </span>
        <span class="text-sm font-semibold text-[#102544]">
            Products & Inventory
        </span>
    </a>
@endif

            {{-- Categories --}}
            <a href="{{ route('categories.index') }}"
               class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition hover:border-[#F07828] hover:shadow-sm">
                <span class="material-symbols-outlined text-2xl text-purple-700">
                    category
                </span>
                <span class="text-sm font-semibold text-[#102544]">
                    Categories
                </span>
            </a>

            {{-- Design & Printing --}}
            <a href="{{ route('services.design-printing.index') }}"
               class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition hover:border-[#F07828] hover:shadow-sm">
                <span class="material-symbols-outlined text-2xl text-indigo-700">
                    print
                </span>
                <span class="text-sm font-semibold text-[#102544]">
                    Design & Printing
                </span>
            </a>

            {{-- eCitizen --}}
            <a href="{{ route('services.ecitizen.index') }}"
               class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition hover:border-[#F07828] hover:shadow-sm">
                <span class="material-symbols-outlined text-2xl text-blue-700">
                    account_balance
                </span>
                <span class="text-sm font-semibold text-[#102544]">
                    eCitizen Services
                </span>
            </a>

            {{-- Government --}}
            <a href="{{ route('services.government.index') }}"
               class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition hover:border-[#F07828] hover:shadow-sm">
                <span class="material-symbols-outlined text-2xl text-red-700">
                    apartment
                </span>
                <span class="text-sm font-semibold text-[#102544]">
                    Government Services
                </span>
            </a>

            {{-- TSC --}}
            <a href="{{ route('services.tsc.index') }}"
               class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition hover:border-[#F07828] hover:shadow-sm">
                <span class="material-symbols-outlined text-2xl text-teal-700">
                    school
                </span>
                <span class="text-sm font-semibold text-[#102544]">
                    TSC Services
                </span>
            </a>

            {{-- Education --}}
            <a href="{{ route('services.education.index') }}"
               class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition hover:border-[#F07828] hover:shadow-sm">
                <span class="material-symbols-outlined text-2xl text-amber-700">
                    menu_book
                </span>
                <span class="text-sm font-semibold text-[#102544]">
                    Education Services
                </span>
            </a>

            {{-- Transactions --}}
            <a href="{{ route('transactions.index') }}"
               class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition hover:border-[#F07828] hover:shadow-sm">
                <span class="material-symbols-outlined text-2xl text-green-700">
                    receipt_long
                </span>
                <span class="text-sm font-semibold text-[#102544]">
                    Transactions
                </span>
            </a>

            {{-- Online Inquiries --}}
            <a href="{{ route('online-inquiries.index') }}"
               class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition hover:border-[#F07828] hover:shadow-sm">
                <span class="material-symbols-outlined text-2xl text-cyan-700">
                    contact_support
                </span>
                <span class="text-sm font-semibold text-[#102544]">
                    Online Inquiries
                </span>
            </a>

           {{-- Admin-Only Quick Links --}}
@if(auth()->user()->isAdmin())

    {{-- Roles --}}
    <a href="{{ route('admin.roles.index') }}"
       class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition hover:border-[#F07828] hover:shadow-sm">
        <span class="material-symbols-outlined text-2xl text-purple-700">
            admin_panel_settings
        </span>
        <span class="text-sm font-semibold text-[#102544]">
            Roles & Permissions
        </span>
    </a>

    {{-- Audit Logs --}}
    <a href="{{ route('admin.audit-logs.index') }}"
       class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition hover:border-[#F07828] hover:shadow-sm">
        <span class="material-symbols-outlined text-2xl text-gray-700">
            history
        </span>
        <span class="text-sm font-semibold text-[#102544]">
            System Audit Logs
        </span>
    </a>

    {{-- Admin Profile --}}
    <a href="{{ route('admin.profile.edit') }}"
       class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition hover:border-[#F07828] hover:shadow-sm">
        <span class="material-symbols-outlined text-2xl text-orange-600">
            person
        </span>
        <span class="text-sm font-semibold text-[#102544]">
            Admin Profile
        </span>
    </a>

@endif

            {{-- M-PESA: intentionally inactive --}}
            <div aria-disabled="true"
                 title="M-PESA shortcut is not yet active"
                 class="flex cursor-not-allowed items-center gap-3 rounded-xl border border-dashed border-gray-300 bg-gray-50 p-4 opacity-60">
                <span class="material-symbols-outlined text-2xl text-green-700">
                    payments
                </span>
                <span class="text-sm font-semibold text-gray-500">
                    M-PESA Payments
                    <span class="mt-0.5 block text-xs font-normal">
                        Coming soon
                    </span>
                </span>
            </div>

        </div>
    </section>


    {{-- =========================================================
         RECENT SYSTEM AUDIT LOGS
         ADMIN ONLY
    ========================================================== --}}

    @if(auth()->user()->isAdmin())

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-5 py-5 sm:px-6">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-xl text-[#102544]">
                            history
                        </span>

                        <h2 class="text-lg font-bold text-[#102544]">
                            Recent System Audit Logs
                        </h2>
                    </div>

                    <p class="mt-1 text-sm text-gray-500">
                        Recent recorded system activities.
                    </p>
                </div>

                <a href="{{ route('admin.audit-logs.index') }}"
                   class="inline-flex items-center gap-1 text-sm font-semibold text-[#F07828] hover:text-orange-700">
                    View all logs
                    <span class="material-symbols-outlined text-base">
                        arrow_forward
                    </span>
                </a>
            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-gray-100 text-left">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Activity
                            </th>

                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                User
                            </th>

                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Role
                            </th>

                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Reference
                            </th>

                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Date & Time
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($recentAuditLogs as $log)

                            <tr class="transition hover:bg-gray-50">

                                <td class="max-w-sm px-5 py-4">
                                    <p class="text-sm font-semibold text-gray-800">
                                        {{ $log->description }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $log->action }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="text-sm font-medium text-gray-700">
                                        {{ $log->user?->name ?? 'System' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                        {{ $log->role_label }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $log->reference ?: '—' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-500">
                                    {{ $log->created_at?->format('d M Y, h:i A') ?? '—' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center">
                                    <span class="material-symbols-outlined text-3xl text-gray-300">
                                        history
                                    </span>

                                    <p class="mt-2 text-sm font-medium text-gray-600">
                                        No audit activities recorded yet.
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        Recorded system activities will appear here.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    @endif


    {{-- =========================================================
         RECENT ONLINE INQUIRIES
    ========================================================== --}}

    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-5 py-5 sm:px-6">

            <div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-xl text-[#102544]">
                        contact_support
                    </span>

                    <h2 class="text-lg font-bold text-[#102544]">
                        Recent Online Inquiries
                    </h2>
                </div>

                <p class="mt-1 text-sm text-gray-500">
                    Recent customer requests submitted through the website.
                </p>
            </div>

            <a href="{{ route('online-inquiries.index') }}"
               class="inline-flex items-center gap-1 text-sm font-semibold text-[#F07828] hover:text-orange-700">
                View all inquiries
                <span class="material-symbols-outlined text-base">
                    arrow_forward
                </span>
            </a>

        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-100 text-left">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Customer
                        </th>

                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Category
                        </th>

                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Item / Service
                        </th>

                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Quantity
                        </th>

                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Submitted
                        </th>

                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Action
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($recentInquiries as $inquiry)

                        <tr class="transition hover:bg-gray-50">

                            <td class="px-5 py-4">
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $inquiry->full_name }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $inquiry->phone_number }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                    {{ $inquiry->category }}
                                </span>
                            </td>

                            <td class="max-w-xs px-5 py-4 text-sm text-gray-600">
                                {{ $inquiry->item_service }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $inquiry->quantity }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-500">
                                {{ $inquiry->created_at?->format('d M Y, h:i A') ?? '—' }}
                            </td>

                            <td class="px-5 py-4">
                                <a href="{{ route('online-inquiries.show', $inquiry) }}"
                                   class="inline-flex items-center gap-1 text-sm font-semibold text-[#F07828] hover:text-orange-700">
                                    View
                                    <span class="material-symbols-outlined text-base">
                                        arrow_forward
                                    </span>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center">

                                <span class="material-symbols-outlined text-3xl text-gray-300">
                                    inbox
                                </span>

                                <p class="mt-2 text-sm font-medium text-gray-600">
                                    No online inquiries received yet.
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    New website inquiries will appear here.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>
<style>
    /* Dashboard background */
    .dashboard-shell {
        background:
            radial-gradient(circle at 5% 5%, rgba(14, 165, 233, .10), transparent 28%),
            radial-gradient(circle at 95% 15%, rgba(220, 38, 38, .07), transparent 25%),
            linear-gradient(135deg, #f0f9ff 0%, #ffffff 48%, #fff5f5 100%);
    }

    /* Business summary cards */
   .dashboard-summary-grid > * {
    position: relative;
    overflow: hidden;
    border: 1px solid #e2e8f0;
    border-top: 3px solid #38bdf8;
    border-radius: 16px;
    background: rgba(255, 255, 255, .96);
    padding: 17px 19px;
    box-shadow: 0 4px 14px rgba(15, 45, 75, .05);
    transition: all .25s ease;
}

    .dashboard-summary-grid > *:nth-child(even) {
        border-top-color: #dc2626;
    }

    .dashboard-summary-grid > *:hover {
        transform: translateY(-5px);
        border-color: #bae6fd;
        box-shadow: 0 14px 30px rgba(15, 45, 75, .12);
    }

    .dashboard-summary-grid h3 {
        letter-spacing: -1px;
    }

    .dashboard-summary-grid .material-symbols-outlined {
        transition: transform .25s ease;
    }

    .dashboard-summary-grid > *:hover .material-symbols-outlined {
        transform: scale(1.12);
    }

    /* Quick links */
    .dashboard-quick-grid > * {
        min-height: 82px;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        background: rgba(255, 255, 255, .95);
        box-shadow: 0 3px 12px rgba(15, 45, 75, .04);
        transition: all .25s ease;
    }

    .dashboard-quick-grid > *:hover {
        transform: translateY(-3px);
        border-color: #38bdf8;
        background: #f0f9ff;
        box-shadow: 0 9px 20px rgba(14, 165, 233, .10);
    }

    /* Audit logs and inquiries */
    .dashboard-shell section.overflow-hidden {
        border: 1px solid #dbeafe;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 8px 25px rgba(15, 45, 75, .06);
    }

    .dashboard-shell table thead {
        background: linear-gradient(90deg, #eff6ff, #fff5f5);
    }

    .dashboard-shell table tbody tr:hover {
        background-color: #f0f9ff;
    }

    /* Section headings */
    .dashboard-shell h2 {
        letter-spacing: -.3px;
    }
</style>

@endsection


