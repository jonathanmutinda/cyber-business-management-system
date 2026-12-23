@extends('layouts.business-dashboard')

@section('title', 'Design & Printing | Skillful Computers')
@section('page-title', 'Design & Printing')
@section('page-subtitle', 'Manage graphic design, printing and document production services.')

@section('content')
<div class="w-full max-w-[1440px] mx-auto">

    {{-- Design & Printing Management Panel --}}
    <section class="flex flex-col gap-6 rounded-md border border-[#C4C6CF] bg-white p-6">

        {{-- Search and Add Service --}}
        <div class="flex flex-wrap items-center justify-between gap-4">

            <form action="{{ route('services.design-printing.index') }}"
                  method="GET"
                  class="relative flex-1 min-w-[240px] max-w-md">

                <label for="serviceSearch" class="sr-only">Search service</label>

                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[19px] text-[#44474E] pointer-events-none">
                    search
                </span>

                <input
                    id="serviceSearch"
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search design & printing services..."
                    class="w-full pl-10 pr-3 py-2 rounded border border-[#C4C6CF] bg-white text-sm text-[#1B1B1E] placeholder:text-[#75777E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                >
            </form>

            @if(auth()->user()->isAdmin())
                <a href="{{ route('services.design-printing.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-[#102544] text-white text-sm font-semibold transition hover:opacity-90">

                    <span class="material-symbols-outlined text-[18px]">add</span>
                    Add Service
                </a>
            @endif

        </div>

        {{-- Service Cards --}}
        @if($services->count())

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                @foreach($services as $service)

                    <article class="flex flex-col justify-between gap-4 rounded-md border border-[#C4C6CF] bg-[#F5F7FA] p-4 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">

                        {{-- Service Information --}}
                        <div>

                            <span class="font-label text-label-sm uppercase text-[#44474E]">
                                {{ $service->category }}
                            </span>

                            <h2 class="mt-1 font-title text-title-md text-[#102544]">
                                {{ $service->name }}
                            </h2>

                            @if($service->description)
                                <p class="mt-2 text-sm text-[#44474E] leading-relaxed">
                                    {{ $service->description }}
                                </p>
                            @endif

                            <div class="mt-3 space-y-2">

                                <div class="flex items-center justify-between gap-2 text-sm">
                                    <span class="text-[#44474E]">Pricing</span>

                                    <span class="font-semibold text-[#102544]">
                                        @if($service->pricing_type === 'quotation')
                                            On quotation
                                        @elseif(!is_null($service->price))
                                            KES {{ number_format((float) $service->price, 2) }}
                                        @else
                                            Price not set
                                        @endif
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-2 text-sm">
                                    <span class="text-[#44474E]">Minimum quantity</span>
                                    <span class="font-medium text-[#1B1B1E]">
                                        {{ $service->minimum_quantity }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-2 text-sm">
                                    <span class="text-[#44474E]">Availability</span>

                                    @if($service->is_active)
                                        <span class="text-xs font-semibold text-[#12805C]">
                                            Active
                                        </span>
                                    @else
                                        <span class="text-xs font-semibold text-[#BA1A1A]">
                                            Inactive
                                        </span>
                                    @endif
                                </div>

                            </div>

                        </div>

                        {{-- Service Actions --}}
                        <div class="pt-3 border-t border-[#C4C6CF] flex items-center justify-between gap-2">

                            {{-- View --}}
                            <a href="{{ route('services.design-printing.show', $service) }}"
                               class="inline-flex items-center gap-1 text-sm font-semibold text-[#102544] transition hover:underline">
                                <span class="material-symbols-outlined text-[17px]">visibility</span>
                                View
                            </a>

                            @if(auth()->user()->isAdmin())

                                {{-- Edit --}}
                                <a href="{{ route('services.design-printing.edit', $service) }}"
                                   class="inline-flex items-center gap-1 text-sm font-semibold text-[#102544] transition hover:underline">
                                    <span class="material-symbols-outlined text-[17px]">edit</span>
                                    Edit
                                </a>

                                {{-- Delete --}}
                                <span class="inline-flex items-center gap-1 text-sm font-semibold text-[#BA1A1A]">
                                    <span class="material-symbols-outlined text-[17px]">delete</span>
                                    Delete
                                </span>

                            @endif

                        </div>

                    </article>

                @endforeach

            </div>

            {{-- Pagination --}}
            <div class="border-t border-[#C4C6CF] pt-4">
                {{ $services->links() }}
            </div>

        @else

            {{-- Empty State --}}
            <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-[#C4C6CF] bg-[#F5F7FA] px-5 py-12 text-center">

                <span class="material-symbols-outlined text-4xl text-[#75777E]">
                    design_services
                </span>

                <h2 class="mt-3 text-base font-semibold text-[#102544]">
                    No design & printing services found
                </h2>

                <p class="mt-1 text-sm text-[#44474E]">
                    @if(request('search'))
                        No services match "{{ request('search') }}".
                    @else
                        Start by adding your first design or printing service.
                    @endif
                </p>

                @if(auth()->user()->isAdmin() && !request('search'))
                    <a href="#"
                       class="mt-4 inline-flex items-center gap-2 rounded-lg bg-[#102544] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">

                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Add Service
                    </a>
                @endif

            </div>

        @endif

    </section>
</div>
@endsection
