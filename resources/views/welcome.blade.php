
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     @include('partials.favicon')

    <title>{{ $pageTitle }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/local-fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-icons.css') }}">

    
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

        
/* =========================================================
   HERO SLIDER
========================================================= */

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

/* =========================================================
   HERO HIGHLIGHT ANIMATION
========================================================= */

@keyframes heroTextReveal {
    0% {
        opacity: 0;
        transform: translateY(18px);
        filter: blur(5px);
    }

    100% {
        opacity: 1;
        transform: translateY(0);
        filter: blur(0);
    }
}

.hero-highlight {
    display: block;
    color: #FFB15C;
    animation: heroTextReveal 1s ease-out both;
}

/* =========================================================
   HERO BUTTONS — DESKTOP DEFAULT
========================================================= */

.hero-primary-button,
.hero-secondary-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.55rem;
    min-height: 48px;
    padding: 0.8rem 1.75rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 700;
    text-decoration: none;
    transition: background-color 0.3s ease,
                border-color 0.3s ease,
                color 0.3s ease,
                transform 0.3s ease,
                box-shadow 0.3s ease;
}

.hero-primary-button {
    background: #4169E1;
    border: 1px solid #4169E1;
    color: #FFFFFF;
    box-shadow: 0 5px 16px rgba(65, 105, 225, 0.25);
}

.hero-secondary-button {
    background: rgba(16, 37, 68, 0.25);
    border: 1px solid rgba(255, 255, 255, 0.8);
    color: #FFFFFF;
}

/* PRIMARY BUTTON HOVER */

.hero-primary-button:hover {
    background: #3156C5;
    border-color: #3156C5;
    color: #FFFFFF;
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(65, 105, 225, 0.3);
}
/* MOBILE HERO BUTTON SIZING */
@media (max-width: 639px) {
    .hero-button-mobile {
        min-height: 40px;
        padding: 0.6rem 1rem;
        gap: 0.4rem;
        font-size: 0.75rem;
    }

    .hero-button-mobile .material-symbols-outlined {
        font-size: 1rem;
    }
}
/* SECONDARY BUTTON HOVER */

.hero-secondary-button:hover {
    background: #CC5500;
    border-color: #CC5500;
    color: #FFFFFF;
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(204, 85, 0, 0.25);
}

/* =========================================================
   MOBILE HERO STYLES
========================================================= */

@media (max-width: 639px) {

    .hero-slide-image {
        object-position: center;
    }

    .hero-highlight {
        color: #FFB15C;
        font-size: 1.1rem;
        line-height: 1.4;
        letter-spacing: 0.025em;
    }

    .hero-primary-button,
    .hero-secondary-button {
        min-height: 42px;
        padding: 0.65rem 1.15rem;
        gap: 0.4rem;
        font-size: 0.8rem;
        font-weight: 700;
    }
    /* HERO DESCRIPTION */
.hero-description {
    word-spacing: 2px;
    line-height: 1.9;
}

@media (max-width: 639px) {
    .hero-description {
        max-width: 340px;
        font-size: 13px;
        line-height: 1.8;
        word-spacing: 2.5px;
    }
}
}

/* =========================================================
   ACCESSIBILITY
========================================================= */

@media (prefers-reduced-motion: reduce) {
    .hero-highlight {
        animation: none;
    }

    .hero-primary-button,
    .hero-secondary-button {
        transition: none;
    }
}


        /* SERVICE HIGHLIGHTS MARQUEE */

        @keyframes marquee-rtl {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }

        .marquee-viewport {
            overflow: hidden;
            mask-image: linear-gradient(to right, transparent 0%, #000 4%, #000 96%, transparent 100%);
            -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 4%, #000 96%, transparent 100%);
        }

        .marquee-track {
            display: flex;
            width: max-content;
            animation: marquee-rtl 35s linear infinite;
            will-change: transform;
        }

        .marquee-viewport:hover .marquee-track {
            animation-play-state: paused;
        }

        .marquee-item {
            transition: background-color 0.25s ease;
        }

        /* CATEGORY FILTERS */

       /* CATEGORY FILTERS */
/* CATEGORY FILTERS */
.cat-pill {
    background-color: #FFFFFF;
    color: #334155;
    border: 1px solid #E2E8F0;
    font-weight: 600;
    transition: all 0.25s ease;
}

/* Active button */
.cat-pill.active,
.cat-pill.active:hover {
    background-color: #4169E1 !important;
    color: #FFFFFF !important;
    border-color: #4169E1 !important;
    font-weight: 700;
}

/* Inactive button hover */
.cat-pill:not(.active):hover {
    background-color: transparent !important;
    color: #4169E1 !important;
    border-color: #4169E1 !important;
}
        /* SERVICE CARDS */

        .service-card {
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
            border: 1px solid #E2E8F0;
            border-radius: 1rem;
            background: #FFFFFF;
            color: inherit;
            text-decoration: none;
            animation: cardEnter 0.4s ease both;
            transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
        }

        .service-card.hidden {
            display: none !important;
        }

        .service-card:hover,
        .service-card:focus-visible {
            transform: translateY(-10px);
            border-color: #93C5FD;
            box-shadow: 0 22px 45px rgba(15, 23, 42, 0.14);
        }

        .service-card:focus-visible {
            outline: 3px solid #60A5FA;
            outline-offset: 4px;
        }

        .service-card .service-image {
            overflow: hidden;
        }

        .service-card .service-image img {
            transition: transform 0.55s ease;
        }

        .service-card:hover .service-image img,
        .service-card:focus-visible .service-image img {
            transform: scale(1.08);
        }

        .service-card .service-title {
            transition: color 0.3s ease;
        }

        .service-card:hover .service-title,
        .service-card:focus-visible .service-title {
            color: #075985;
        }

      .service-card .service-button {
    display: flex;
    width: 100%;
    min-height: 48px;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    border-radius: 9999px;
    background: #25D366;
    padding: 0.5rem 1rem;
    color: #FFFFFF;
    font-size: 0.75rem;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(37, 211, 102, 0.18);
    transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
}

.service-card .service-button:hover {
    background: #128C7E;
    color: #FFFFFF;
    transform: translateY(-2px);
    box-shadow: 0 7px 16px rgba(18, 140, 126, 0.22);
}

.service-card .service-button .material-symbols-outlined {
    transition: transform 0.3s ease;
}

.service-card .service-button:hover .material-symbols-outlined {
    transform: translateX(4px);
}

@keyframes cardEnter {
    from { opacity: 0; }
    to { opacity: 1; }
}

        /* SERVICE MODAL */

        #detailModal {
            animation: modalFadeIn 0.2s ease;
        }

        #modalContent {
            animation: modalSlideIn 0.25s ease;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(16px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .marquee-track {
                animation: none;
            }

            .service-card,
            .service-card .service-image img,
            .service-card .service-button,
            .service-card .service-button .material-symbols-outlined {
                animation: none;
                transition: none;
            }

            .service-card:hover,
            .service-card:focus-visible,
            .service-card:hover .service-image img,
            .service-card:focus-visible .service-image img {
                transform: none;
            }

            #detailModal,
            #modalContent {
                animation: none;
            }
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 antialiased">

    {{-- PUBLIC HEADER --}}
    @include('partials.public-header')

    {{-- HOMEPAGE DATA --}}
    @php

        /*
        |--------------------------------------------------------------------------
        | HOMEPAGE SLIDES
        |--------------------------------------------------------------------------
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
        | DATABASE SERVICE RECORDS
        |--------------------------------------------------------------------------
        */

        $homepageServices = collect($homepageServices ?? []);

        /*
        |--------------------------------------------------------------------------
        | CATEGORY STYLES
        |--------------------------------------------------------------------------
        */

        $categoryColors = [
    'gov' => [
        'bg' => 'bg-[#E0F2FE]',
        'text' => 'text-[#0284C7]',
        'icon' => 'account_balance',
        'label' => 'eCitizen',
    ],

    'government' => [
        'bg' => 'bg-[#E0F2FE]',
        'text' => 'text-[#0284C7]',
        'icon' => 'account_balance',
        'label' => 'Government',
    ],

    'education' => [
        'bg' => 'bg-[#E0F2FE]',
        'text' => 'text-[#0284C7]',
        'icon' => 'school',
        'label' => 'Education',
    ],

    'tsc' => [
        'bg' => 'bg-[#E0F2FE]',
        'text' => 'text-[#0284C7]',
        'icon' => 'workspace_premium',
        'label' => 'TSC Services',
    ],

    'print' => [
        'bg' => 'bg-[#E0F2FE]',
        'text' => 'text-[#0284C7]',
        'icon' => 'print',
        'label' => 'Printing & Design',
    ],
];
 /*
        |--------------------------------------------------------------------------
        | CATEGORY SUMMARIES
        |--------------------------------------------------------------------------
        */

        $categorySummaries = [
            'all' => 'Explore our eCitizen, Government, Education, TSC, printing and design services.',
            'gov' => 'Get assistance with services available through the eCitizen platform.',
            'government' => 'Explore government-related services and get professional assistance with your applications and online processes.',
            'education' => 'Explore education services, applications and professional assistance with education-related processes.',
            'tsc' => 'Get assistance with Teachers Service Commission services and related online processes.',
            'print' => 'Explore our printing, graphic design, branding and document production services.',
        ];

    @endphp

    <main>

        {{-- =====================================================
             HERO SLIDER
        ====================================================== --}}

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
           class="relative isolate h-[400px] w-full overflow-hidden bg-[#102544] sm:h-[460px] lg:h-[520px]"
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
<div class="relative z-10 mx-auto flex h-full w-full max-w-7xl items-center px-6 py-16 lg:px-20 xl:px-24">

    {{-- DATABASE-DRIVEN SLIDES --}}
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

            {{-- MAIN TITLE --}}
            <h2 class="max-w-[600px] text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                <span x-text="slide.title"></span>

                {{-- HIGHLIGHTED TITLE --}}
                <span
                    x-show="slide.highlighted"
                    class="hero-highlight mt-2 block text-base leading-relaxed tracking-wide sm:text-2xl lg:text-[2rem] sm:tracking-widest"
                    x-text="slide.highlighted"
                ></span>
            </h2>

            {{-- DESCRIPTION --}}
            <p
                x-show="slide.description"
                class="hero-description mt-5 w-full max-w-[450px] text-sm leading-7 text-white/75"
                :class="{
                    'mr-auto': slide.alignment === 'left',
                    'mx-auto': slide.alignment === 'center',
                    'ml-auto': slide.alignment === 'right'
                }"
                x-text="slide.description"
            ></p>

            {{-- BUTTONS --}}
            <div
                class="mt-8 flex flex-wrap gap-4"
                :class="{
                    'justify-start': slide.alignment === 'left',
                    'justify-center': slide.alignment === 'center',
                    'justify-end': slide.alignment === 'right'
                }"
            >

                <a
                    x-show="slide.primary_text && slide.primary_link"
                    :href="slide.primary_link"
                   class="hero-primary-button hero-button-mobile"
                >
                    <span x-text="slide.primary_text"></span>
                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </a>

                <a
                    x-show="slide.secondary_text && slide.secondary_link"
                    :href="slide.secondary_link"
                    class="hero-secondary-button hero-button-mobile"
                >
                    <span x-text="slide.secondary_text"></span>
                </a>

            </div>

        </div>
    </template>

    {{-- EMPTY SLIDER STATE --}}
    <div
        x-show="slides.length === 0"
        class="w-full max-w-3xl text-left"
    >
        <p class="text-sm text-white/75">
            No homepage slides are currently available.
        </p>
    </div>

</div>

            
{{-- SLIDER INDICATORS --}}
<div
    x-show="slides.length > 1"
    class="absolute bottom-5 left-0 right-0 z-20 sm:bottom-8"
>
    <div class="mx-auto flex w-full items-center justify-center px-4">

        <div class="flex items-center justify-center gap-2.5">

            <template x-for="(slide, index) in slides" :key="'indicator-' + index">
                <button
                    type="button"
                    @click="goTo(index)"
                    :aria-label="`Go to slide ${index + 1}`"
                    :aria-current="active === index ? 'true' : 'false'"
                    class="h-2 rounded-full transition-all duration-300 ease-in-out focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#102544]"
                    :class="active === index
                        ? 'w-8 bg-[#FFB15C]'
                        : 'w-2 bg-white/60 hover:bg-white'"
                ></button>
            </template>

        </div>

    </div>
</div>


        </section>

        
        
        {{-- =====================================================
             ANIMATED SERVICE HIGHLIGHTS
        ====================================================== --}}

        <section
            aria-label="Our featured service areas"
           class="w-full border-b border-slate-200/80 bg-[#E1ECF7] py-3 sm:py-5"
        >
            <div class="marquee-viewport mx-auto max-w-7xl">
                <div class="marquee-track">

                    {{-- FIRST SET OF SERVICE HIGHLIGHTS --}}
                    <div class="flex shrink-0 items-center gap-5 pr-5 sm:gap-10 sm:pr-10">
                        @foreach($serviceHighlights as $highlight)
                            <a
                                href="#featured-services"
                                class="marquee-item flex shrink-0 items-center gap-2.5 rounded-xl px-2 py-1.5 hover:bg-slate-50 sm:gap-3.5 sm:px-3 sm:py-2"
                            >
                                {{-- Category icon --}}
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $highlight['bg'] }} {{ $highlight['color'] }}">
                                    <span class="material-symbols-outlined text-[22px]">
                                        {{ $highlight['icon'] }}
                                    </span>
                                </div>

                                {{-- Vertical divider --}}
                                <div class="mx-1 h-10 w-[2px] shrink-0 rounded-full bg-[#94A3B8]"></div>

                                {{-- Category title and description --}}
                                <div>
                                    <div class="text-[15px] font-bold leading-snug text-[#0F172A]">
                                        {{ $highlight['title'] }}
                                    </div>

                                    <div class="text-[13.5px] leading-snug text-slate-500">
                                        {{ $highlight['description'] }}
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    {{-- DUPLICATED SET FOR CONTINUOUS ANIMATION --}}
                    <div class="flex shrink-0 items-center gap-10 pr-10" aria-hidden="true">
                        @foreach($serviceHighlights as $highlight)
                            <div class="flex shrink-0 items-center gap-3.5 rounded-xl px-3 py-2">

                                {{-- Category icon --}}
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $highlight['bg'] }} {{ $highlight['color'] }}">
                                    <span class="material-symbols-outlined text-[22px]">
                                        {{ $highlight['icon'] }}
                                    </span>
                                </div>

                                {{-- Vertical divider --}}
                                <div class="h-10 w-px shrink-0 bg-slate-200"></div>

                                {{-- Category title and description --}}
                                <div>
                                    <div class="text-[15px] font-bold leading-snug text-[#0F172A]">
                                        {{ $highlight['title'] }}
                                    </div>

                                    <div class="text-[13.5px] leading-snug text-slate-500">
                                        {{ $highlight['description'] }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </section>


        {{-- =====================================================
             FIND A SERVICE / FEATURED SERVICES
        ====================================================== --}}

      <section id="featured-services" class="bg-[#E1ECF7] pt-7 pb-12 sm:pt-8 sm:pb-16 lg:pt-10 lg:pb-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-12">

                <div class="max-w-3xl">
                    <div class="inline-flex items-center rounded-full bg-[#DBEAFE] px-3.5 py-2 text-xs font-semibold tracking-wide text-[#1D4ED8]">
                        <span class="mr-2 h-2 w-2 rounded-full bg-[#F07828]"></span>
                        {{ $findServiceContent['label'] }}
                    </div>

                    <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-[#0B1B36] sm:text-4xl">
                        {{ $findServiceContent['heading'] }}
                    </h2>

                    <p class="mt-3 text-[15px] leading-7 text-slate-600">
                        {{ $findServiceContent['description'] }}
                    </p>
                </div>

                {{-- CATEGORY FILTERS --}}
                <div
    id="category-tabs"
    class="mt-5 flex items-center gap-2 overflow-x-auto whitespace-nowrap pb-2 sm:mt-7 sm:flex-wrap sm:overflow-visible sm:pb-0"
    style="scrollbar-width: none;"
>
                    <button type="button" data-category="all" aria-pressed="true" class="cat-pill active inline-flex shrink-0 items-center gap-2 rounded-full border px-3.5 py-2 text-xs font-semibold sm:px-4 sm:py-2.5 sm:text-[13.5px]">
                        <span class="material-symbols-outlined text-[17px]">apps</span>
                        All Services
                    </button> 

                    <button type="button" data-category="gov" aria-pressed="false" class="cat-pill inline-flex shrink-0 items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 hover:border-slate-300 hover:bg-slate-50 sm:px-4 sm:py-2.5 sm:text-[13.5px]">
                        <span class="material-symbols-outlined text-[17px]">how_to_reg</span>
                        eCitizen
                    </button>

                    <button type="button" data-category="government" aria-pressed="false" class="cat-pill inline-flex shrink-0 items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 hover:border-slate-300 hover:bg-slate-50 sm:px-4 sm:py-2.5 sm:text-[13.5px]">
                        <span class="material-symbols-outlined text-[17px]">account_balance</span>
                        Government
                    </button>

                    <button type="button" data-category="education" aria-pressed="false" class="cat-pill inline-flex shrink-0 items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 hover:border-slate-300 hover:bg-slate-50 sm:px-4 sm:py-2.5 sm:text-[13.5px]">
                        <span class="material-symbols-outlined text-[17px]">school</span>
                        Education
                    </button>

                    <button type="button" data-category="tsc" aria-pressed="false" class="cat-pill inline-flex shrink-0 items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 hover:border-slate-300 hover:bg-slate-50 sm:px-4 sm:py-2.5 sm:text-[13.5px]">
                        <span class="material-symbols-outlined text-[17px]">workspace_premium</span>
                        TSC Services
                    </button>

                    <button type="button" data-category="print" aria-pressed="false" class="cat-pill inline-flex shrink-0 items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 hover:border-slate-300 hover:bg-slate-50 sm:px-4 sm:py-2.5 sm:text-[13.5px]">
                        <span class="material-symbols-outlined text-[17px]">print</span>
                        Printing &amp; Design
                    </button>
                </div>

                {{-- CATEGORY SUMMARY --}}
                <p id="category-summary" class="mt-3 max-w-4xl text-[13px] leading-6 text-slate-600 sm:mt-5 sm:text-sm sm:leading-7" aria-live="polite">
                    {{ $categorySummaries['all'] }}
                </p>

                {{-- SERVICE COUNT --}}
                <div class="mt-7 flex items-center justify-between">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#102544] sm:text-sm">
                        Our Services
                    </h3>

                    <span id="service-count" class="text-[11px] font-medium text-slate-500 sm:text-xs" aria-live="polite">
                        Showing 0 services
                    </span>
                </div>

                {{-- DATABASE-DRIVEN SERVICE CARDS --}}
                <div id="service-cards" class="mt-4 grid grid-cols-1 gap-4 sm:mt-5 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">

                    @forelse($homepageServices as $service)

                        @php
                            $categoryKey = $service->homepage_category ?? '';

                            $cardStyle = $categoryColors[$categoryKey] ?? [
                                'bg' => 'bg-slate-100',
                                'text' => 'text-slate-600',
                                'icon' => 'miscellaneous_services',
                                'label' => 'Service',
                            ];

                            $imagePath = $service->image ?? $service->image_path ?? null;

                            $imageUrl = null;

                            if ($imagePath) {
                                $imageUrl = \Illuminate\Support\Str::startsWith(
                                    $imagePath,
                                    ['http://', 'https://']
                                )
                                    ? $imagePath
                                    : asset('storage/' . ltrim($imagePath, '/'));
                            }

                            $serviceUrl = $service->url ?? '#contact';

                            $servicePrice = $service->price ?? null;

                            $serviceDescription = $service->short_description
                                ?? $service->description
                                ?? 'Professional services delivered with quality and reliability.';
                        @endphp

               <div
    class="service-card group"
    data-category="{{ $categoryKey }}"
>
                            {{-- SERVICE IMAGE --}}
                            @if($imageUrl)
                                <div class="service-image relative h-64 bg-slate-100">
                                    <img
                                        src="{{ $imageUrl }}"
                                        alt="{{ $service->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover"
                                    >

                                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                                </div>
                            @else
                                <div class="service-image flex h-64 items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200">
                                    <div class="flex h-20 w-20 items-center justify-center rounded-2xl {{ $cardStyle['bg'] }} {{ $cardStyle['text'] }}">
                                        <span class="material-symbols-outlined text-5xl">
                                            {{ $cardStyle['icon'] }}
                                        </span>
                                    </div>
                                </div>
                            @endif

                            {{-- SERVICE INFORMATION --}}
                            <div class="flex flex-1 flex-col p-4 sm:p-5">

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

                                <h3 class="service-title text-[15px] font-bold leading-snug text-[#0F172A] sm:text-base">
                                    {{ $service->name }}
                                </h3>

                              <p class="mt-2 text-[13px] leading-6 text-slate-500 sm:text-[13.5px]">
                                    {{ $serviceDescription }}
                                </p>

                                <div class="pt-3">
                                    <div class="mb-4 border-t border-slate-100 pt-4">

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

                                    
<a
    href="https://api.whatsapp.com/send/?phone=254723331256&text=Hello+Skillful+Computers%2C+I+would+like+to+send+a+scheme+of+work+for+printing.&type=phone_number&app_absent=0"
    target="_blank"
    rel="noopener noreferrer"
    class="service-button"
    aria-label="Get WhatsApp help for {{ $service->name }}"
>
    <span>Get WhatsApp Help</span>
    <span class="material-symbols-outlined text-base">arrow_forward</span>
</a>

                                  </div>
                            </div>
                        </div>

                    @empty

                        <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                <span class="material-symbols-outlined text-4xl">featured_play_list</span>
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
                    <div id="no-category-services" class="col-span-full hidden rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                        <span class="material-symbols-outlined text-5xl text-slate-300">search_off</span>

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
    <button
        type="button"
        id="explore-services-btn"
        class="inline-flex items-center justify-center gap-2 rounded-md border border-[#4169E1] bg-transparent px-6 py-3 text-sm font-semibold text-[#4169E1] transition-all duration-300 hover:bg-[#4169E1] hover:text-white hover:border-[#4169E1] focus:outline-none focus:ring-2 focus:ring-[#4169E1] focus:ring-offset-2"
    >
        <span class="explore-button-text">Explore All Services</span>
        <span class="material-symbols-outlined text-lg">arrow_forward</span>
    </button>
</div>

            </div>
        </section>

        {{-- =====================================================
             ADMIN-MANAGED FEATURED SERVICE CATEGORIES
        ====================================================== --}}

        <section id="curated-service-categories" class="bg-[#E1ECF7] pt-7 pb-12 sm:pt-8 sm:pb-16 lg:pt-10 lg:pb-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-12">

                <div class="w-full max-w-3xl ml-0 text-left">
                    <div class="inline-flex items-center rounded-full bg-[#DBEAFE] px-4 py-2 text-xs font-semibold tracking-wide text-[#1D4ED8]">
                        <span class="mr-2 h-2 w-2 rounded-full bg-[#F07828]"></span>
                        {{ $featuredCategoriesContent['label'] }}
                    </div>

                    <h2 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-[#0B1B36] sm:text-4xl">
                        {{ $featuredCategoriesContent['heading'] }}
                    </h2>

                    <p class="mt-4 text-[15px] leading-8 text-slate-600">
                        {{ $featuredCategoriesContent['description'] }}
                    </p>
                </div>

                {{-- ADMIN-MANAGED CATEGORY CARDS --}}
                <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

                    @forelse($homepageServiceCategories ?? collect() as $category)

                        @php
                            $categoryStyles = [
                                [
                                    'icon' => 'account_balance',
                                    'bg' => 'bg-[#E8F0FE]',
                                    'text' => 'text-[#1D4ED8]',
                                    'border' => 'border-t-[#2563EB]',
                                ],
                                [
                                    'icon' => 'school',
                                    'bg' => 'bg-[#F0FDF4]',
                                    'text' => 'text-[#15803D]',
                                    'border' => 'border-t-[#16A34A]',
                                ],
                                [
                                    'icon' => 'workspace_premium',
                                    'bg' => 'bg-[#EFF6FF]',
                                    'text' => 'text-[#2563EB]',
                                    'border' => 'border-t-[#0EA5E9]',
                                ],
                                [
                                    'icon' => 'apps',
                                    'bg' => 'bg-[#FFF7ED]',
                                    'text' => 'text-[#C2410C]',
                                    'border' => 'border-t-[#F07828]',
                                ],
                            ];

                            $style = $categoryStyles[$loop->index % count($categoryStyles)];
                        @endphp

                        <article class="flex h-full flex-col rounded-2xl border border-t-4 border-slate-200 {{ $style['border'] }} bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $style['bg'] }} {{ $style['text'] }}">
                                    <span class="material-symbols-outlined text-2xl">{{ $style['icon'] }}</span>
                                </div>

                                <h3 class="text-lg font-extrabold leading-snug text-[#102544]">
                                    {{ $category->title }}
                                </h3>
                            </div>

                            @if($category->description)
                                <p class="mt-3 text-sm leading-7 text-slate-500">
                                    {{ $category->description }}
                                </p>
                            @endif

                            <div class="mt-auto flex flex-col divide-y divide-[#BFC7D2] border-t border-[#BFC7D2] pt-3">

                                @forelse($category->services as $service)

                                    @php
                                        $curatedImagePath = $service->image
                                            ?? $service->image_path
                                            ?? null;

                                        $curatedImageUrl = null;

                                        if ($curatedImagePath) {
                                            $curatedImageUrl = \Illuminate\Support\Str::startsWith(
                                                $curatedImagePath,
                                                ['http://', 'https://']
                                            )
                                                ? $curatedImagePath
                                                : asset('storage/' . ltrim($curatedImagePath, '/'));
                                        }

                                        $curatedDescription = $service->short_description
                                            ?? $service->description
                                            ?? 'Contact Skillful Computers for more information and assistance with this service.';

                                        $curatedPrice = $service->price ?? null;
                                    @endphp

                                    <a
                                        href="#"
                                        data-service-modal
                                        data-service-name="{{ $service->name }}"
                                        data-service-category="{{ $category->title }}"
                                        data-service-description="{{ $curatedDescription }}"
                                        data-service-price="{{ $curatedPrice !== null && $curatedPrice !== '' ? 'KSh ' . number_format((float) $curatedPrice, 2) : '' }}"
                                        data-service-image="{{ $curatedImageUrl ?? '' }}"
                                        data-service-url="{{ $service->url ?? '#contact' }}"
                                        class="group flex items-start gap-2 border-b border-slate-100 py-1 text-sm font-semibold text-slate-700 transition hover:text-[#075985] last:border-b-0"
                                    >
                                        <span class="material-symbols-outlined mt-0.5 text-base text-[#F07828]">arrow_right</span>
                                        <span class="leading-6">{{ $service->name }}</span>
                                    </a>

                                @empty
                                    <p class="py-3 text-sm leading-6 text-slate-400">
                                        Services will be listed here soon.
                                    </p>
                                @endforelse

                            </div>
                        </article>

                    @empty

                        <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-14 text-center">
                            <span class="material-symbols-outlined text-5xl text-slate-300">featured_play_list</span>

                            <h3 class="mt-4 text-xl font-bold text-[#102544]">
                                Services Coming Soon
                            </h3>

                            <p class="mx-auto mt-3 max-w-lg text-sm leading-7 text-slate-500">
                                We are preparing our featured service categories. Please check back soon.
                            </p>
                        </div>

                    @endforelse

                </div>
            </div>
        </section>
      


{{-- =====================================================
     FEATURED PRODUCTS
====================================================== --}}

<section id="products" class="bg-[#E1ECF7] px-4 pt-7 pb-12 sm:px-6 sm:pt-8 sm:pb-16 lg:px-12">
    <div class="mx-auto max-w-7xl">

        {{-- SECTION HEADING --}}
        <div class="mb-6 text-left sm:mb-10">
            <span class="mb-2 inline-block text-[11px] font-bold uppercase tracking-wider text-[#4169E1] sm:mb-3 sm:text-sm">
                Shop with Skillful Computers
            </span>

            <h2 class="text-2xl font-bold leading-tight text-slate-900 sm:text-3xl md:text-4xl">
                Featured Products
            </h2>

            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">
                Explore our selection of quality technology products
                available at Skillful Computers.
            </p>
        </div>

        {{-- PRODUCT GRID --}}
        <div class="grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4 lg:gap-6">
            @forelse($products as $product)

                {{-- PRODUCT CARD --}}
                <div class="group flex flex-col rounded-2xl border border-[#D1DCEB] bg-[#F7FAFF] p-5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-[#4169E1]/50 hover:shadow-md">

                    {{-- PRODUCT NAME --}}
                    <h3 class="mb-4 min-h-[48px] text-base font-bold leading-6 text-[#102544] transition-colors duration-200 group-hover:text-[#4169E1]">
                        {{ $product->name }}
                    </h3>

                    {{-- PRODUCT PRICE --}}
                    <p class="mb-5 text-xl font-extrabold tracking-tight text-[#4169E1]">
                       KSh {{ number_format($product->price, 0) }}
                    </p>

                    {{-- BUY NOW BUTTON --}}
                    <button
                        type="button"
                        onclick="openProductCheckout(
                            {{ $product->id }},
                            @js($product->name),
                            @js($product->category?->name),
                            @js(number_format($product->price, 2))
                        )"
                        class="mt-auto inline-flex min-h-10 w-full items-center justify-center rounded-full bg-[#CC5500] px-4 py-2 font-label text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#A94400]"
                    >
                        Buy Now
                    </button>

                </div>

            @empty

                {{-- EMPTY STATE --}}
                <div class="col-span-full rounded-xl border border-dashed border-slate-300 bg-[#F7FAFF] py-12 text-center">
                    <p class="font-semibold text-slate-700">
                        No products are currently available.
                    </p>

                    <p class="mt-2 text-sm text-slate-500">
                        Please check back soon.
                    </p>
                </div>

            @endforelse

        </div>

    </div>
</section>



{{-- =====================================================
     PRODUCT CHECKOUT POPUP
====================================================== --}}

<div
    id="product-checkout-modal"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/65 px-3 py-3 backdrop-blur-sm sm:px-5 sm:py-6"
    aria-hidden="true"
>
    <div
        class="relative max-h-[94dvh] w-full max-w-xl overflow-y-auto rounded-2xl border border-white/60 bg-white p-5 shadow-2xl sm:rounded-3xl sm:p-8"
        role="dialog"
        aria-modal="true"
        aria-labelledby="checkout-heading"
    >

        {{-- CLOSE BUTTON --}}
        <button
            type="button"
            onclick="closeProductCheckout()"
            class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200 hover:text-[#102544] sm:right-6 sm:top-6"
            aria-label="Close checkout"
        >
            <span class="material-symbols-outlined text-xl">close</span>
        </button>

        {{-- POPUP HEADING --}}
        <div class="mb-6 pr-10 sm:mb-7">

            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.15em] text-[#4169E1]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#4169E1]"></span>
                Skillful Computers
            </span>

            <h2
                id="checkout-heading"
                class="mt-2 text-2xl font-extrabold tracking-tight text-[#102544] sm:text-3xl"
            >
                Complete Your Order
            </h2>

            <p class="mt-2 text-[13px] leading-6 text-slate-500 sm:text-sm">
                Enter your contact details below to proceed with your order.
            </p>

        </div>

        {{-- SELECTED PRODUCT --}}
        <div class="mb-6 rounded-2xl border border-[#D1DCEB] bg-[#F0F5FC] p-4 sm:p-5">

            <div class="flex items-center justify-between gap-3">

                <p class="text-[10px] font-bold uppercase tracking-wider text-[#4169E1] sm:text-xs">
                    Your Selection
                </p>

                <span class="material-symbols-outlined text-xl text-[#4169E1]">
                    shopping_bag
                </span>

            </div>

            <h3
                id="checkout-product-name"
                class="mt-3 break-words text-base font-bold leading-snug text-[#102544] sm:text-lg"
            >
                Product name
            </h3>

            <p class="mt-1.5 text-xs text-slate-500 sm:text-sm">
                Category:
                <span
                    id="checkout-product-category"
                    class="font-semibold text-slate-700"
                >
                    Product category
                </span>
            </p>

            <div class="mt-4 flex items-center justify-between gap-3 border-t border-[#D1DCEB] pt-3">

                <span class="text-xs font-semibold text-slate-500">
                    Product Price
                </span>

                <p class="text-lg font-extrabold tracking-tight text-[#102544] sm:text-xl">
                    KSh <span id="checkout-product-price">0</span>
                </p>

            </div>

        </div>

        {{-- CHECKOUT FORM --}}
        <form
            id="product-checkout-form"
            action="{{ route('online-inquiries.store') }}"
            method="POST"
            class="flex flex-col gap-4"
        >
            @csrf

            {{-- PRODUCT ID --}}
            <input
                type="hidden"
                name="product_id"
                id="checkout-product-id"
            >

            {{-- CATEGORY --}}
            <input
                type="hidden"
                name="category"
                id="checkout-category-input"
            >

            {{-- PRODUCT NAME --}}
            <input
                type="hidden"
                name="item_service"
                id="checkout-product-input"
            >

            {{-- CUSTOMER DETAILS HEADING --}}
            <div class="mb-1">
                <h3 class="text-sm font-bold text-[#102544] sm:text-base">
                    Your Contact Information
                </h3>
                <p class="mt-1 text-xs text-slate-500">
                    Fields marked with <span class="text-red-500">*</span> are required.
                </p>
            </div>

            {{-- CUSTOMER NAME --}}
            <div>
                <label
                    for="checkout-full-name"
                    class="mb-2 block text-xs font-semibold text-slate-700 sm:text-sm"
                >
                    Full Name <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="checkout-full-name"
                    name="full_name"
                    required
                    minlength="4"
                    maxlength="255"
                    autocomplete="name"
                    placeholder="Enter your full name"
                    class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-[#102544] outline-none transition placeholder:text-slate-400 focus:border-[#4169E1] focus:bg-white focus:ring-4 focus:ring-[#4169E1]/10"
                >
            </div>

            {{-- PHONE NUMBER --}}
            <div>
                <label
                    for="checkout-phone"
                    class="mb-2 block text-xs font-semibold text-slate-700 sm:text-sm"
                >
                    Phone Number <span class="text-red-500">*</span>
                </label>

                <input
                    type="tel"
                    id="checkout-phone"
                    name="phone_number"
                    required
                    pattern="(07|01)[0-9]{8}"
                    minlength="10"
                    maxlength="10"
                    autocomplete="tel"
                    placeholder="07XXXXXXXX"
                    class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-[#102544] outline-none transition placeholder:text-slate-400 focus:border-[#4169E1] focus:bg-white focus:ring-4 focus:ring-[#4169E1]/10"
                >
            </div>

            {{-- QUANTITY --}}
            <div class="sm:max-w-[180px]">
                <label
                    for="checkout-quantity"
                    class="mb-2 block text-xs font-semibold text-slate-700 sm:text-sm"
                >
                    Quantity <span class="text-red-500">*</span>
                </label>

                <input
                    type="number"
                    id="checkout-quantity"
                    name="quantity"
                    value="1"
                    min="1"
                    required
                    class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-[#102544] outline-none transition focus:border-[#4169E1] focus:bg-white focus:ring-4 focus:ring-[#4169E1]/10"
                >
            </div>

            {{-- OPTIONAL ORDER DETAILS --}}
            <div>
                <label
                    for="checkout-order-details"
                    class="mb-2 block text-xs font-semibold text-slate-700 sm:text-sm"
                >
                    Additional Details
                    <span class="font-normal text-slate-400">(Optional)</span>
                </label>

                <textarea
                    id="checkout-order-details"
                    name="order_details"
                    rows="3"
                    maxlength="1000"
                    placeholder="Any additional information about your order?"
                    class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-[#102544] outline-none transition placeholder:text-slate-400 focus:border-[#4169E1] focus:bg-white focus:ring-4 focus:ring-[#4169E1]/10"
                ></textarea>
            </div>

            {{-- SUBMIT BUTTON --}}
            <button
                type="submit"
                class="mt-2 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-[#CC5500] px-6 py-3 text-sm font-bold text-white shadow-md shadow-[#CC5500]/15 transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#A94400] hover:shadow-lg focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#CC5500]/20"
            >
                Submit Order

                <span class="material-symbols-outlined text-lg">
                    arrow_forward
                </span>
            </button>

            {{-- CONFIRMATION MESSAGE --}}
            <p class="flex items-center justify-center gap-1.5 text-center text-[11px] leading-5 text-slate-500 sm:text-xs">
                <span class="material-symbols-outlined text-base text-emerald-600">
                    verified_user
                </span>
                Our team will contact you to confirm your order.
            </p>

        </form>

    </div>
</div>


{{-- =====================================================
     DOCUMENT CENTRE
====================================================== --}}

<section
    id="contact"
    class="bg-[#E1ECF7] px-4 pt-7 pb-8 sm:px-6 sm:pt-10 sm:pb-8 lg:px-12 lg:pt-14 lg:pb-10"
>
    <div class="mx-auto max-w-7xl">

       {{-- SECTION HEADER --}}
<div class="mb-5 max-w-2xl text-left sm:mb-6">

    <span class="inline-flex items-center rounded-full bg-[#4169E1]/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#4169E1] sm:text-xs">
        {{ $documentCentreContent['badge'] }}
    </span>

    <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-[#102544] sm:mt-3 sm:text-3xl">
        {{ $documentCentreContent['heading'] }}
    </h2>

    <p class="mt-2 text-[13px] leading-6 text-slate-600 sm:mt-3 sm:text-sm sm:leading-7">
        {{ $documentCentreContent['description'] }}
    </p>

</div>

        {{-- DOCUMENT CARDS --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">

            @forelse($documents as $document)

                <article class="group flex h-full flex-col justify-between gap-4 rounded-xl border border-[#BFC7D2] bg-[#F7FAFF] p-6 transition-transform duration-150 hover:-translate-y-1 hover:border-[#4169E1]">

                    {{-- DOCUMENT ICON --}}
                    <div class="flex items-start justify-end">

                        @if($document->source_name)
                            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wide text-emerald-700 ring-1 ring-emerald-100">
                                {{ \Illuminate\Support\Str::of($document->source_name)->replace('TSC', '')->trim() }}
                            </span>
                        @endif

                    </div>

                    {{-- DOCUMENT DETAILS --}}
                    <div class="mt-3 flex-1">

                        @if($document->category)
                            <p class="text-xs font-bold uppercase tracking-wider text-[#4169E1]">
                                {{ $document->category }}
                            </p>
                        @endif

                        <h3 class="mt-2 text-xl font-bold leading-snug text-[#102544]">
                            {{ $document->title }}
                        </h3>

                        <p class="mt-3 text-sm leading-7 text-slate-600">
                            {{ $document->description }}
                        </p>

                    </div>

                    {{-- ACTION BUTTONS --}}
                    <div class="mt-6 grid grid-cols-2 gap-2 border-t border-[#BFC7D2] pt-4">

                        <a
                            href="{{ $document->source_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-10 items-center justify-center rounded-full bg-[#4169E1] px-4 py-2 font-label text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#3154BD]"
                        >
                            <span style="color: #FFFFFF !important;">
                                {{ $document->view_button_label }}
                            </span>
                        </a>

                        <a
                            href="#order"
"
                            class="inline-flex min-h-10 items-center justify-center rounded-full border border-[#BFC7D2] bg-[#4169E1]/10 px-4 py-2 font-label text-xs font-semibold text-[#4169E1] transition-colors duration-150 hover:bg-[#4169E1]/20"
                        >
                            {{ $document->print_button_label }}
                        </a>

                    </div>

                </article>

            @empty

                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">

                    <span class="material-symbols-outlined text-5xl text-slate-300">
                        folder_open
                    </span>

                    <h3 class="mt-4 text-lg font-bold text-[#102544]">
                        Documents Coming Soon
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        We are preparing useful official forms and resources.
                        Please check back soon.
                    </p>

                </div>

            @endforelse

        </div>

    </div>
</section>


        {{-- =====================================================
             BASIC COMPUTER TRAINING
        ====================================================== --}}

      
{{-- =====================================================
     BASIC COMPUTER TRAINING
====================================================== --}}

<section
    id="basic-computer-training"
    aria-label="Basic Computer Training"
    class="relative w-full overflow-hidden border-y border-[#FDE8B8] bg-gradient-to-br from-[#FFF7E6] via-white to-[#FDE8B8] px-6 pt-6 pb-12 sm:pt-8 sm:pb-14 lg:px-12 lg:pt-10 lg:pb-16"via-[#FFFBF5] to-white px-6 pt-6 pb-12 sm:pt-8 sm:pb-14 lg:px-12 lg:pt-10 lg:pb-16"
>
    {{-- Subtle warm ambient accent --}}
    <div
        aria-hidden="true"
        class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-[radial-gradient(circle,rgba(249,115,22,0.10)_0%,rgba(249,115,22,0)_70%)]"
    ></div>

    <div class="relative mx-auto grid max-w-7xl grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-12">

        {{-- LEFT CONTENT --}}
        <div class="flex flex-col gap-5 lg:col-span-7">

            {{-- Section label --}}
            <div class="flex items-center gap-2.5">
                <span class="h-2 w-2 rounded-full bg-[#EA580C]" aria-hidden="true"></span>

                <span class="text-xs font-extrabold uppercase tracking-[0.14em] text-[#EA580C]">
                    {{ $basicTrainingContent['label'] }}
                </span>
            </div>

            {{-- Heading and description --}}
            <div class="flex flex-col gap-3">

                <h2 class="text-3xl font-extrabold leading-tight tracking-tight text-[#0F223D] sm:text-4xl">
                    {{ $basicTrainingContent['heading'] }}
                </h2>

                <p class="max-w-[54ch] text-base leading-relaxed text-slate-600">
                    {{ $basicTrainingContent['description'] }}
                </p>

            </div>

            {{-- COURSE TOPICS --}}
            @if($basicTrainingContent['topics']->isNotEmpty())

                <ul class="flex flex-wrap gap-2.5 pt-1" aria-label="Course topics">

                    @php
                        $topicIcons = [
                            'computer',
                            'description',
                            'table_chart',
                            'slideshow',
                            'mail',
                            'keyboard',
                        ];
                    @endphp

                    @foreach($basicTrainingContent['topics'] as $index => $topic)

                        <li class="inline-flex items-center gap-2 rounded-full border border-slate-200/90 bg-white px-3.5 py-2 text-sm font-medium text-[#0F223D] shadow-sm transition hover:border-orange-300 hover:bg-orange-50">

                            <span
                                class="material-symbols-outlined text-[18px] text-[#EA580C]"
                                aria-hidden="true"
                            >
                                {{ $topicIcons[$index % count($topicIcons)] }}
                            </span>

                            <span>{{ $topic }}</span>

                        </li>

                    @endforeach

                </ul>

            @endif

        </div>

        {{-- RIGHT ENQUIRY CARD --}}
        <div class="lg:col-span-5">

            <div class="flex flex-col gap-5 rounded-2xl border border-[#F2E5D5] bg-white/95 p-6 shadow-[0_10px_30px_-12px_rgba(15,34,61,0.08)] sm:p-7">

                <div class="flex flex-col gap-2">

                    <div class="mb-1 flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-[#EA580C]">

                        <span class="material-symbols-outlined text-2xl">
                            school
                        </span>

                    </div>

                    <h3 class="text-xl font-extrabold tracking-tight text-[#0F223D]">
                        {{ $basicTrainingContent['enquiry_heading'] }}
                    </h3>

                    <p class="text-sm leading-relaxed text-slate-600">
                        {{ $basicTrainingContent['enquiry_description'] }}
                    </p>

                </div>

                <div class="flex flex-col gap-3">

                    <a
    href="{{ $basicTrainingContent['button_link'] }}"
    class="group inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-[#CC5500] px-6 py-3 font-label text-sm font-bold text-white transition-colors duration-200 hover:bg-[#A84400] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#CC5500] sm:w-auto"

                        <span>{{ $basicTrainingContent['button_label'] }}</span>

                        <span class="material-symbols-outlined text-lg transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">
                            arrow_forward
                        </span>

                    </a>

                </div>

            </div>

        </div>

    </div>
</section>



               {{-- =====================================================
             ONLINE INQUIRIES SECTION
        ====================================================== --}}

        




{{-- ======================================================
     ONLINE INQUIRIES SECTION — MATILIKU SHOP
====================================================== --}}

<section id="order"
     class="relative isolate overflow-hidden bg-[#E1ECF7] px-4 py-6 sm:px-8 lg:py-8">

    {{-- Background overlay --}}
    
    <div class="relative z-10 mx-auto flex w-full max-w-6xl flex-col gap-8">

        {{-- TOP HEADING --}}
        <header class="flex flex-col gap-2">
            <h1 class="text-3xl font-extrabold tracking-tight text-[#0F172A] sm:text-4xl">
                {{ $placeOrderContent['heading'] }}
            </h1>

            <p class="max-w-2xl text-base leading-7 text-[#1B1B1E]">
                {{ $placeOrderContent['description'] }}
            </p>
        </header>

        {{-- TWO-COLUMN LAYOUT --}}
        <div class="grid w-full grid-cols-1 items-stretch gap-8 lg:grid-cols-12">

            {{-- LEFT: ORDER FORM --}}
            <section id="online-inquiry-form"
                aria-labelledby="order-form-heading"
                class="flex flex-col gap-6 rounded-2xl border border-slate-300 bg-white p-6 shadow-xl sm:p-8 lg:col-span-7">

                {{-- Form heading --}}
                <header class="flex flex-col gap-2 border-b border-slate-200 pb-5">
                    <h2 id="order-form-heading"
                        class="text-2xl font-bold tracking-tight text-[#0F172A]">
                        Order details
                    </h2>

                    <p class="text-sm text-slate-600">
                        Fields marked <span class="font-bold text-[#BA1A1A]">*</span>
                        are required.
                    </p>
                </header>

                {{-- Success message --}}
                @if(session('success'))
                    <div role="status"
                        class="flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                        <span class="material-symbols-outlined shrink-0 text-xl">
                            check_circle
                        </span>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                {{-- General validation message --}}
                @if($errors->any())
                    <div role="alert"
                        class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                        <p class="font-bold">Please correct the highlighted fields.</p>
                        <p class="mt-1">
                            Your entered information has been retained wherever possible.
                        </p>
                    </div>
                @endif

                {{-- Laravel inquiry form --}}
                <form id="matiliku-order-form"
                    action="{{ route('online-inquiries.store') }}"
                    method="POST"
                    class="flex flex-col gap-5">

                    @csrf

                    @php
                        $fieldBase = 'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition duration-150 focus:ring-2';

                        $fieldNormal = 'border-slate-300 focus:border-[#0C2340] focus:ring-[#0C2340]/15';

                        $fieldError = 'border-[#BA1A1A] bg-red-50 focus:border-[#BA1A1A] focus:ring-red-200';

                        $fieldClass = fn ($field) =>
                            $fieldBase . ' ' . ($errors->has($field) ? $fieldError : $fieldNormal);

                        $labelClass = 'text-sm font-semibold text-slate-800';
                    @endphp

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        {{-- FULL NAME --}}
                        <div class="flex flex-col gap-2">
                            <label for="full_name" class="{{ $labelClass }}">
                                Full name <span class="text-[#BA1A1A]">*</span>
                            </label>

                            <input
                                id="full_name"
                                name="full_name"
                                type="text"
                                value="{{ old('full_name') }}"
                                required
                                minlength="4"
                                maxlength="255"
                                autocomplete="name"
                                placeholder="Your name"
                                class="{{ $fieldClass('full_name') }}"
                            >

                            @error('full_name')
                                <p class="text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- PHONE NUMBER --}}
                        <div class="flex flex-col gap-2">
                            <label for="phone_number" class="{{ $labelClass }}">
                                Phone number <span class="text-[#BA1A1A]">*</span>
                            </label>

                            <input
                                id="phone_number"
                                name="phone_number"
                                type="tel"
                                value="{{ old('phone_number') }}"
                                inputmode="numeric"
                                autocomplete="tel"
                                required
                                minlength="10"
                                maxlength="10"
                                pattern="(07|01)[0-9]{8}"
                                placeholder="07XX XXX XXX"
                                title="Enter exactly 10 digits beginning with 07 or 01."
                                class="{{ $fieldClass('phone_number') }}"
                            >

                            @error('phone_number')
                                <p class="text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div class="flex flex-col gap-2">
                            <label for="email" class="{{ $labelClass }}">
                                Email <span class="font-normal text-slate-400">(optional)</span>
                            </label>

                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-lg text-slate-400">
                                    mail
                                </span>

                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    inputmode="email"
                                    autocomplete="email"
                                    maxlength="255"
                                    placeholder="you@example.com"
                                    class="{{ $fieldClass('email') }} pl-10"
                                >
                            </div>

                            @error('email')
                                <p class="text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- CATEGORY --}}
                        <div class="flex flex-col gap-2">
                            <label for="category" class="{{ $labelClass }}">
                                Category <span class="text-[#BA1A1A]">*</span>
                            </label>

                            <select
                                id="category"
                                name="category"
                                required
                                class="{{ $fieldClass('category') }}"
                            >
                                @foreach([
                                    'Printing',
                                    'Graphic Design',
                                    'Binding & Lamination',
                                    'Stationery'
                                ] as $category)
                                    <option
                                        value="{{ $category }}"
                                        @selected(old('category', 'Printing') === $category)
                                    >
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>

                            @error('category')
                                <p class="text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- ITEM / SERVICE --}}
                        <div class="flex flex-col gap-2">
                            <label for="item_service" class="{{ $labelClass }}">
                                Item / service <span class="text-[#BA1A1A]">*</span>
                            </label>

                            <input
                                id="item_service"
                                name="item_service"
                                type="text"
                                value="{{ old('item_service') }}"
                                required
                                maxlength="255"
                                placeholder="What would you like to order?"
                                class="{{ $fieldClass('item_service') }}"
                            >

                            @error('item_service')
                                <p class="text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- QUANTITY --}}
                        <div class="flex flex-col gap-2">
                            <label for="quantity" class="{{ $labelClass }}">
                                Quantity
                            </label>

                            <input
                                id="quantity"
                                name="quantity"
                                type="number"
                                value="{{ old('quantity', 1) }}"
                                min="1"
                                step="1"
                                inputmode="numeric"
                                class="{{ $fieldClass('quantity') }}"
                            >

                            @error('quantity')
                                <p class="text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- DELIVERY METHOD --}}
                        <div class="flex flex-col gap-2">
                            <label for="delivery_method" class="{{ $labelClass }}">
                                Preferred delivery / pickup
                            </label>

                            <select
                                id="delivery_method"
                                name="delivery_method"
                                class="{{ $fieldClass('delivery_method') }}"
                            >
                                @foreach([
                                    'Pickup at Matiliku Shop',
                                    'Local Town Delivery',
                                    'Courier Delivery'
                                ] as $method)
                                    <option
                                        value="{{ $method }}"
                                        @selected(old('delivery_method', 'Pickup at Matiliku Shop') === $method)
                                    >
                                        {{ $method }}
                                    </option>
                                @endforeach
                            </select>

                            @error('delivery_method')
                                <p class="text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- REQUIRED DATE --}}
                        <div class="flex flex-col gap-2">
                            <label for="required_date" class="{{ $labelClass }}">
                                Required date <span class="font-normal text-slate-400">(optional)</span>
                            </label>

                            <input
                                id="required_date"
                                name="required_date"
                                type="date"
                                value="{{ old('required_date') }}"
                                min="{{ now()->toDateString() }}"
                                class="{{ $fieldClass('required_date') }}"
                            >

                            @error('required_date')
                                <p class="text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- ORDER DETAILS --}}
                        <div class="flex flex-col gap-2 md:col-span-2">
                            <label for="order_details" class="{{ $labelClass }}">
                                Order details / instructions
                                <span class="text-[#BA1A1A]">*</span>
                            </label>

                            <textarea
                                id="order_details"
                                name="order_details"
                                rows="4"
                                required
                                minlength="10"
                                maxlength="1000"
                                placeholder="Tell us the size, colour, number of pages, deadline or any other requirements."
                                class="{{ $fieldClass('order_details') }} resize-y"
                            >{{ old('order_details') }}</textarea>

                            <div class="flex items-center justify-between gap-3 text-xs text-slate-500">
                                <span>Minimum 10 characters. Maximum 1,000.</span>
                                <span id="details-counter" class="font-mono tabular-nums">
                                    {{ mb_strlen(old('order_details', '')) }} / 1000
                                </span>
                            </div>

                            @error('order_details')
                                <p class="text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- SUBMISSION --}}
                    <div class="flex flex-col gap-4 border-t border-slate-200 pt-5 sm:flex-row sm:items-center sm:justify-between">

                        <p class="max-w-sm text-xs leading-5 text-slate-500">
                            {{ $placeOrderContent['security_note'] }}
                        </p>

                      <button
    type="submit"
    class="inline-flex min-h-12 shrink-0 items-center justify-center gap-2 rounded-full bg-[#CC5500] px-6 py-3 font-label text-sm font-bold text-white transition-colors duration-200 hover:bg-[#A84400] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#CC5500]"
>
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
    <span>Order now</span>
</button>

                    </div>

                </form>
            </section>

            {{-- RIGHT: WHATSAPP ORDER DESK --}}
            <aside
                aria-labelledby="banner-heading"
               class="flex flex-col justify-between gap-8 rounded-2xl bg-gradient-to-br from-[#4169E1] via-[#4169E1] to-[#CC5500] p-6 text-white shadow-xl sm:p-8 lg:col-span-5">

                <div class="flex flex-col gap-7">

                    {{-- Banner header --}}
                    <header class="flex flex-col gap-5">

                        <div class="inline-flex w-fit items-center gap-2 rounded-full bg-[#FDBF35] px-4 py-2 text-[#261900]">
                            <span class="material-symbols-outlined text-lg">chat</span>
                            <span class="text-xs font-bold tracking-wide">
                                WhatsApp Order Desk
                            </span>
                        </div>

                        <div class="flex flex-col gap-3">
                            <h2 id="banner-heading"
                                class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                                {{ $placeOrderContent['steps_heading'] }}
                            </h2>

                            <p class="text-sm leading-7 text-[#D5E3FF]">
                                {{ $placeOrderContent['steps_description'] }}
                            </p>
                        </div>

                    </header>

                    {{-- Three-step process --}}
                    <ol class="flex flex-col gap-4">

                        {{-- Step 1 --}}
                        <li class="flex items-start gap-4 rounded-xl border border-white/15 bg-white/10 p-4">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#FDBF35] text-sm font-extrabold text-[#261900]">
                                1
                            </span>

                            <div class="flex flex-col gap-1">
                                <h3 class="text-sm font-bold text-white">
                                    {{ $placeOrderContent['step_one_title'] }}
                                </h3>

                                <p class="text-sm leading-6 text-[#D5E3FF]">
                                    {{ $placeOrderContent['step_one_description'] }}
                                </p>
                            </div>
                        </li>

                        {{-- Step 2 --}}
                        <li class="flex items-start gap-4 rounded-xl border border-white/15 bg-white/10 p-4">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#FDBF35] text-sm font-extrabold text-[#261900]">
                                2
                            </span>

                            <div class="flex flex-col gap-1">
                                <h3 class="text-sm font-bold text-white">
                                    {{ $placeOrderContent['step_two_title'] }}
                                </h3>

                                <p class="text-sm leading-6 text-[#D5E3FF]">
                                    {{ $placeOrderContent['step_two_description'] }}
                                </p>
                            </div>
                        </li>

                        {{-- Step 3 --}}
                        <li class="flex items-start gap-4 rounded-xl border border-white/15 bg-white/10 p-4">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#FDBF35] text-sm font-extrabold text-[#261900]">
                                3
                            </span>

                            <div class="flex flex-col gap-1">
                                <h3 class="text-sm font-bold text-white">
                                    {{ $placeOrderContent['step_three_title'] }}
                                </h3>

                                <p class="text-sm leading-6 text-[#D5E3FF]">
                                    {{ $placeOrderContent['step_three_description'] }}
                                </p>
                            </div>
                        </li>

                    </ol>
                </div>

                {{-- Banner footer --}}
                <footer class="flex flex-col gap-4 border-t border-white/15 pt-5 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-xl text-[#FDBF35]">
                            storefront
                        </span>

                        <span class="text-xs font-semibold text-white">
                            Pickup at Matiliku Shop
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-xl text-[#FDBF35]">
                            verified
                        </span>

                        <span class="text-xs font-semibold text-[#D5E3FF]">
                            Direct team response
                        </span>
                    </div>

                </footer>

            </aside>

        </div>
    </div>
</section>




{{-- Order details character counter --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const details = document.getElementById('order_details');
        const counter = document.getElementById('details-counter');

        if (!details || !counter) return;

        function updateCounter() {
            counter.textContent = details.value.length + ' / 1000';
        }

        details.addEventListener('input', updateCounter);
        updateCounter();
    });
</script>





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



    </main>

    {{-- =====================================================
         REUSABLE SERVICE DETAILS POPUP
    ====================================================== --}}

    <div
        id="detailModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-slate-950/70 px-4 py-8 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalTitle"
        aria-hidden="true"
    >
        <div
            id="modalContent"
            class="relative my-auto w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-2xl"
        >

            {{-- MODAL HEADER --}}
            <div class="relative bg-gradient-to-r from-[#102544] via-[#075985] to-[#0E7490] px-5 pb-4 pt-5 text-white sm:px-6">

                <button
                    id="closeModalBtn"
                    type="button"
                    aria-label="Close service details"
                    class="absolute right-4 top-4 flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white transition hover:bg-white/20"
                >
                    <span class="material-symbols-outlined">close</span>
                </button>

                <div class="mb-4 inline-flex items-center rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-sky-100">
                    <span class="mr-2 h-2 w-2 rounded-full bg-[#FFC857]" hidden></span>
                    <span id="modalCategory" class="hidden">Our Services</span>
                </div>

                <h2 id="modalTitle" class="max-w-lg pr-8 text-xl font-extrabold leading-tight sm:text-2xl">
                    Service Details
                </h2>

            </div>

            {{-- MODAL BODY --}}
            <div class="px-5 pb-5 pt-3 sm:px-6">

                <div id="modalImageContainer" class="mb-6 hidden h-48 overflow-hidden rounded-2xl bg-slate-100">
                    <img id="modalImage" src="" alt="" class="h-full w-full object-cover">
                </div>

                <div>
                    <p id="modalDescription" class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600"></p>
                </div>

                <div class="mt-3 rounded-xl border border-slate-100 bg-slate-50 p-3">
                    <div>
                        <p id="modalPrice" class="mt-1 text-xl font-extrabold text-[#12805C]">
                            Price on request
                        </p>
                    </div>
                </div>

                <div class="mt-4">
                    <a
                        id="modalOrderBtn"
                        href="#contact"
                        class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#25D366] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-green-500/20 transition hover:-translate-y-0.5 hover:bg-[#1DA851]"
                    >
                        <span class="material-symbols-outlined text-xl">chat</span>
                        Get WhatsApp Help
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- =====================================================
         CATEGORY FILTER AND SERVICE MODAL JAVASCRIPT
    ====================================================== --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /*
            |--------------------------------------------------------------------------
            | CATEGORY FILTERS
            |--------------------------------------------------------------------------
            */

            const categoryTabs = document.querySelectorAll('.cat-pill');

            const serviceCards = Array.from(
                document.querySelectorAll('.service-card')
            );

            const summaryElement = document.getElementById('category-summary');

            const serviceCount = document.getElementById('service-count');

            const emptyMessage = document.getElementById('no-category-services');

            const categoryData = @json($categorySummaries);

            const MAX_CARDS = 6;
             let isExpanded = false;

            const exploreServicesBtn = document.getElementById('explore-services-btn');

            function filterServices(category) {

                categoryTabs.forEach(function (button) {

                    const isActive = button.dataset.category === category;

                    button.classList.toggle('active', isActive);

                    button.setAttribute(
                        'aria-pressed',
                        isActive ? 'true' : 'false'
                    );

                });

                if (summaryElement) {
                    summaryElement.textContent =
                        categoryData[category] || categoryData.all;
                }

                const matchingCards = serviceCards.filter(function (card) {
                    return category === 'all' ||
                        card.dataset.category === category;
                });

                
                const cardsToDisplay = isExpanded
                 ? matchingCards
                 : matchingCards.slice(0, MAX_CARDS);

                serviceCards.forEach(function (card) {
                    card.classList.add('hidden');
                });

                cardsToDisplay.forEach(function (card) {
                    card.classList.remove('hidden');
                });

                const displayedCount = cardsToDisplay.length;
                const totalMatchingCount = matchingCards.length;

                if (serviceCount) {
                    serviceCount.textContent =
                        `Showing ${displayedCount} of ${totalMatchingCount} ${
                            totalMatchingCount === 1 ? 'service' : 'services'
                        }`;
                }

                if (emptyMessage) {
                    emptyMessage.classList.toggle(
                        'hidden',
                        totalMatchingCount > 0 || serviceCards.length === 0
                    );
                }
                if (exploreServicesBtn) {
    exploreServicesBtn.classList.toggle(
        'hidden',
        totalMatchingCount <= MAX_CARDS
    );

    const buttonText = exploreServicesBtn.querySelector('.explore-button-text');
    const buttonIcon = exploreServicesBtn.querySelector('.material-symbols-outlined');

    if (buttonText) {
        buttonText.textContent = isExpanded
            ? 'Show Less'
            : 'Explore All Services';
    }

    if (buttonIcon) {
        buttonIcon.textContent = isExpanded
            ? 'expand_less'
            : 'arrow_forward';
    }
}
            }

            categoryTabs.forEach(function (button) {

                button.addEventListener('click', function () {
                    filterServices(this.dataset.category);
                });

            });
            // EXPLORE ALL SERVICES BUTTON
if (exploreServicesBtn) {
    exploreServicesBtn.addEventListener('click', function () {
        isExpanded = !isExpanded;

        const activeTab = document.querySelector('.cat-pill.active');

        filterServices(
            activeTab ? activeTab.dataset.category : 'all'
        );
    });
}

if (categoryTabs.length > 0) {
    filterServices('all');
}

            if (categoryTabs.length > 0) {
                filterServices('all');
            }

            /*
            |--------------------------------------------------------------------------
            | SERVICE DETAILS MODAL
            |--------------------------------------------------------------------------
            */

            const detailModal = document.getElementById('detailModal');

            const modalCategory = document.getElementById('modalCategory');
            const modalTitle = document.getElementById('modalTitle');
            const modalDescription = document.getElementById('modalDescription');
            const modalPrice = document.getElementById('modalPrice');

            const modalImage = document.getElementById('modalImage');
            const modalImageContainer = document.getElementById('modalImageContainer');

            const modalOrderBtn = document.getElementById('modalOrderBtn');

            const closeModalBtn = document.getElementById('closeModalBtn');
            const modalCloseSecondary = document.getElementById('modalCloseSecondary');

            let previouslyFocusedElement = null;

            /*
            |--------------------------------------------------------------------------
            | OPEN MODAL
            |--------------------------------------------------------------------------
            */

            function openDetail(service) {

                if (!detailModal) {
                    return;
                }

                previouslyFocusedElement = document.activeElement;

                modalCategory.textContent =
                    service.category || 'Our Services';

                modalTitle.textContent =
                    service.name || 'Service Details';

                modalDescription.textContent = service.description || '';
                modalPrice.textContent =
                    service.price || 'Price on request';

                if (service.image) {

                    modalImage.src = service.image;
                    modalImage.alt = service.name || 'Service image';

                    modalImageContainer.classList.remove('hidden');

                } else {

                    modalImage.removeAttribute('src');
                    modalImage.alt = '';

                    modalImageContainer.classList.add('hidden');
                }

                modalOrderBtn.href = service.url || '#contact';

                detailModal.classList.remove('hidden');
                detailModal.classList.add('flex');

                detailModal.setAttribute('aria-hidden', 'false');

                document.body.classList.add('overflow-hidden');

                closeModalBtn.focus();
            }

            /*
            |--------------------------------------------------------------------------
            | CLOSE MODAL
            |--------------------------------------------------------------------------
            */

            function closeDetail() {

                if (!detailModal || detailModal.classList.contains('hidden')) {
                    return;
                }

                detailModal.classList.add('hidden');
                detailModal.classList.remove('flex');

                detailModal.setAttribute('aria-hidden', 'true');

                document.body.classList.remove('overflow-hidden');

                if (previouslyFocusedElement) {
                    previouslyFocusedElement.focus();
                    previouslyFocusedElement = null;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | SERVICE CARD CLICK EVENTS
            |--------------------------------------------------------------------------
            |
            | Event delegation handles both the main catalogue cards and
            | the curated category links. No Alpine event is required.
            |
            */

            document.addEventListener('click', function (event) {

                const serviceTrigger = event.target.closest('[data-service-modal]');

                if (serviceTrigger) {

                    event.preventDefault();

                    openDetail({
                        name: serviceTrigger.dataset.serviceName,
                        category: serviceTrigger.dataset.serviceCategory,
                        description: serviceTrigger.dataset.serviceDescription,
                        price: serviceTrigger.dataset.servicePrice,
                        image: serviceTrigger.dataset.serviceImage,
                        url: serviceTrigger.dataset.serviceUrl
                    });

                    return;
                }

                if (event.target.closest('#closeModalBtn')) {
                    closeDetail();
                    return;
                }

                if (event.target.closest('#modalCloseSecondary')) {
                    closeDetail();
                    return;
                }

                if (event.target === detailModal) {
                    closeDetail();
                }

            });

            /*
            |--------------------------------------------------------------------------
            | ESCAPE KEY
            |--------------------------------------------------------------------------
            */

            document.addEventListener('keydown', function (event) {

                if (
                    event.key === 'Escape' &&
                    detailModal &&
                    !detailModal.classList.contains('hidden')
                ) {
                    closeDetail();
                }

            });

            /*
            |--------------------------------------------------------------------------
            | CONTINUE TO SERVICE
            |--------------------------------------------------------------------------
            |
            | The link destination is populated from the selected database
            | service. Closing the modal is not required before navigation.
            |
            */

            if (modalOrderBtn) {
                modalOrderBtn.addEventListener('click', function () {
                    closeDetail();
                });
            }

        });

      

    </script>

</body>
</html>
