
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Skillful Computers | Matiliku, Makueni</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

   
    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .material-symbols-outlined {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-variation-settings: 'FILL' 0, 'wght' 400;
            line-height: 1;
            white-space: nowrap;
        }

        /* HERO SLIDER */

        .hero-slide-layer {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .hero-slide-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            max-width: none;
            object-fit: cover;
            object-position: center;
        }

        /* SERVICE HIGHLIGHTS MARQUEE */

        @keyframes marquee-rtl {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        .marquee-viewport {
            overflow: hidden;

            mask-image: linear-gradient(
                to right,
                transparent 0%,
                #000 4%,
                #000 96%,
                transparent 100%
            );

            -webkit-mask-image: linear-gradient(
                to right,
                transparent 0%,
                #000 4%,
                #000 96%,
                transparent 100%
            );
        }

        .marquee-track {
            display: flex;
            width: max-content;
            animation: marquee-rtl 30s linear infinite;
            will-change: transform;
        }

        .marquee-viewport:hover .marquee-track {
            animation-play-state: paused;
        }

        .marquee-item {
            transition: background-color 0.25s ease;
        }

        /* CATEGORY FILTERS */

        .cat-pill {
            transition: all 0.25s ease;
        }

        .cat-pill.active {
            background: #0B1F44;
            color: white;
            border-color: #0B1F44;
            font-weight: 700;
        }

        /* SERVICE CARDS */

        .service-card {
            animation: cardEnter 0.4s ease both;
            transition:
                transform 0.3s ease,
                box-shadow 0.3s ease,
                border-color 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
            border-color: #BFDBFE;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08);
        }

        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .marquee-track {
                animation: none;
            }

            .service-card {
                animation: none;
                transition: none;
            }

            .hero-slide-layer {
                transition: none !important;
            }
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 antialiased">

    {{-- EXISTING PUBLIC HEADER: DO NOT CHANGE --}}
    @include('partials.public-header')

    @php
        /*
        |--------------------------------------------------------------------------
        | HOMEPAGE SLIDES
        |--------------------------------------------------------------------------
        | Keep the existing homepage slide data source.
        */

        $homepageSlides = ($slides ?? collect())->map(function ($slide) {
            return [
                'image' => asset('storage/' . $slide->image_path),
                'title' => $slide->title,
                'highlighted' => $slide->highlighted_text,
                'description' => $slide->description,
                'primary_text' => $slide->primary_button_text,
                'primary_link' => $slide->primary_button_link,
                'secondary_text' => $slide->secondary_button_text,
                'secondary_link' => $slide->secondary_button_link,
                'alignment' => $slide->text_alignment ?: 'left',
                'overlay' => $slide->overlay_opacity ?? 65,
            ];
        })->values();

        /*
        |--------------------------------------------------------------------------
        | SERVICE CATEGORY MAPPING
        |--------------------------------------------------------------------------
        | Only the following homepage categories are supported:
        | gov   = eCitizen
        | edu   = TSC
        | print = Printing & Design
        | cyber = Digital & Cyber
        |
        | Education and Stationery are intentionally excluded.
        */

        $getServiceCategory = function ($category) {
            $category = strtolower(trim((string) $category));

            // eCitizen only
            if (
                str_contains($category, 'ecitizen') ||
                str_contains($category, 'e-citizen')
            ) {
                return 'gov';
            }

            // TSC only: do not include general Education services
            if (
                preg_match('/\btsc\b/', $category) ||
                str_contains($category, 'teachers service commission')
            ) {
                return 'edu';
            }

            // Printing and Design
            if (
                str_contains($category, 'print') ||
                str_contains($category, 'design') ||
                str_contains($category, 'graphic')
            ) {
                return 'print';
            }

            // Digital and Cyber
            if (
                str_contains($category, 'digital') ||
                str_contains($category, 'cyber') ||
                str_contains($category, 'computer') ||
                str_contains($category, 'training') ||
                str_contains($category, 'online')
            ) {
                return 'cyber';
            }

            return null;
        };

        $categoryColors = [
            'gov' => [
                'bg' => 'bg-[#E8F0FE]',
                'text' => 'text-[#1D4ED8]',
                'icon' => 'account_balance',
                'label' => 'eCitizen',
            ],

            'edu' => [
                'bg' => 'bg-[#EFF6FF]',
                'text' => 'text-[#2563EB]',
                'icon' => 'school',
                'label' => 'TSC Services',
            ],

            'print' => [
                'bg' => 'bg-[#FFF1E6]',
                'text' => 'text-[#9A3412]',
                'icon' => 'print',
                'label' => 'Printing & Design',
            ],

            'cyber' => [
                'bg' => 'bg-[#FEF3C7]',
                'text' => 'text-[#B45309]',
                'icon' => 'laptop_mac',
                'label' => 'Digital & Cyber',
            ],
        ];

        /*
         * Only include services that have a recognized homepage category.
         * The collection is expected to be supplied by the existing
         * homepage data source.
         */
        $homepageServices = collect($featuredServices ?? [])
            ->map(function ($service) use ($getServiceCategory) {
                $service->homepage_category = $getServiceCategory(
                    $service->homepage_category ?? $service->category ?? ''
                );

                return $service;
            })
            ->filter(function ($service) {
                return !is_null($service->homepage_category);
            })
            ->values();

        $categorySummaries = [
            'all' => 'Explore our available eCitizen, TSC, printing, design and digital support services.',

            'gov' => 'Get assistance with services available through the eCitizen platform.',

            'edu' => 'Get assistance with Teachers Service Commission (TSC) services and related online processes.',

            'print' => 'Explore our printing, graphic design, branding and document production services.',

            'cyber' => 'Get reliable computer, internet, document processing and digital support services.',
        ];
    @endphp

    <main>

        {{-- =========================================================
             HERO SLIDER
        ========================================================== --}}

        <section
            id="home"
            x-data="{
                slides: @js($homepageSlides),
                active: 0,
                timer: null,

                next() {
                    if (this.slides.length > 1) {
                        this.active = (this.active + 1) % this.slides.length;
                    }
                },

                previous() {
                    if (this.slides.length > 1) {
                        this.active = (this.active - 1 + this.slides.length) % this.slides.length;
                    }
                },

                goTo(index) {
                    this.active = index;
                    this.stop();
                    this.start();
                },

                start() {
                    if (this.slides.length > 1 && !this.timer) {
                        this.timer = setInterval(() => this.next(), 7000);
                    }
                },

                stop() {
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                }
            }"
            x-init="start()"
            @mouseenter="stop()"
            @mouseleave="start()"
            class="relative isolate h-[560px] w-full overflow-hidden bg-[#102544] lg:h-[650px]"
        >

            {{-- SLIDE BACKGROUNDS --}}

            <template x-for="(slide, index) in slides" :key="'background-' + index">

                <div
                    x-show="active === index"
                    x-transition:enter="transition ease-out duration-1000"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    class="hero-slide-layer"
                >

                    <img
                        :src="slide.image"
                        :alt="slide.title"
                        class="hero-slide-image"
                    >

                    <div
                        class="absolute inset-0"
                        :style="`background: linear-gradient(90deg, rgba(5,20,42,${slide.overlay / 100}) 0%, rgba(5,20,42,${slide.overlay / 100 * 0.8}) 50%, rgba(5,20,42,0.15) 100%)`"
                    ></div>

                </div>

            </template>

            {{-- FALLBACK BACKGROUND --}}

            <div
                x-show="slides.length === 0"
                class="absolute inset-0 bg-gradient-to-br from-[#102544] via-[#075985] to-[#172554]"
            >
                <div class="absolute inset-0 bg-gradient-to-r from-[#102544]/90 via-[#102544]/60 to-transparent"></div>
            </div>

            {{-- HERO CONTENT --}}

            <div class="relative z-10 mx-auto flex h-full w-full max-w-7xl items-center px-6 py-20 lg:px-20 xl:px-24">

                <template x-for="(slide, index) in slides" :key="'content-' + index">

                    <div
                        x-show="active === index"
                        x-transition:enter="transition ease-out duration-700 delay-200"
                        x-transition:enter-start="opacity-0 translate-y-6"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="w-full max-w-3xl"
                        :class="{
                            'mr-auto text-left': slide.alignment === 'left',
                            'mx-auto text-center': slide.alignment === 'center',
                            'ml-auto text-right': slide.alignment === 'right'
                        }"
                    >

                        <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-sky-200 backdrop-blur-md">

                            <span class="h-2 w-2 rounded-full bg-[#FFC857]"></span>

                            Skillful Computers

                        </div>

                        <h1 class="text-4xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl lg:text-7xl">

                            <span x-text="slide.title"></span>

                            <span
                                x-show="slide.highlighted"
                                class="mt-2 block text-[#FFC857]"
                                x-text="slide.highlighted"
                            ></span>

                        </h1>

                        <p
                            x-show="slide.description"
                            class="mt-7 max-w-2xl text-base leading-8 text-white/80 sm:text-lg"
                            :class="{
                                'mr-auto': slide.alignment === 'left',
                                'mx-auto': slide.alignment === 'center',
                                'ml-auto': slide.alignment === 'right'
                            }"
                            x-text="slide.description"
                        ></p>

                        <div
                            class="mt-9 flex flex-wrap gap-4"
                            :class="{
                                'justify-start': slide.alignment === 'left',
                                'justify-center': slide.alignment === 'center',
                                'justify-end': slide.alignment === 'right'
                            }"
                        >

                            <a
                                x-show="slide.primary_text && slide.primary_link"
                                :href="slide.primary_link"
                                class="inline-flex items-center gap-3 rounded-lg bg-[#F07828] px-7 py-4 text-sm font-bold text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:bg-orange-600"
                            >
                                <span x-text="slide.primary_text"></span>

                                <span class="material-symbols-outlined text-lg">
                                    arrow_forward
                                </span>
                            </a>

                            <a
                                x-show="slide.secondary_text && slide.secondary_link"
                                :href="slide.secondary_link"
                                class="inline-flex items-center gap-3 rounded-lg border border-white/50 bg-white/10 px-7 py-4 text-sm font-bold text-white backdrop-blur-md transition duration-300 hover:-translate-y-1 hover:bg-white hover:text-[#102544]"
                            >
                                <span x-text="slide.secondary_text"></span>
                            </a>

                        </div>

                    </div>

                </template>

                {{-- EMPTY SLIDER STATE --}}

                <div
                    x-show="slides.length === 0"
                    class="max-w-3xl text-left"
                >

                    <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-sky-200">

                        <span class="h-2 w-2 rounded-full bg-[#FFC857]"></span>

                        Your Local Technology Partner

                    </div>

                    <h1 class="text-4xl font-extrabold leading-tight text-white sm:text-5xl lg:text-7xl">

                        Welcome to Skillful Computers

                        <span class="mt-2 block text-[#FFC857]">
                            Technology Made Simple.
                        </span>

                    </h1>

                    <p class="mt-7 max-w-2xl text-base leading-8 text-white/80 sm:text-lg">

                        Your trusted partner for technology, printing, digital services and practical computer training.

                    </p>

                    <a
                        href="#featured-services"
                        class="mt-8 inline-flex items-center gap-3 rounded-lg bg-[#F07828] px-7 py-4 text-sm font-bold text-white shadow-lg transition hover:bg-orange-600"
                    >
                        Explore Our Services

                        <span class="material-symbols-outlined">
                            arrow_forward
                        </span>
                    </a>

                </div>

            </div>

            {{-- SLIDER CONTROLS --}}

            <div
                x-show="slides.length > 1"
                class="absolute bottom-8 left-0 right-0 z-20"
            >

                <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-6 lg:px-12">

                    <div class="flex items-center gap-3">

                        <template x-for="(slide, index) in slides" :key="'indicator-' + index">

                            <button
                                type="button"
                                @click="goTo(index)"
                                :aria-label="`Go to slide ${index + 1}`"
                                :aria-current="active === index ? 'true' : 'false'"
                                class="h-1.5 rounded-full transition-all duration-300"
                                :class="active === index
                                    ? 'w-12 bg-[#FFC857]'
                                    : 'w-5 bg-white/40 hover:bg-white'"
                            ></button>

                        </template>

                    </div>

                    <div class="flex items-center gap-3">

                        <button
                            type="button"
                            @click="previous()"
                            aria-label="Previous slide"
                            class="flex h-11 w-11 items-center justify-center rounded-full border border-white/40 text-white transition hover:bg-white hover:text-[#102544]"
                        >
                            <span class="material-symbols-outlined">
                                arrow_back
                            </span>
                        </button>

                        <button
                            type="button"
                            @click="next()"
                            aria-label="Next slide"
                            class="flex h-11 w-11 items-center justify-center rounded-full border border-white/40 text-white transition hover:bg-white hover:text-[#102544]"
                        >
                            <span class="material-symbols-outlined">
                                arrow_forward
                            </span>
                        </button>

                    </div>

                </div>

            </div>

        </section>

        {{-- =========================================================
             ANIMATED SERVICE HIGHLIGHTS STRIP
        ========================================================== --}}

        <section
            aria-label="Our featured service areas"
            class="w-full border-b border-slate-200/80 bg-white py-5"
        >

            <div class="marquee-viewport mx-auto max-w-7xl">

                <div class="marquee-track">

                    {{-- FIRST SET --}}

                    <div class="flex shrink-0 items-center gap-10 pr-10">

                        {{-- ECITIZEN --}}

                        <a href="#featured-services" class="marquee-item flex shrink-0 items-center gap-3.5 rounded-xl px-3 py-2 hover:bg-slate-50">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#E8F0FE] text-[#1D4ED8]">
                                <span class="material-symbols-outlined text-[22px]">account_balance</span>
                            </div>

                            <div>
                                <div class="text-[15px] font-bold leading-snug text-[#0F172A]">
                                    eCitizen Services
                                </div>

                                <div class="text-[13.5px] leading-snug text-slate-500">
                                    Guided portal assistance
                                </div>
                            </div>

                        </a>

                        {{-- TSC --}}

                        <a href="#featured-services" class="marquee-item flex shrink-0 items-center gap-3.5 rounded-xl px-3 py-2 hover:bg-slate-50">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EFF6FF] text-[#2563EB]">
                                <span class="material-symbols-outlined text-[22px]">school</span>
                            </div>

                            <div>
                                <div class="text-[15px] font-bold leading-snug text-[#0F172A]">
                                    TSC Services
                                </div>

                                <div class="text-[13.5px] leading-snug text-slate-500">
                                    Teachers Service Commission support
                                </div>
                            </div>

                        </a>

                        {{-- PRINTING --}}

                        <a href="#featured-services" class="marquee-item flex shrink-0 items-center gap-3.5 rounded-xl px-3 py-2 hover:bg-slate-50">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#FFF1E6] text-[#9A3412]">
                                <span class="material-symbols-outlined text-[22px]">print</span>
                            </div>

                            <div>
                                <div class="text-[15px] font-bold leading-snug text-[#0F172A]">
                                    Printing & Design
                                </div>

                                <div class="text-[13.5px] leading-snug text-slate-500">
                                    Printing, graphics & branding
                                </div>
                            </div>

                        </a>

                        {{-- DIGITAL AND CYBER --}}

                        <a href="#featured-services" class="marquee-item flex shrink-0 items-center gap-3.5 rounded-xl px-3 py-2 hover:bg-slate-50">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#FEF3C7] text-[#B45309]">
                                <span class="material-symbols-outlined text-[22px]">laptop_mac</span>
                            </div>

                            <div>
                                <div class="text-[15px] font-bold leading-snug text-[#0F172A]">
                                    Digital & Cyber
                                </div>

                                <div class="text-[13.5px] leading-snug text-slate-500">
                                    Computer and digital support
                                </div>
                            </div>

                        </a>

                    </div>

                    {{-- DUPLICATE SET FOR SEAMLESS LOOP --}}

                    <div
                        class="flex shrink-0 items-center gap-10 pr-10"
                        aria-hidden="true"
                    >

                        <div class="flex shrink-0 items-center gap-3.5 rounded-xl px-3 py-2">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#E8F0FE] text-[#1D4ED8]">
                                <span class="material-symbols-outlined text-[22px]">account_balance</span>
                            </div>
                            <div>
                                <div class="text-[15px] font-bold leading-snug text-[#0F172A]">eCitizen Services</div>
                                <div class="text-[13.5px] text-slate-500">Guided portal assistance</div>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-3.5 rounded-xl px-3 py-2">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EFF6FF] text-[#2563EB]">
                                <span class="material-symbols-outlined text-[22px]">school</span>
                            </div>
                            <div>
                                <div class="text-[15px] font-bold leading-snug text-[#0F172A]">TSC Services</div>
                                <div class="text-[13.5px] text-slate-500">Teachers Service Commission support</div>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-3.5 rounded-xl px-3 py-2">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#FFF1E6] text-[#9A3412]">
                                <span class="material-symbols-outlined text-[22px]">print</span>
                            </div>
                            <div>
                                <div class="text-[15px] font-bold leading-snug text-[#0F172A]">Printing & Design</div>
                                <div class="text-[13.5px] text-slate-500">Printing, graphics & branding</div>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-3.5 rounded-xl px-3 py-2">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#FEF3C7] text-[#B45309]">
                                <span class="material-symbols-outlined text-[22px]">laptop_mac</span>
                            </div>
                            <div>
                                <div class="text-[15px] font-bold leading-snug text-[#0F172A]">Digital & Cyber</div>
                                <div class="text-[13.5px] text-slate-500">Computer and digital support</div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </section>

        {{-- =========================================================
             FIND A SERVICE / FEATURED SERVICES
        ========================================================== --}}

        <section
            id="featured-services"
            class="bg-[#F8FAFC] py-16 lg:py-20"
        >

            <div class="mx-auto max-w-7xl px-6 lg:px-12">

                {{-- SECTION INTRODUCTION --}}

                <div class="max-w-3xl">

                    <div class="inline-flex items-center rounded-full bg-[#DBEAFE] px-3.5 py-2 text-xs font-semibold tracking-wide text-[#1D4ED8]">

                        <span class="mr-2 h-2 w-2 rounded-full bg-[#F07828]"></span>

                        Find a Service

                    </div>

                    <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-[#0B1B36] sm:text-4xl">
                        What do you need help with?
                    </h2>

                    <p class="mt-3 text-[15px] leading-7 text-slate-600">
                        Choose a category, explore our available services and find the right solution for your needs.
                    </p>

                </div>

                {{-- CATEGORY FILTERS --}}

                <div
                    id="category-tabs"
                    class="mt-7 flex flex-wrap items-center gap-2.5"
                >

                    {{-- ALL SERVICES --}}

                    <button
                        type="button"
                        data-category="all"
                        aria-pressed="true"
                        class="cat-pill active inline-flex items-center gap-2 rounded-full border px-4 py-2.5 text-[13.5px] font-semibold"
                    >
                        <span class="material-symbols-outlined text-[17px]">apps</span>
                        All Services
                    </button>

                    {{-- ECITIZEN --}}

                    <button
                        type="button"
                        data-category="gov"
                        aria-pressed="false"
                        class="cat-pill inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2.5 text-[13.5px] font-medium text-slate-700 hover:border-slate-300 hover:bg-slate-50"
                    >
                        <span class="material-symbols-outlined text-[17px]">account_balance</span>
                        eCitizen
                    </button>

                    {{-- TSC ONLY --}}

                    <button
                        type="button"
                        data-category="edu"
                        aria-pressed="false"
                        class="cat-pill inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2.5 text-[13.5px] font-medium text-slate-700 hover:border-slate-300 hover:bg-slate-50"
                    >
                        <span class="material-symbols-outlined text-[17px]">school</span>
                        TSC Services
                    </button>

                    {{-- PRINTING AND DESIGN --}}

                    <button
                        type="button"
                        data-category="print"
                        aria-pressed="false"
                        class="cat-pill inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2.5 text-[13.5px] font-medium text-slate-700 hover:border-slate-300 hover:bg-slate-50"
                    >
                        <span class="material-symbols-outlined text-[17px]">print</span>
                        Printing &amp; Design
                    </button>

                    {{-- DIGITAL AND CYBER --}}

                    <button
                        type="button"
                        data-category="cyber"
                        aria-pressed="false"
                        class="cat-pill inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2.5 text-[13.5px] font-medium text-slate-700 hover:border-slate-300 hover:bg-slate-50"
                    >
                        <span class="material-symbols-outlined text-[17px]">laptop_mac</span>
                        Digital &amp; Cyber
                    </button>

                </div>

                {{-- CATEGORY SUMMARY --}}

                <p
                    id="category-summary"
                    class="mt-5 max-w-4xl text-sm leading-7 text-slate-600"
                    aria-live="polite"
                >
                    {{ $categorySummaries['all'] }}
                </p>

                {{-- SERVICE COUNT --}}

                <div class="mt-7 flex items-center justify-between">

                    <h3 class="text-sm font-bold uppercase tracking-wider text-[#102544]">
                        Our Services
                    </h3>

                    <span
                        id="service-count"
                        class="text-xs font-medium text-slate-500"
                    >
                        {{ $homepageServices->count() }}
                        {{ $homepageServices->count() === 1 ? 'service' : 'services' }}
                    </span>

                </div>

                {{-- DYNAMIC SERVICE CARDS --}}

                <div
                    id="service-cards"
                    class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3"
                >

                    @forelse($homepageServices as $service)

                        @php
                            $categoryKey = $service->homepage_category;
                            $cardStyle = $categoryColors[$categoryKey];

                            $imagePath = $service->image ?? $service->image_path ?? null;

                            $imageUrl = $imagePath
                                ? asset('storage/' . ltrim($imagePath, '/'))
                                : null;

                            $serviceUrl = $service->url ?? '#contact';

                            $servicePrice = $service->price ?? null;
                        @endphp

                        <article
                            class="service-card group overflow-hidden rounded-2xl border border-slate-200 bg-white"
                            data-category="{{ $categoryKey }}"
                        >

                            {{-- SERVICE IMAGE --}}

                            @if($imageUrl)

                                <div class="relative h-48 overflow-hidden bg-slate-100">

                                    <img
                                        src="{{ $imageUrl }}"
                                        alt="{{ $service->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    >

                                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>

                                </div>

                            @else

                                <div class="flex h-36 items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200">

                                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl {{ $cardStyle['bg'] }} {{ $cardStyle['text'] }}">
                                        <span class="material-symbols-outlined text-4xl">
                                            {{ $cardStyle['icon'] }}
                                        </span>
                                    </div>

                                </div>

                            @endif

                            <div class="p-5">

                                {{-- CATEGORY ICON AND LABEL --}}

                                <div class="mb-4 flex items-center justify-between">

                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $cardStyle['bg'] }} {{ $cardStyle['text'] }}">

                                        <span class="material-symbols-outlined text-xl">
                                            {{ $cardStyle['icon'] }}
                                        </span>

                                    </div>

                                    <span class="rounded-full bg-slate-100 px-3 py-1.5 text-[11px] font-semibold text-slate-600">
                                        {{ $cardStyle['label'] }}
                                    </span>

                                </div>

                                {{-- SERVICE NAME --}}

                                <h3 class="text-base font-bold leading-snug text-[#0F172A] transition group-hover:text-[#075985]">
                                    {{ $service->name }}
                                </h3>

                                {{-- SERVICE DESCRIPTION --}}

                                <p class="mt-2 min-h-[60px] text-[13.5px] leading-6 text-slate-500">
                                    {{ $service->short_description ?? $service->description ?? 'Professional services delivered with quality and reliability.' }}
                                </p>

                                {{-- SERVICE FOOTER --}}

                                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">

                                    {{-- PRICE --}}

                                    <div>

                                        @if($servicePrice !== null && $servicePrice !== '')
                                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                                Starting from
                                            </p>

                                            <p class="mt-1 text-base font-extrabold text-[#12805C]">
                                                KSh {{ number_format((float) $servicePrice, 2) }}
                                            </p>
                                        @else
                                            <p class="text-sm font-semibold text-slate-500">
                                                Contact for pricing
                                            </p>
                                        @endif

                                    </div>

                                    {{-- VIEW SERVICE --}}

                                    <a
                                        href="{{ $serviceUrl }}"
                                        class="inline-flex items-center gap-2 rounded-lg bg-[#102544] px-4 py-3 text-xs font-bold text-white transition hover:bg-[#075985]"
                                    >
                                        View Service

                                        <span class="material-symbols-outlined text-base">
                                            arrow_forward
                                        </span>
                                    </a>

                                </div>

                            </div>

                        </article>

                    @empty

                        <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">

                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                <span class="material-symbols-outlined text-4xl">
                                    featured_play_list
                                </span>
                            </div>

                            <h3 class="mt-5 text-xl font-bold text-[#102544]">
                                Services Coming Soon
                            </h3>

                            <p class="mx-auto mt-3 max-w-lg text-sm leading-7 text-slate-500">
                                We are preparing our service listings. Please check back soon or contact us for assistance.
                            </p>

                        </div>

                    @endforelse

                    {{-- NO MATCHING CATEGORY MESSAGE --}}

                    <div
                        id="no-category-services"
                        class="col-span-full hidden rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center"
                    >

                        <span class="material-symbols-outlined text-5xl text-slate-300">
                            search_off
                        </span>

                        <h3 class="mt-4 text-lg font-bold text-[#102544]">
                            No Services Found
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            There are currently no services in this category. Please explore our other service categories.
                        </p>

                    </div>

                </div>

                {{-- EXPLORE ALL SERVICES --}}

                <div class="mt-12 text-center">

                    <a
                        href="#contact"
                        class="inline-flex items-center gap-3 rounded-lg border-2 border-[#102544] px-7 py-3.5 text-sm font-bold text-[#102544] transition duration-300 hover:bg-[#102544] hover:text-white"
                    >
                        Explore All Services

                        <span class="material-symbols-outlined text-lg">
                            arrow_forward
                        </span>
                    </a>

                </div>

            </div>

        </section>

        {{-- OTHER HOMEPAGE SECTIONS CAN BE ADDED BELOW --}}

    </main>

    {{-- =========================================================
         CATEGORY FILTER JAVASCRIPT
    ========================================================== --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const categoryTabs = document.querySelectorAll('.cat-pill');

            const serviceCards = document.querySelectorAll('.service-card');

            const summaryElement = document.getElementById('category-summary');

            const serviceCount = document.getElementById('service-count');

            const emptyMessage = document.getElementById('no-category-services');

            const categoryData = {
                all: {
                    summary: 'Explore our available eCitizen, TSC, printing, design and digital support services.'
                },

                gov: {
                    summary: 'Get assistance with services available through the eCitizen platform.'
                },

                edu: {
                    summary: 'Get assistance with Teachers Service Commission (TSC) services and related online processes.'
                },

                print: {
                    summary: 'Explore our printing, graphic design, branding and document production services.'
                },

                cyber: {
                    summary: 'Get reliable computer, internet, document processing and digital support services.'
                }
            };

            function filterServices(category) {

                let visibleCount = 0;

                // UPDATE ACTIVE CATEGORY

                categoryTabs.forEach(function (button) {

                    const isActive = button.dataset.category === category;

                    button.classList.toggle('active', isActive);

                    button.setAttribute(
                        'aria-pressed',
                        isActive ? 'true' : 'false'
                    );

                });

                // UPDATE CATEGORY SUMMARY

                summaryElement.textContent =
                    categoryData[category]?.summary || categoryData.all.summary;

                // FILTER SERVICE CARDS

                serviceCards.forEach(function (card) {

                    const cardCategory = card.dataset.category;

                    const visible =
                        category === 'all' ||
                        cardCategory === category;

                    card.classList.toggle('hidden', !visible);

                    if (visible) {
                        visibleCount++;
                    }

                });

                // UPDATE SERVICE COUNT

                serviceCount.textContent =
                    visibleCount + (visibleCount === 1 ? ' service' : ' services');

                // SHOW EMPTY CATEGORY MESSAGE

                emptyMessage.classList.toggle('hidden', visibleCount > 0);

            }

            // CATEGORY BUTTON EVENTS

            categoryTabs.forEach(function (button) {

                button.addEventListener('click', function () {

                    filterServices(this.dataset.category);

                });

            });

            // INITIAL CATEGORY

            filterServices('all');

        });
    </script>

</body>
</html>
