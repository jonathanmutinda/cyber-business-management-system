
@extends('layouts.business-dashboard')

@section('content')
<div class="mx-auto mt-8 mb-24 w-full max-w-6xl space-y-7 px-5 pb-16 sm:px-8 lg:mt-10">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Homepage Slider</h1>
            <p class="mt-1 text-sm text-slate-500">
                Manage the images and content displayed on your public homepage.
            </p>
        </div>

        <a href="{{ route('admin.homepage-slides.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-600">
            <span class="material-symbols-outlined text-lg">add</span>
            Add New Slide
        </a>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    

    {{-- SLIDES TABLE --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="font-semibold text-slate-800">Slider Images</h2>
            <p class="mt-1 text-xs text-slate-500">
                {{ $slides->count() }} slide(s) available
            </p>
        </div>

        @if ($slides->isEmpty())
            <div class="px-6 py-16 text-center">
                <span class="material-symbols-outlined text-5xl text-slate-300">
                    view_carousel
                </span>

                <h3 class="mt-4 text-lg font-semibold text-slate-700">
                    No slides yet
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Add your first homepage slide to get started.
                </p>

                <a href="{{ route('admin.homepage-slides.create') }}"
                   class="mt-5 inline-flex rounded-lg bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-600">
                    Add First Slide
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Preview</th>
                            <th class="px-6 py-4">Slide Details</th>
                            <th class="px-6 py-4">Order</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($slides as $slide)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-6 py-4">
                                    <img
                                        src="{{ asset('storage/' . $slide->image_path) }}"
                                        alt="{{ $slide->title }}"
                                        class="h-16 w-28 rounded-lg border border-slate-200 object-cover"
                                    >
                                </td>

                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $slide->title }}
                                    </p>

                                    @if ($slide->highlighted_text)
                                        <p class="mt-1 text-xs text-sky-600">
                                            {{ $slide->highlighted_text }}
                                        </p>
                                    @endif

                                    <p class="mt-1 max-w-xs truncate text-xs text-slate-500">
                                        {{ $slide->description }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 font-medium text-slate-600">
                                    {{ $slide->sort_order }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($slide->is_active)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Published
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                            Draft
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('admin.homepage-slides.edit', $slide) }}"
                                           class="font-medium text-sky-600 transition hover:text-sky-800">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.homepage-slides.destroy', $slide) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this slide?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="font-medium text-red-600 transition hover:text-red-800">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
