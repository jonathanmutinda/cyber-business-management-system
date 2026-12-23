
@extends('layouts.business-dashboard')

@section('title', 'eCitizen Service Details | Skillful Computers')
@section('page-title', 'eCitizen Service Details')
@section('page-subtitle', 'View the information recorded for this service.')

@section('content')
<div class="mx-auto max-w-5xl space-y-6 p-5 lg:p-8">

    {{-- Navigation and Actions --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <a href="{{ route('services.ecitizen.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-[#102544]">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Back to TSC Services
        </a>

       @if(auth()->check() && auth()->user()->isAdmin())
    <a href="{{ route('services.ecitizen.edit', $service->id) }}"
       class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#102544] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#183b68]">
        <span class="material-symbols-outlined text-lg">edit</span>
        Edit Service
    </a>
@endif

    </div>

    {{-- Service Details Card --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        {{-- Header --}}
        <div class="flex items-center gap-4 border-b border-slate-200 bg-slate-50 p-6">

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                <span class="material-symbols-outlined text-3xl">badge</span>
            </div>

            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                    TSC Service
                </p>

                <h2 class="mt-1 text-xl font-bold text-[#102544]">
                    {{ $service->name }}
                </h2>
            </div>

        </div>

        {{-- Service Image --}}
        <div class="border-b border-slate-200 bg-white p-6">

            <p class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                Service Image
            </p>

            @if($service->image)

                <img
                    src="{{ asset('storage/' . $service->image) }}"
                    alt="{{ $service->name }}"
                    class="max-h-[420px] w-full rounded-xl border border-slate-200 object-cover"
                >

            @else

                <div class="flex min-h-[220px] w-full flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50">

                    <span class="material-symbols-outlined text-6xl text-slate-300">
                        image
                    </span>

                    <p class="mt-3 text-sm font-medium text-slate-500">
                        No service image uploaded
                    </p>

                    @if(auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('services.ecitizen.edit', $service->id) }}"
                           class="mt-3 text-sm font-semibold text-sky-700 transition hover:text-sky-900">
                            Upload Service Image
                        </a>
                    @endif

                </div>

            @endif

        </div>

        {{-- Service Information --}}
        <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

            {{-- Service Name --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Service Name
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $service->name }}
                </p>
            </div>

            {{-- Category --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Category
                </p>

                <p class="mt-2">
                    <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-sm font-semibold text-blue-700">
                        {{ $service->category }}
                    </span>
                </p>
            </div>

            {{-- Service Price --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Service Price
                </p>

                <p class="mt-2 text-lg font-bold text-[#12805C]">
                    KSh {{ number_format((float) $service->price, 2) }}
                </p>
            </div>

            {{-- Date Created --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Date Created
                </p>

                <p class="mt-2 font-medium text-slate-800">
                    {{ $service->created_at?->format('d M Y, h:i A') }}
                </p>
            </div>

            {{-- Last Updated --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Last Updated
                </p>

                <p class="mt-2 font-medium text-slate-800">
                    {{ $service->updated_at?->format('d M Y, h:i A') }}
                </p>
            </div>

            {{-- Short Description --}}
            <div class="md:col-span-2">

                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Short Description
                </p>

                <p class="mt-2 leading-7 text-slate-600">
                    {{ $service->short_description ?: 'No description provided.' }}
                </p>

            </div>

        </div>

        {{-- Admin Delete Action --}}
        @if(auth()->check() && auth()->user()->isAdmin())

            <div class="flex justify-end border-t border-slate-200 bg-slate-50 p-6">

                <form action="{{ route('services.ecitizen.destroy', $service->id) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this TSC service?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-lg border border-red-200 bg-white px-5 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50">

                        <span class="material-symbols-outlined text-lg">
                            delete
                        </span>

                        Delete Service

                    </button>

                </form>

            </div>

        @endif

    </div>

</div>
@endsection
