@extends('layouts.business-dashboard')

@section('title', 'View Service | Skillful Computers')
@section('page-title', 'Service Details')
@section('page-subtitle', 'View the details and availability of this Design & Printing service.')

@section('content')
<div class="mx-auto w-full max-w-[1440px] space-y-6 p-5 lg:p-8">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <a href="{{ route('services.design-printing.index') }}"
               class="mb-3 inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-[#102544]">
                <span class="material-symbols-outlined text-lg">arrow_back</span>
                Back to Design & Printing
            </a>
            <h2 class="text-2xl font-bold text-[#102544]">{{ $service->name }}</h2>
            <p class="mt-1 text-sm text-slate-500">Service information and pricing details.</p>
        </div>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('services.design-printing.edit', $service) }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#102544] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#18385f]">
                <span class="material-symbols-outlined text-lg">edit</span>
                Edit Service
            </a>
        @endif
    </div>

    {{-- Service Details --}}
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h3 class="text-lg font-bold text-[#102544]">Service Information</h3>
            <p class="mt-1 text-sm text-slate-500">Complete details for this service.</p>
        </div>

        <div class="grid grid-cols-1 gap-8 p-6 lg:grid-cols-2">

            {{-- Image --}}
            <div>
                <h4 class="mb-3 text-sm font-semibold text-slate-700">Service Image</h4>

                @if($service->image)
                    <img src="{{ asset('storage/' . $service->image) }}"
                         alt="{{ $service->name }}"
                         class="h-72 w-full rounded-xl border border-slate-200 object-cover">
                @else
                    <div class="flex h-72 w-full items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50">
                        <div class="text-center text-slate-400">
                            <span class="material-symbols-outlined text-5xl">image</span>
                            <p class="mt-2 text-sm">No image uploaded</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Details --}}
            <div class="space-y-5">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Service Name</p>
                    <p class="mt-1 text-base font-semibold text-[#102544]">{{ $service->name }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Category</p>
                    <p class="mt-1 text-sm font-medium text-slate-700">{{ $service->category }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Description</p>
                    <p class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-600">
                        {{ $service->description ?: 'No description provided.' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Pricing Type</p>
                        <p class="mt-1 text-sm font-medium text-slate-700">
                            {{ ucwords(str_replace('_', ' ', $service->pricing_type)) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Price</p>
                        <p class="mt-1 text-sm font-semibold text-[#102544]">
                            @if($service->pricing_type === 'quotation')
                                Quotation
                            @elseif(!is_null($service->price))
                                KSh {{ number_format((float) $service->price, 2) }}
                            @else
                                Not specified
                            @endif
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Minimum Quantity</p>
                        <p class="mt-1 text-sm font-medium text-slate-700">{{ $service->minimum_quantity }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Turnaround Time</p>
                        <p class="mt-1 text-sm font-medium text-slate-700">
                            {{ $service->turnaround_time ?: 'Not specified' }}
                        </p>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Availability</p>
                    <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-semibold
                        {{ $service->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $service->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Date Created</p>
                    <p class="mt-1 text-sm text-slate-700">
                        {{ $service->created_at?->format('d M Y, h:i A') }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection