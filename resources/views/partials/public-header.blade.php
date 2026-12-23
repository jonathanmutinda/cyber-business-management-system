
@php
    $websiteSettings = \App\Models\WebsiteSetting::first();

    // Shared brand gradient for contact bar and footer.
    $contactGradient = 'linear-gradient(110deg, #4169E1 0%, #365DB8 48%, #CC5500 100%)';

    $contactLocation = $websiteSettings?->contact_location
        ?? 'Matiliku Shopping Centre, Makueni County, Kenya';

    $contactPhone = $websiteSettings?->contact_phone ?? '0723 331256';

    $contactEmail = $websiteSettings?->contact_email
        ?? 'skillfulcomputers@gmail.com';
@endphp


{{-- =========================================================
     CONTACT BAR
========================================================= --}}

@if(!$websiteSettings || $websiteSettings->contact_bar_enabled)
<div
    class="hidden py-2.5 text-[13px] font-medium text-white md:block"
    style="background: {{ $contactGradient }};"
>
    <div class="mx-auto flex w-[min(1160px,calc(100%-36px))] items-center justify-between gap-5">

        {{-- LOCATION --}}
        <div class="flex items-center gap-2">
            <svg class="h-4 w-4 shrink-0 text-white"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 viewBox="0 0 24 24"
                 aria-hidden="true">
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z"
                />
                <circle cx="12" cy="9" r="2.5"/>
            </svg>

            <span>{{ $contactLocation }}</span>
        </div>

        {{-- PHONE AND EMAIL --}}
        <div class="flex items-center gap-6">

            <div class="flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0 text-white"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     viewBox="0 0 24 24"
                     aria-hidden="true">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M22 16.92v3a2 2 0 0 1-2.18 2
                        19.79 19.79 0 0 1-8.63-3.07
                        19.5 19.5 0 0 1-6-6
                        19.79 19.79 0 0 1-3.07-8.67
                        A2 2 0 0 1 4.11 2h3
                        a2 2 0 0 1 2 1.72
                        c.12.96.36 1.9.7 2.8
                        a2 2 0 0 1-.45 2.11L8.09 9.91
                        a16 16 0 0 0 6 6l1.27-1.27
                        a2 2 0 0 1 2.11-.45
                        c.9.34 1.84.58 2.8.7
                        A2 2 0 0 1 22 16.92Z"
                    />
                </svg>

                <span>
                    Call / WhatsApp:
                    <a href="tel:{{ $contactPhone }}"
                       class="ml-1 font-semibold text-white underline-offset-4 transition-opacity hover:underline hover:opacity-80">
                        {{ $contactPhone }}
                    </a>
                </span>
            </div>

            <a href="mailto:{{ $contactEmail }}"
               class="text-white underline-offset-4 transition-opacity hover:underline hover:opacity-80">
                {{ $contactEmail }}
            </a>

        </div>
    </div>
</div>
@endif


{{-- =========================================================
     MAIN NAVIGATION - MATERIAL DESIGN 3
========================================================= --}}

<header
    x-data="{ mobileMenuOpen: false }"
    class="sticky top-0 z-50 border-b border-slate-200/80 bg-[#E1ECF7] shadow-[0_1px_3px_rgba(15,23,42,0.04)]"
>
<div class="mx-auto flex min-h-[64px] w-[min(1160px,calc(100%-28px))] items-center justify-between gap-3 sm:min-h-[76px] sm:w-[min(1160px,calc(100%-36px))] sm:gap-5">
{{-- BRAND LOGO --}}
<a
    href="{{ url('/') }}"
    class="group flex shrink-0 items-center rounded-lg focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-sky-100"
    aria-label="Skillful Computers homepage"
>
    @if($websiteSettings?->logo_path)
        <img
            src="{{ asset('storage/' . $websiteSettings->logo_path) }}"
            alt="Skillful Computers"
            class="h-10 w-auto max-w-[160px] object-contain transition-transform duration-200 sm:h-12 sm:max-w-[200px] group-hover:scale-[1.02]"
        >
    @else
        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#102544] text-xl font-bold text-white shadow-sm">
            S
        </span>
    @endif
</a>


        {{-- DESKTOP NAVIGATION --}}
        <nav
            class="hidden items-center gap-0.5 lg:flex"
            aria-label="Main navigation"
        >

            <a href="{{ url('/#products') }}"
               class="rounded-full px-3 py-2.5 text-sm font-medium text-slate-700 transition-colors duration-200 hover:bg-sky-50 hover:text-[#0284C7] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-300">
                Items &amp; Prices
            </a>

            <a href="{{ url('/#featured-services') }}"
               class="rounded-full px-3 py-2.5 text-sm font-medium text-slate-700 transition-colors duration-200 hover:bg-sky-50 hover:text-[#0284C7] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-300">
                Services
            </a>

            {{-- ABOUT US --}}
            <a href="{{ route('about') }}"
               class="rounded-full px-3 py-2.5 text-sm font-medium text-slate-700 transition-colors duration-200 hover:bg-sky-50 hover:text-[#0284C7] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-300">
                About Us
            </a>

            <a href="{{ url('/#contact') }}"
               class="rounded-full px-3 py-2.5 text-sm font-medium text-slate-700 transition-colors duration-200 hover:bg-sky-50 hover:text-[#0284C7] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-300">
                Document Centre
            </a>

            <a href="{{ url('/#basic-computer-training') }}"
               class="rounded-full px-3 py-2.5 text-sm font-medium text-slate-700 transition-colors duration-200 hover:bg-sky-50 hover:text-[#0284C7] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-300">
                Training
            </a>

    
            <a href="{{ url('/#order') }}"
               class="rounded-full px-3 py-2.5 text-sm font-medium text-slate-700 transition-colors duration-200 hover:bg-sky-50 hover:text-[#0284C7] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-300">
                Contact
            </a>

        </nav>


       {{-- DESKTOP PRIMARY ACTION --}}
<button
    type="button"
    onclick="openGeneralCheckout()"
    class="hidden min-h-11 shrink-0 items-center justify-center gap-2 rounded-full bg-[#CC5500] px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#A94400] hover:shadow-md focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#CC5500]/30 lg:inline-flex"
>
    <span>Place an Order</span>

    <svg class="h-4 w-4"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         viewBox="0 0 24 24"
         aria-hidden="true">
        <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M5 12h14m-6-6 6 6-6 6"
        />
    </svg>
</button>


        {{-- MOBILE MENU TOGGLE --}}
        <button
            type="button"
            @click="mobileMenuOpen = !mobileMenuOpen"
            class="inline-flex h-11 w-11 items-center justify-center rounded-full text-slate-700 transition-colors duration-200 hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-sky-100 lg:hidden"
            :aria-expanded="mobileMenuOpen.toString()"
            aria-controls="mobile-navigation"
            aria-label="Toggle navigation menu"
        >

            <svg
                x-show="!mobileMenuOpen"
                class="h-6 w-6"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
                aria-hidden="true"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M4 6h16M4 12h16M4 18h16"
                />
            </svg>

            <svg
                x-show="mobileMenuOpen"
                x-cloak
                class="h-6 w-6"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
                aria-hidden="true"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="m6 6 12 12M18 6 6 18"
                />
            </svg>

        </button>

    </div>


    {{-- =====================================================
         MOBILE NAVIGATION
    ====================================================== --}}

    <div
        id="mobile-navigation"
        x-show="mobileMenuOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        @click.outside="mobileMenuOpen = false"
        @keydown.escape.window="mobileMenuOpen = false"
        class="border-t border-slate-100 bg-white shadow-lg lg:hidden"
    >

        <nav
            class="mx-auto flex w-[min(1160px,calc(100%-36px))] flex-col py-3"
            aria-label="Mobile navigation"
        >

            <a @click="mobileMenuOpen = false"
               href="{{ url('/#products') }}"
               class="rounded-lg px-4 py-3 text-sm font-medium text-slate-700 transition-colors hover:bg-sky-50 hover:text-[#0284C7]">
                Items &amp; Prices
            </a>

            <a @click="mobileMenuOpen = false"
               href="{{ url('/#featured-services') }}"
               class="rounded-lg px-4 py-3 text-sm font-medium text-slate-700 transition-colors hover:bg-sky-50 hover:text-[#0284C7]">
                Services
            </a>

            {{-- ABOUT US --}}
            <a @click="mobileMenuOpen = false"
               href="{{ route('about') }}"
               class="rounded-lg px-4 py-3 text-sm font-medium text-slate-700 transition-colors hover:bg-sky-50 hover:text-[#0284C7]">
                About Us
            </a>

            <a @click="mobileMenuOpen = false"
               href="{{ url('/#contact') }}"
               class="rounded-lg px-4 py-3 text-sm font-medium text-slate-700 transition-colors hover:bg-sky-50 hover:text-[#0284C7]">
                Document Centre
            </a>

            <a @click="mobileMenuOpen = false"
               href="{{ url('/#basic-computer-training') }}"
               class="rounded-lg px-4 py-3 text-sm font-medium text-slate-700 transition-colors hover:bg-sky-50 hover:text-[#0284C7]">
                Training
            </a>

           

            <a @click="mobileMenuOpen = false"
               href="{{ url('/#order') }}"
               class="rounded-lg px-4 py-3 text-sm font-medium text-slate-700 transition-colors hover:bg-sky-50 hover:text-[#0284C7]">
                Contact
            </a>


            {{-- MOBILE PRIMARY ACTION --}}
{{-- MOBILE PRIMARY ACTION --}}
<button
    type="button"
    @click="mobileMenuOpen = false; openGeneralCheckout()"
    class="mt-3 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-[#CC5500] px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-[#A94400] hover:shadow-md focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#CC5500]/30"
>
    <span>Place an Order</span>

    <svg class="h-4 w-4"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         viewBox="0 0 24 24"
         aria-hidden="true">
        <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M5 12h14m-6-6 6 6-6 6"
        />
    </svg>
</button>
        </nav>
    </div>

</header>
{{-- REUSABLE PRODUCT CHECKOUT POPUP --}}
@include('partials.product-checkout-modal')