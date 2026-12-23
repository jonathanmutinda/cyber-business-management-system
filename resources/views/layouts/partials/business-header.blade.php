
<header class="sticky top-0 z-30 border-b border-gray-200 bg-white/95 backdrop-blur">

    <div class="flex min-h-20 items-center justify-between gap-4 px-5 py-4 sm:px-8">

        {{-- Mobile menu and page title --}}
        <div class="flex min-w-0 items-center gap-3">

            <button
                type="button"
                @click="mobileMenuOpen = true"
                aria-label="Open navigation menu"
                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-100 lg:hidden">

                <span class="material-symbols-outlined">menu</span>
            </button>

            <div class="min-w-0">
                <h1 class="truncate font-display text-xl text-brand-navy sm:text-2xl">
                    @yield('page-title', 'Dashboard Overview')
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    @yield('page-subtitle', 'Manage your business operations from one place.')
                </p>
            </div>

        </div>

        {{-- Header actions --}}
        {{-- Header actions --}}

{{-- Header actions --}}
<div class="flex shrink-0 items-center gap-3">

    {{-- M-PESA Payment --}}
    <button
        type="button"
        disabled
        title="M-PESA payments coming soon"
        class="inline-flex items-center gap-2 rounded-lg bg-[#00A651] px-5 py-3 text-sm font-bold text-white shadow-md">

        <span class="material-symbols-outlined text-xl">payments</span>
        <span>Make M-PESA Payment</span>
    </button>

    {{-- Logout --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button
            type="submit"
            class="inline-flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-100">

            <span class="material-symbols-outlined text-xl">logout</span>
            <span>Logout</span>
        </button>
    </form>

</div>


</header>
