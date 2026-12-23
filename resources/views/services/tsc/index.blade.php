
@extends('layouts.business-dashboard')

@section('title', 'TSC Services | Skillful Computers')
@section('page-title', 'TSC Services')
@section('page-subtitle', 'Manage TSC services, categories, descriptions, images, and pricing.')

@section('content')
<div class="mx-auto w-full max-w-[1440px] space-y-6">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mx-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700 md:mx-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search and Add TSC Service --}}
    <div class="mx-4 mt-8 flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center md:mx-6">

        <form method="GET"
              action="{{ route('services.tsc.index') }}"
              class="relative min-w-[240px] max-w-md flex-1">

            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-[#74777F]">
                search
            </span>

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search TSC services..."
                class="w-full rounded-md border border-[#C4C6CF] bg-white py-2.5 pl-10 pr-4 text-sm text-[#1B1B1E] outline-none transition focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
            >
        </form>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('services.tsc.create') }}"
               class="inline-flex shrink-0 items-center justify-center gap-2 rounded-md bg-[#102544] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#19385F]">
                <span class="material-symbols-outlined text-[20px]">add</span>
                Add TSC Service
            </a>
        @endif

    </div>

    {{-- Summary Cards --}}
    <div class="mx-4 mt-8 grid grid-cols-1 gap-4 md:mx-6 md:grid-cols-3">

        {{-- Total TSC Services --}}
        <div class="rounded-md border border-[#C4C6CF] bg-[#F5F7FA] p-4 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
            <div class="flex items-center justify-between">
                <p class="font-label text-sm font-medium text-[#44474E]">
                    Total TSC Services
                </p>

                <span class="material-symbols-outlined text-[24px] text-[#102544]">
                    badge
                </span>
            </div>

            <p class="mt-3 font-title text-2xl font-bold text-[#102544]">
                {{ number_format($totalServices) }}
            </p>

            <p class="mt-1 text-xs text-[#74777F]">
                All registered TSC services
            </p>
        </div>

        {{-- Total Categories --}}
        <div class="rounded-md border border-[#C4C6CF] bg-[#F5F7FA] p-4 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
            <div class="flex items-center justify-between">
                <p class="font-label text-sm font-medium text-[#44474E]">
                    Total Categories
                </p>

                <span class="material-symbols-outlined text-[24px] text-[#12805C]">
                    category
                </span>
            </div>

            <p class="mt-3 font-title text-2xl font-bold text-[#12805C]">
                {{ number_format($totalCategories) }}
            </p>

            <p class="mt-1 text-xs text-[#74777F]">
                Different TSC categories
            </p>
        </div>

        {{-- Average Price --}}
        <div class="rounded-md border border-[#C4C6CF] bg-[#F5F7FA] p-4 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
            <div class="flex items-center justify-between">
                <p class="font-label text-sm font-medium text-[#44474E]">
                    Average Price
                </p>

                <span class="material-symbols-outlined text-[24px] text-[#F07828]">
                    payments
                </span>
            </div>

            <p class="mt-3 font-title text-2xl font-bold text-[#F07828]">
                KSh {{ number_format((float) $averagePrice, 2) }}
            </p>

            <p class="mt-1 text-xs text-[#74777F]">
                Average price across TSC services
            </p>
        </div>

    </div>

    {{-- TSC Services Table --}}
    <section class="mx-4 overflow-hidden rounded-md border border-[#C4C6CF] bg-white md:mx-6">

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] border-collapse text-left">

                {{-- Table Header --}}
                <thead class="bg-[#F5F7FA]">
                    <tr class="border-b border-[#C4C6CF]">

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-[#44474E]">
                            Image
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-[#44474E]">
                            Service Name
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-[#44474E]">
                            Category
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-[#44474E]">
                            Short Description
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-[#44474E]">
                            Price
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-[#44474E]">
                            Created On
                        </th>

                        <th class="px-5 py-4 text-center text-xs font-semibold uppercase tracking-wide text-[#44474E]">
                            Action
                        </th>

                    </tr>
                </thead>

                {{-- Table Body --}}
                <tbody class="divide-y divide-[#E1E2E8]">

                    @forelse($services as $service)

                        <tr class="transition hover:bg-[#F8F9FC]">

                            {{-- Service Image --}}
                            <td class="px-5 py-4">
                                @if($service->image)
                                    <img
                                        src="{{ asset('storage/' . $service->image) }}"
                                        alt="{{ $service->name }}"
                                        loading="lazy"
                                        class="h-14 w-20 rounded-md border border-[#E1E2E8] object-cover"
                                    >
                                @else
                                    <div class="flex h-14 w-20 items-center justify-center rounded-md border border-dashed border-[#C4C6CF] bg-[#F5F7FA]">
                                        <span class="material-symbols-outlined text-2xl text-[#9A9DA5]">
                                            image
                                        </span>
                                    </div>
                                @endif
                            </td>

                            {{-- Service Name --}}
                            <td class="px-5 py-4">
                                <div class="text-sm font-semibold text-[#102544]">
                                    {{ $service->name }}
                                </div>
                            </td>

                            {{-- Category --}}
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-[#E5EEFF] px-3 py-1 text-xs font-medium text-[#102544]">
                                    {{ $service->category }}
                                </span>
                            </td>

                            {{-- Short Description --}}
                            <td class="max-w-[280px] px-5 py-4">
                                <p class="line-clamp-2 text-sm text-[#44474E]">
                                    {{ $service->short_description ?: 'No description provided' }}
                                </p>
                            </td>

                            {{-- Price --}}
                            <td class="px-5 py-4">
                                <span class="whitespace-nowrap text-sm font-semibold text-[#12805C]">
                                    KSh {{ number_format((float) $service->price, 2) }}
                                </span>
                            </td>

                            {{-- Created On --}}
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-[#44474E]">
                                {{ $service->created_at?->format('d M Y') }}
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-3">

                                    {{-- View: Available to both roles --}}
                                    <a href="{{ route('services.tsc.show', $service->id) }}"
                                       class="text-xs font-semibold text-[#102544] transition hover:text-[#F07828]">
                                        View
                                    </a>

                                    {{-- Admin-only actions --}}
                                    @if(auth()->user()->isAdmin())

                                        <a href="{{ route('services.tsc.edit', $service->id) }}"
                                           class="text-xs font-semibold text-[#12805C] transition hover:text-green-800">
                                            Edit
                                        </a>

                                        <form action="{{ route('services.tsc.destroy', $service->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this TSC service?');">
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="text-xs font-semibold text-red-600 transition hover:text-red-800">
                                                Delete
                                            </button>
                                        </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">

                                <span class="material-symbols-outlined text-5xl text-[#C4C6CF]">
                                    badge
                                </span>

                                <h3 class="mt-3 text-base font-semibold text-[#102544]">
                                    No TSC services found
                                </h3>

                                <p class="mt-1 text-sm text-[#74777F]">
                                    TSC services you add will appear here.
                                </p>

                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('services.tsc.create') }}"
                                       class="mt-4 inline-flex items-center gap-2 rounded-md bg-[#102544] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#19385F]">
                                        <span class="material-symbols-outlined text-lg">add</span>
                                        Add TSC Service
                                    </a>
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if($services->hasPages())
            <div class="flex flex-col items-center justify-between gap-3 border-t border-[#C4C6CF] px-5 py-4 sm:flex-row">

                <p class="text-sm text-[#74777F]">
                    Showing
                    <span class="font-semibold text-[#1B1B1E]">{{ $services->firstItem() }}</span>
                    to
                    <span class="font-semibold text-[#1B1B1E]">{{ $services->lastItem() }}</span>
                    of
                    <span class="font-semibold text-[#1B1B1E]">{{ $services->total() }}</span>
                    TSC services
                </p>

                <div>
                    {{ $services->withQueryString()->links() }}
                </div>

            </div>
        @endif

    </section>

</div>
@endsection
