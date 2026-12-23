<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.favicon')

    <title>About Us | Skillful Computers</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Material Symbols --}}
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined">
</head>

<body class="min-h-screen bg-white">
{{-- ==========================================================
    SKILLFUL COMPUTERS — ABOUT PAGE
========================================================== --}}

{{-- PUBLIC HEADER --}}
@include('partials.public-header')

{{-- PAGE CONTENT --}}
<main>

    

  

{{-- ======================================================
    WHO WE ARE
======================================================= --}}

@if($content?->show_about)
<section class="bg-[#F6F8FC] px-5 py-16 sm:px-8 lg:px-12 lg:py-24">

    <div class="mx-auto max-w-6xl">

        <div class="relative overflow-hidden rounded-[2rem] border border-slate-100 bg-white p-7 shadow-[0_20px_60px_rgba(16,37,68,0.10)] sm:p-12 lg:p-16">

            {{-- BLUE TOP ACCENT --}}
            <div class="absolute right-0 top-0 h-2 w-40 rounded-bl-full bg-[#4169E1]"></div>

            <div class="relative">

                {{-- SECTION LABEL --}}
                <div class="mb-6 inline-flex items-center gap-2 rounded-full bg-[#E1ECF7] px-4 py-2">

                    <span class="material-symbols-outlined text-lg text-[#4169E1]">
                        business
                    </span>

                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#4169E1]">
                        Who We Are
                    </span>

                </div>

                {{-- HEADING --}}
                <h2 class="max-w-3xl text-3xl font-extrabold leading-tight text-[#102544] sm:text-4xl lg:text-5xl">
                    {{ $content->about_heading }}
                </h2>

                {{-- DESCRIPTION --}}
                <div class="mt-7 max-w-4xl whitespace-pre-line text-base leading-8 text-slate-600 sm:text-lg">
                    {{ $content->about_description }}
                </div>

                {{-- HIGHLIGHT --}}
                <div class="mt-10 flex flex-col gap-5 border-t border-slate-100 pt-7 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-center gap-3">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#4169E1] text-white">
                            <span class="material-symbols-outlined text-2xl">
                                devices
                            </span>
                        </div>

                        <div>
                            <h3 class="font-bold text-[#102544]">
                                More than just computers.
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Products, services and practical support.
                            </p>
                        </div>

                    </div>

                    <div class="flex items-center gap-2 text-sm font-semibold text-[#4169E1]">

                        <span class="material-symbols-outlined">
                            location_on
                        </span>

                        Matiliku Shopping Centre, Makueni County

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
@endif


   {{-- ======================================================
    WHY CHOOSE US
======================================================= --}}

@if($content && (
    filled($content->why_choose_us_heading) ||
    filled($content->why_choose_us_description) ||
    !empty($content->why_choose_us_items)
))
<section class="bg-white px-5 py-16 sm:px-8 lg:px-12 lg:py-24">

    <div class="mx-auto max-w-7xl">

        {{-- SECTION INTRODUCTION --}}
        <div class="mx-auto mb-14 max-w-3xl text-center">

            <span class="inline-flex items-center rounded-full bg-[#E1ECF7] px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] text-[#4169E1]">
                The Skillful Difference
            </span>

            <h2 class="mt-5 text-3xl font-extrabold text-[#102544] sm:text-4xl">
                {{ $content->why_choose_us_heading ?: 'Why customers choose us' }}
            </h2>

            <p class="mt-5 text-base leading-8 text-slate-600 sm:text-lg">
                {{ $content->why_choose_us_description }}
            </p>

        </div>

        {{-- REASONS CARDS --}}
        @php
            $reasonIcons = [
                'support_agent',
                'verified_user',
                'handshake',
            ];
        @endphp

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

            @foreach(($content->why_choose_us_items ?? []) as $index => $item)

                @if(filled($item['title'] ?? null) || filled($item['description'] ?? null))

                    <div class="rounded-3xl border border-slate-100 bg-white p-8 shadow-[0_10px_35px_rgba(16,37,68,0.06)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_45px_rgba(16,37,68,0.10)]">

                        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#E1ECF7] text-[#4169E1]">
                            <span class="material-symbols-outlined text-3xl">
                                {{ $reasonIcons[$index % count($reasonIcons)] }}
                            </span>
                        </div>

                        <h3 class="text-xl font-bold text-[#102544]">
                            {{ $item['title'] ?? '' }}
                        </h3>

                        <p class="mt-4 text-sm leading-7 text-slate-600">
                            {{ $item['description'] ?? '' }}
                        </p>

                    </div>

                @endif

            @endforeach

        </div>

    </div>

</section>
@endif

   {{-- ======================================================
    MISSION AND VISION
======================================================= --}}

@if($content?->show_mission_vision)
<section class="bg-[#F6F8FC] px-5 py-16 sm:px-8 lg:px-12 lg:py-24">

    <div class="mx-auto max-w-7xl">

        {{-- SECTION INTRODUCTION --}}
        <div class="mx-auto mb-14 max-w-3xl text-center">

            <span class="inline-flex items-center rounded-full bg-[#E1ECF7] px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] text-[#4169E1]">
                Our Purpose
            </span>

            <h2 class="mt-5 text-3xl font-extrabold text-[#102544] sm:text-4xl">
                What drives us forward
            </h2>

        </div>

        <div class="grid grid-cols-1 gap-7 md:grid-cols-2">

            {{-- MISSION --}}
            <div class="rounded-3xl bg-[#102544] p-8 text-white shadow-xl sm:p-10">

                <div class="mb-7 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10">
                    <span class="material-symbols-outlined text-3xl text-white">
                        flag
                    </span>
                </div>

                <h3 class="text-2xl font-bold">
                    Our Mission
                </h3>

                <p class="mt-5 text-base leading-8 text-white/80">
                    {{ $content->mission }}
                </p>

            </div>

            {{-- VISION --}}
            <div class="rounded-3xl border border-slate-100 bg-white p-8 shadow-xl sm:p-10">

                <div class="mb-7 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#E1ECF7]">
                    <span class="material-symbols-outlined text-3xl text-[#4169E1]">
                        visibility
                    </span>
                </div>

                <h3 class="text-2xl font-bold text-[#102544]">
                    Our Vision
                </h3>

                <p class="mt-5 text-base leading-8 text-slate-600">
                    {{ $content->vision }}
                </p>

            </div>

        </div>

    </div>

</section>
@endif


   {{-- ======================================================
    CORE VALUES
======================================================= --}}

@if($content && (
    filled($content->core_values_heading) ||
    !empty($content->core_values_items)
))
<section class="bg-white px-5 py-16 sm:px-8 lg:px-12 lg:py-24">

    <div class="mx-auto max-w-7xl">

        {{-- SECTION INTRODUCTION --}}
        <div class="mx-auto mb-14 max-w-3xl text-center">

            <span class="inline-flex items-center rounded-full bg-[#E1ECF7] px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] text-[#4169E1]">
                What We Stand For
            </span>

            <h2 class="mt-5 text-3xl font-extrabold text-[#102544] sm:text-4xl">
                {{ $content->core_values_heading ?: 'Our core values' }}
            </h2>

        </div>

        @php
            $valueIcons = [
                'verified',
                'favorite',
                'lightbulb',
                'reliability',
            ];
        @endphp

        {{-- CORE VALUES CARDS --}}
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

            @foreach(($content->core_values_items ?? []) as $index => $value)

                @if(filled($value['title'] ?? null) || filled($value['description'] ?? null))

                    <div class="rounded-3xl border border-slate-100 bg-white p-7 shadow-[0_10px_35px_rgba(16,37,68,0.06)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_45px_rgba(16,37,68,0.10)]">

                        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#E1ECF7] text-[#4169E1]">
                            <span class="material-symbols-outlined text-3xl">
                                {{ $valueIcons[$index % count($valueIcons)] }}
                            </span>
                        </div>

                        <h3 class="text-xl font-bold text-[#102544]">
                            {{ $value['title'] ?? '' }}
                        </h3>

                        <p class="mt-4 text-sm leading-7 text-slate-600">
                            {{ $value['description'] ?? '' }}
                        </p>

                    </div>

                @endif

            @endforeach

        </div>

    </div>

</section>
@endif

   {{-- ======================================================
    WHAT WE DO
======================================================= --}}

@if($content && (
    filled($content->what_we_do_heading) ||
    filled($content->what_we_do_description) ||
    !empty($content->what_we_do_items)
))
<section id="what-we-do" class="bg-[#F6F8FC] px-5 py-16 sm:px-8 lg:px-12 lg:py-24">

    <div class="mx-auto max-w-7xl">

        {{-- SECTION INTRODUCTION --}}
        <div class="mx-auto mb-14 max-w-3xl text-center">

            <span class="inline-flex items-center rounded-full bg-[#E1ECF7] px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] text-[#4169E1]">
                Our Services
            </span>

            <h2 class="mt-5 text-3xl font-extrabold text-[#102544] sm:text-4xl">
                {{ $content->what_we_do_heading ?: 'Practical solutions for everyday needs' }}
            </h2>

            <p class="mt-5 text-base leading-8 text-slate-600 sm:text-lg">
                {{ $content->what_we_do_description }}
            </p>

        </div>

        @php
            $serviceIcons = [
                'laptop_mac',
                'computer',
                'language',
                'school',
                'description',
                'design_services',
            ];
        @endphp

        {{-- SERVICES GRID --}}
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

            @foreach(($content->what_we_do_items ?? []) as $index => $service)

                @if(filled($service['title'] ?? null) || filled($service['description'] ?? null))

                    <div class="rounded-3xl border border-slate-100 bg-white p-8 shadow-[0_10px_35px_rgba(16,37,68,0.06)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_45px_rgba(16,37,68,0.10)]">

                        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#E1ECF7] text-[#4169E1]">
                            <span class="material-symbols-outlined text-3xl">
                                {{ $serviceIcons[$index % count($serviceIcons)] }}
                            </span>
                        </div>

                        <h3 class="text-xl font-bold text-[#102544]">
                            {{ $service['title'] ?? '' }}
                        </h3>

                        <p class="mt-4 text-sm leading-7 text-slate-600">
                            {{ $service['description'] ?? '' }}
                        </p>

                    </div>

                @endif

            @endforeach

        </div>

    </div>

</section>
@endif


    

</main>


{{-- ==========================================================
    WEBSITE FOOTER
    Paste the exact footer markup you shared here.
    It uses the existing dynamic $footerContent values.
========================================================== --}}
{{-- WEBSITE FOOTER --}}
<footer class="bg-[#4169E1] text-white">
    <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8 lg:px-12 lg:py-16">

        <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-12 lg:gap-10">

            {{-- COLUMN 1: BRAND AND M-PESA --}}
            <div class="flex flex-col gap-8 lg:col-span-4">

                <div class="space-y-4">
                    <a href="{{ url('/') }}"
                       class="inline-flex items-center gap-3 text-white transition-opacity hover:opacity-85">

                        <span class="material-symbols-outlined text-3xl" aria-hidden="true">
                            computer
                        </span>

                        <span class="text-xl font-bold tracking-tight">
                            {{ $footerContent['brand_name'] ?? 'Skillful Computers' }}
                        </span>
                    </a>

                    <p class="max-w-sm text-sm leading-7 text-blue-100">
                        {{ $footerContent['brand_description'] ?? '' }}
                    </p>
                </div>

                {{-- M-PESA PAYMENT CARD --}}
                <div class="max-w-sm rounded-2xl border border-white/20 bg-white/10 p-6 shadow-sm">

                    <div class="mb-6 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-green-400"></span>

                            <span class="text-xs font-bold uppercase tracking-widest text-white">
                                M-PESA Payments
                            </span>
                        </div>

                        <span class="text-xs font-medium text-blue-100">
                            Lipa na M-PESA
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-5">
                        <div>
                            <p class="text-xs font-medium text-blue-100">
                                Paybill Number
                            </p>

                            <p class="mt-2 font-mono text-lg font-bold tracking-wider text-white">
                                {{ $footerContent['paybill'] ?? '' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-blue-100">
                                Account Number
                            </p>

                            <p class="mt-2 break-words font-mono text-lg font-bold tracking-wider text-white">
                                {{ $footerContent['account_number'] ?? '' }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>


            {{-- COLUMN 2: CONTACT INFORMATION --}}
            <div class="flex flex-col gap-7 lg:col-span-4">

                <div class="space-y-3">
                    <h3 class="text-sm font-bold uppercase tracking-widest text-white">
                        Visit or Contact Us
                    </h3>

                    <p class="text-sm leading-6 text-blue-100">
                        Find us or get in touch with our team for assistance.
                    </p>
                </div>

                <div class="space-y-6">

                    {{-- PHONE --}}
                    @if(!empty($footerContent['phone']))
                        <a href="{{ $footerContent['phone_link'] ?? '#' }}"
                           class="group flex items-start gap-4 text-white transition-opacity hover:opacity-80">

                            <span class="material-symbols-outlined mt-0.5 text-xl text-blue-200"
                                  aria-hidden="true">
                                call
                            </span>

                            <span>
                                <span class="mb-1 block text-xs font-medium text-blue-200">
                                    Phone / WhatsApp
                                </span>

                                <span class="text-sm font-semibold tracking-wide">
                                    {{ $footerContent['phone'] }}
                                </span>
                            </span>
                        </a>
                    @endif


                    {{-- EMAIL --}}
                    @if(!empty($footerContent['email']))
                        <a href="mailto:{{ $footerContent['email'] }}"
                           class="group flex items-start gap-4 text-white transition-opacity hover:opacity-80">

                            <span class="material-symbols-outlined mt-0.5 text-xl text-blue-200"
                                  aria-hidden="true">
                                mail
                            </span>

                            <span>
                                <span class="mb-1 block text-xs font-medium text-blue-200">
                                    Email Address
                                </span>

                                <span class="break-all text-sm font-semibold">
                                    {{ $footerContent['email'] }}
                                </span>
                            </span>
                        </a>
                    @endif


                    {{-- LOCATION --}}
                    @if(!empty($footerContent['location']))
                        <div class="flex items-start gap-4 text-white">

                            <span class="material-symbols-outlined mt-0.5 text-xl text-blue-200"
                                  aria-hidden="true">
                                location_on
                            </span>

                            <span>
                                <span class="mb-1 block text-xs font-medium text-blue-200">
                                    Our Location
                                </span>

                                <span class="text-sm font-semibold leading-6">
                                    {{ $footerContent['location'] }}
                                </span>
                            </span>
                        </div>
                    @endif

                </div>
            </div>


            {{-- COLUMN 3: CUSTOMER SUPPORT AND STAFF PORTAL --}}
            <div class="flex flex-col gap-8 lg:col-span-4">

                <div class="space-y-3">
                    <h3 class="text-sm font-bold uppercase tracking-widest text-white">
                        Talk to Our Team
                    </h3>

                    <p class="text-sm leading-7 text-blue-100">
                        Contact us for enquiries, quotations, bookings and order follow-up.
                        Our team is ready to assist you.
                    </p>
                </div>


                {{-- CONTACT BUTTONS --}}
                <div class="flex flex-col gap-3 sm:flex-row lg:flex-col xl:flex-row">

                    @if(!empty($footerContent['whatsapp_number']))
                        <a href="https://wa.me/{{ preg_replace('/\D+/', '', $footerContent['whatsapp_number']) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex min-h-12 flex-1 items-center justify-center gap-2 rounded-full bg-[#16A34A] px-5 py-3 text-sm font-bold text-white shadow-sm transition-all hover:bg-green-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-[#4169E1]">

                            <span class="material-symbols-outlined text-xl" aria-hidden="true">
                                chat
                            </span>

                            WhatsApp Us
                        </a>
                    @endif


                    @if(!empty($footerContent['phone_link']))
                        <a href="{{ $footerContent['phone_link'] }}"
                           class="inline-flex min-h-12 flex-1 items-center justify-center gap-2 rounded-full border border-white/60 px-5 py-3 text-sm font-bold text-white transition-all hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-[#4169E1]">

                            <span class="material-symbols-outlined text-xl" aria-hidden="true">
                                call
                            </span>

                            Call Us
                        </a>
                    @endif

                </div>


                {{-- STAFF PORTAL --}}
                <div class="flex flex-col gap-4 border-t border-white/20 pt-6 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-blue-200">
                            Internal Access
                        </p>

                        <p class="mt-1 text-base font-bold text-white">
                            Staff Portal
                        </p>
                    </div>

                    <a href="{{ $footerContent['staff_portal_url'] ?? route('login') }}"
                       class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-bold text-[#006194] shadow-sm transition-all hover:bg-blue-50 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-[#006194]">

                        {{ $footerContent['staff_portal_label'] ?? 'Staff Login' }}

                        <span class="material-symbols-outlined text-lg" aria-hidden="true">
                            north_east
                        </span>
                    </a>

                </div>

            </div>

        </div>


        {{-- FOOTER BOTTOM BAR --}}
        <div class="mt-14 flex flex-col gap-5 border-t border-white/20 pt-7 sm:flex-row sm:items-center sm:justify-between">

            <p class="text-sm text-blue-100">
                &copy; {{ now()->year }}

                <span class="font-semibold text-white">
                    {{ $footerContent['brand_name'] ?? 'Skillful Computers' }}
                </span>.

                All rights reserved.
            </p>


            {{-- DYNAMIC FOOTER NAVIGATION --}}
            <nav aria-label="Footer navigation"
                 class="flex flex-wrap items-center gap-x-7 gap-y-3 text-sm font-medium text-blue-100">

                @if(!empty($footerContent['link_one_label']))
                    <a href="{{ $footerContent['link_one_url'] ?? '#' }}"
                       class="transition-colors hover:text-white hover:underline focus:outline-none focus:underline">
                        {{ $footerContent['link_one_label'] }}
                    </a>
                @endif

                @if(!empty($footerContent['link_two_label']))
                    <a href="{{ $footerContent['link_two_url'] ?? '#' }}"
                       class="transition-colors hover:text-white hover:underline focus:outline-none focus:underline">
                        {{ $footerContent['link_two_label'] }}
                    </a>
                @endif

                @if(!empty($footerContent['link_three_label']))
                    <a href="{{ $footerContent['link_three_url'] ?? '#' }}"
                       class="transition-colors hover:text-white hover:underline focus:outline-none focus:underline">
                        {{ $footerContent['link_three_label'] }}
                    </a>
                @endif

            </nav>

        </div>

    </div>
</footer>
</body>
</html>
