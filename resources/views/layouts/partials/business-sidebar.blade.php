@php
    $isAdmin = auth()->user()->isAdmin();
@endphp

<aside
    :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 flex w-72 shrink-0 -translate-x-full transform flex-col bg-brand-sidebar text-white shadow-xl transition-transform duration-300 ease-in-out lg:static lg:z-auto lg:translate-x-0 lg:shadow-none">

    {{-- Brand --}}
    <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15">
            <span class="material-symbols-outlined text-2xl">computer</span>
        </div>

        <div>
            <h1 class="font-display text-xl tracking-wide">SKILLFUL</h1>
            <p class="text-[10px] font-medium uppercase tracking-[0.25em] text-white/70">
                Computers
            </p>
        </div>
    </div>

    {{-- User information --}}
    <div class="border-b border-white/10 px-6 py-5">
        <p class="text-xs uppercase tracking-wider text-white/60">
            Signed in as
        </p>

        <p class="mt-1 font-semibold">
            {{ auth()->user()->name }}
        </p>

        <p class="mt-1 text-xs text-white/70">
            {{ $isAdmin ? 'Administrator' : 'Customer Representative' }}
        </p>
    </div>

    {{-- Navigation --}}
    <nav
    @click="if ($event.target.closest('a')) mobileMenuOpen = false"
    class="flex-1 space-y-6 overflow-y-auto px-4 py-6">

        {{-- Overview --}}
        <div>
            <p class="mb-3 px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-white/50">
                Overview
            </p>

            <a href="{{ route($isAdmin ? 'admin.dashboard' : 'representative.dashboard') }}"
               class="flex items-center gap-3 rounded-lg bg-white/15 px-3 py-3 text-sm font-medium text-white">
                <span class="material-symbols-outlined">dashboard</span>
                Dashboard Overview
            </a>
        </div>

        
{{-- Unified Operations --}}
<div>
    <p class="mb-3 px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-white/50">
        Unified Operations
    </p>

    <div class="space-y-1">

        <a href="{{ route('pos.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-white/85 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('pos.*') ? 'bg-white/15 text-white' : '' }}">
    <span class="material-symbols-outlined">point_of_sale</span>
    Quick Counter / POS
</a>

        <a href="{{ route('online-inquiries.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-white/85 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('online-inquiries.*') ? 'bg-white/15 text-white' : '' }}">

    <span class="material-symbols-outlined">contact_page</span>
    Online Inquiries

</a>

        <a href="{{ route('customers.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-white/85 transition hover:bg-white/10 hover:text-white">
            <span class="material-symbols-outlined">groups</span>
            Customers
        </a>

        {{-- Product & Services Parent Menu --}}
        <div x-data="{ productServicesOpen: true }">

            <button
                type="button"
                @click="productServicesOpen = !productServicesOpen"
                class="flex w-full items-center justify-between rounded-lg px-3 py-3 text-sm text-white/85 transition hover:bg-white/10 hover:text-white">

                <span class="flex items-center gap-3">
                    <span class="material-symbols-outlined">inventory_2</span>
                    Product & Services
                </span>

                <span
                    class="material-symbols-outlined text-lg transition-transform duration-200"
                    :class="productServicesOpen ? 'rotate-180' : ''">
                    expand_more
                </span>
            </button>

            {{-- Submenu --}}
            <div
                x-show="productServicesOpen"
                x-collapse
                class="ml-5 mt-1 space-y-1 border-l border-white/20 pl-3">

                <a href="{{ route('products.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white">
                    <span class="material-symbols-outlined text-lg">inventory</span>
                    Products & Inventory
                </a>

                <a href="{{ route('categories.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('categories.*') ? 'bg-white/15 text-white' : '' }}">
                    <span class="material-symbols-outlined text-lg">category</span>
                    Categories
                </a>

                
{{-- Services Dropdown --}}
<div x-data="{ servicesOpen: {{ request()->routeIs('services.*') ? 'true' : 'false' }} }">

    <button
        type="button"
        @click="servicesOpen = !servicesOpen"
        class="flex w-full items-center justify-between rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white">

        <span class="flex items-center gap-3">
            <span class="material-symbols-outlined text-lg">build</span>
            Services
        </span>

        <span
            class="material-symbols-outlined text-lg transition-transform duration-200"
            :class="servicesOpen ? 'rotate-180' : ''">
            expand_more
        </span>
    </button>

    <div
        x-show="servicesOpen"
        x-collapse
        class="ml-5 mt-1 space-y-1 border-l border-white/20 pl-3">

        <a href="{{ route('services.design-printing.index') }}"
           class="block rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white">
            Design & Printing
        </a>

        <a href="{{ route('services.education.index') }}"
           class="block rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white">
            Education
        </a>

        <a href="{{ route('services.ecitizen.index') }}"
           class="block rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white">
            eCitizen
        </a>

        <a href="{{ route('services.government.index') }}"
           class="block rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white">
            Government
        </a>
        <a href="{{ route('services.tsc.index') }}"
           class="block rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white">
            TSC Services
        </a>
        <a href="#"
           class="block rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white">
            Basic Computer
        </a>

    </div>
</div>


            </div>
        </div>

    </div>
</div>


        {{-- Finance --}}
        <div>
            <p class="mb-3 px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-white/50">
                Finance & Reports
            </p>

            <div class="space-y-1">

                {{-- M-PESA Transactions Dropdown --}}

{{-- Transactions Dropdown --}}
<div x-data="{ transactionsOpen: {{ request()->routeIs('transactions.*') ? 'true' : 'false' }} }">

    <button
        type="button"
        @click="transactionsOpen = !transactionsOpen"
        class="flex w-full items-center justify-between rounded-lg px-3 py-3 text-sm text-white/85 transition hover:bg-white/10 hover:text-white">

        <span class="flex items-center gap-3">
            <span class="material-symbols-outlined">receipt_long</span>
            Transactions
        </span>

        <span
            class="material-symbols-outlined text-lg transition-transform duration-200"
            :class="transactionsOpen ? 'rotate-180' : ''">
            expand_more
        </span>
    </button>

    <div
        x-show="transactionsOpen"
        x-collapse
        class="ml-5 mt-1 space-y-1 border-l border-white/20 pl-3">

        <a href="{{ route('transactions.index') }}"
           class="block rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('transactions.*') ? 'bg-white/15 text-white' : '' }}">

            All Transactions

        </a>

    </div>
</div>

                @if ($isAdmin)
                    <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-white/85 transition hover:bg-white/10 hover:text-white">
                        <span class="material-symbols-outlined">analytics</span>
                        Reports & Exports
                    </a>
                @endif

            </div>
        </div>

       {{-- System & Security --}}
@if ($isAdmin)
    <div>
        <p class="mb-3 px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-white/50">
            System & Security
        </p>

        <div class="space-y-1">

            <a href="{{ route('admin.roles.index') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-white/85 transition hover:bg-white/10 hover:text-white">
                <span class="material-symbols-outlined">admin_panel_settings</span>
                Roles & Permissions
            </a>

            <a href="{{ route('admin.audit-logs.index') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-white/85 transition hover:bg-white/10 hover:text-white">
                <span class="material-symbols-outlined">history</span>
                 System Audit Log
            </a>

        </div>
    </div>
@endif


{{-- Account Settings --}}
@if ($isAdmin)
    <div>
        <p class="mb-3 px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-white/50">
            Account Settings
        </p>

        <div class="space-y-1">
            <a href="{{ route('admin.profile.edit') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-white/85 transition hover:bg-white/10 hover:text-white">
                <span class="material-symbols-outlined">person</span>
                Profile
            </a>
        </div>
    </div>

    {{-- Website Settings --}}
    <div x-data="{ websiteSettingsOpen: {{ request()->routeIs('admin.website.*') ? 'true' : 'false' }} }">

        <p class="mb-3 px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-white/50">
            Website Management
        </p>

        <button
            type="button"
            @click="websiteSettingsOpen = !websiteSettingsOpen"
            class="flex w-full items-center justify-between rounded-lg px-3 py-3 text-sm text-white/85 transition hover:bg-white/10 hover:text-white">

            <span class="flex items-center gap-3">
                <span class="material-symbols-outlined">language</span>
                Website Settings
            </span>

            <span
                class="material-symbols-outlined text-lg transition-transform duration-200"
                :class="websiteSettingsOpen ? 'rotate-180' : ''">
                expand_more
            </span>
        </button>

        <div
            x-show="websiteSettingsOpen"
            x-collapse
            class="ml-5 mt-1 space-y-1 border-l border-white/20 pl-3">
            <a href="{{ route('admin.website.settings') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('admin.website.settings') ? 'bg-white/15 text-white' : '' }}">

    <span class="material-symbols-outlined text-lg">web</span>
    Header Settings
 
</a>

           <a href="{{ route('admin.homepage-slides.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('admin.homepage-slides.*') ? 'bg-white/15 text-white' : '' }}">
    <span class="material-symbols-outlined text-lg">view_carousel</span>
    Homepage Slider
</a>
<a href="{{ route('admin.website.homepage-content') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('admin.website.homepage-content*') ? 'bg-white/15 text-white' : '' }}">

    <span class="material-symbols-outlined text-lg">edit_note</span>
    Homepage Content

</a>

           
            <a href="{{ route('admin.documents.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('admin.documents.*') ? 'bg-white/15 text-white' : '' }}">

    <span class="material-symbols-outlined text-lg">folder_open</span>
    Document Centre

</a>

            <a href="{{ route('admin.website.settings.service-cards') }}" class="block rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white">
                <span class="material-symbols-outlined mr-2 align-middle text-lg">design_services</span>
                Services
            </a>
            {{-- About Us Management --}}
   <a href="{{ route('admin.about-us.edit') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-white/80 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('admin.about-us.*') ? 'bg-white/15 text-white' : '' }}">

    <span class="material-symbols-outlined text-lg">info</span>
    About Us

</a>

        </div>
    </div>
@endif


</aside>
