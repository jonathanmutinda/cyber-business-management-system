@extends('layouts.business-dashboard')

@section('content')
<div class="mx-8 mt-10 max-w-5xl space-y-6 lg:mx-auto">

    {{-- HEADER --}}
    <div>
        <a href="{{ route('admin.homepage-slides.index') }}"
           class="mb-3 inline-flex items-center gap-2 text-sm font-medium text-sky-600 hover:text-sky-800">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Back to Homepage Slider
        </a>

        <h1 class="text-2xl font-bold text-slate-800">Edit Homepage Slide</h1>
       <p class="mt-1 ml-6 text-sm text-slate-500">
            Update your slide content, image and display settings.
        </p>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Please correct the following errors:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.homepage-slides.update', $homepageSlide) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @method('PUT')

        {{-- SLIDE CONTENT --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-800">Slide Content</h2>

            <div class="mt-6 space-y-5">

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Main Heading <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="title"
                           value="{{ old('title', $homepageSlide->title) }}"
                           required maxlength="255"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Highlighted Text
                    </label>

                    <input type="text" name="highlighted_text"
                           value="{{ old('highlighted_text', $homepageSlide->highlighted_text) }}"
                           maxlength="255"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Description
                    </label>

                    <textarea name="description" rows="4"
                              class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">{{ old('description', $homepageSlide->description) }}</textarea>
                </div>

            </div>
        </div>

        {{-- BACKGROUND IMAGE --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-800">Background Image</h2>

            {{-- IMAGE SIZE GUIDELINE --}}
            <div class="mt-5 rounded-xl border border-sky-200 bg-sky-50 p-5">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-sky-100 text-sky-700">
                        <span class="material-symbols-outlined text-2xl">photo_size_select_large</span>
                    </div>

                    <div class="min-w-0">
                        <h3 class="font-bold text-slate-800">
                            Recommended Image Dimensions
                        </h3>

                        <div class="mt-2">
                            <span class="inline-flex rounded-lg bg-white px-4 py-2 text-lg font-extrabold tracking-wide text-sky-700 shadow-sm">
                                1493 × 520 px
                            </span>
                        </div>

                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            Use a wide landscape image with the recommended dimensions
                            to achieve the best appearance on the homepage slider.
                        </p>

                        <ul class="mt-3 space-y-2 text-sm text-slate-600">
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined mt-0.5 text-base text-sky-600">check_circle</span>
                                Use clear, high-resolution images.
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined mt-0.5 text-base text-sky-600">check_circle</span>
                                Keep important subjects and logos away from the edges.
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined mt-0.5 text-base text-sky-600">check_circle</span>
                                Avoid placing important text where the slide heading and buttons appear.
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined mt-0.5 text-base text-sky-600">check_circle</span>
                                Use JPG, JPEG, PNG or WEBP format.
                            </li>
                        </ul>

                        <p class="mt-3 text-xs leading-5 text-sky-800">
                            <strong>Note:</strong> Images with different proportions may be
                            cropped to fill the slider area. Using 1493 × 520 pixels helps
                            maintain consistent image presentation.
                        </p>
                    </div>
                </div>
            </div>

            {{-- CURRENT IMAGE --}}
            <div class="mt-6">
                <p class="mb-3 text-sm font-medium text-slate-700">
                    Current Slide Image
                </p>

                <img src="{{ asset('storage/' . $homepageSlide->image_path) }}"
                     alt="{{ $homepageSlide->title }}"
                     class="h-52 w-full rounded-xl border border-slate-200 object-cover sm:w-96">
            </div>

            {{-- REPLACE IMAGE --}}
            <div class="mt-6">
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Replace Image (Optional)
                </label>

                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                       class="block w-full rounded-lg border border-slate-300 text-sm text-slate-600 file:mr-4 file:border-0 file:bg-sky-50 file:px-4 file:py-3 file:font-semibold file:text-sky-700 hover:file:bg-sky-100">

                <p class="mt-2 text-xs text-slate-500">
                    JPG, JPEG, PNG or WEBP. Maximum size: 5 MB.
                    Leave empty to keep the current image.
                </p>
            </div>
        </div>

        {{-- CALL-TO-ACTION BUTTONS --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-800">Call-to-Action Buttons</h2>

            <div class="mt-6 grid gap-6 md:grid-cols-2">

                {{-- PRIMARY BUTTON --}}
                <div class="space-y-4">
                    <h3 class="font-semibold text-slate-700">Primary Button</h3>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Button Text
                        </label>

                        <input type="text" name="primary_button_text"
                               value="{{ old('primary_button_text', $homepageSlide->primary_button_text) }}"
                               maxlength="100"
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Button Link
                        </label>

                        <input type="text" name="primary_button_link"
                               value="{{ old('primary_button_link', $homepageSlide->primary_button_link) }}"
                               maxlength="255"
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>
                </div>

                {{-- SECONDARY BUTTON --}}
                <div class="space-y-4">
                    <h3 class="font-semibold text-slate-700">Secondary Button</h3>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Button Text
                        </label>

                        <input type="text" name="secondary_button_text"
                               value="{{ old('secondary_button_text', $homepageSlide->secondary_button_text) }}"
                               maxlength="100"
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Button Link
                        </label>

                        <input type="text" name="secondary_button_link"
                               value="{{ old('secondary_button_link', $homepageSlide->secondary_button_link) }}"
                               maxlength="255"
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>
                </div>

            </div>
        </div>

        {{-- DISPLAY SETTINGS --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-800">Display Settings</h2>

            <div class="mt-6 grid gap-6 md:grid-cols-3">

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Text Alignment
                    </label>

                    <select name="text_alignment"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:outline-none">
                        <option value="left" @selected(old('text_alignment', $homepageSlide->text_alignment) === 'left')>Left</option>
                        <option value="center" @selected(old('text_alignment', $homepageSlide->text_alignment) === 'center')>Center</option>
                        <option value="right" @selected(old('text_alignment', $homepageSlide->text_alignment) === 'right')>Right</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Dark Overlay Strength
                    </label>

                    <select name="overlay_opacity"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:outline-none">
                        @foreach ([30, 40, 50, 60, 70, 80, 90] as $opacity)
                            <option value="{{ $opacity }}"
                                @selected(old('overlay_opacity', $homepageSlide->overlay_opacity) == $opacity)>
                                {{ $opacity }}%
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Display Order
                    </label>

                    <input type="number" name="sort_order"
                           value="{{ old('sort_order', $homepageSlide->sort_order) }}"
                           min="0"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

            </div>

            <div class="mt-6">
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1"
                           @checked(old('is_active', $homepageSlide->is_active) == '1')
                           class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">

                    <span class="text-sm font-medium text-slate-700">
                        Publish this slide
                    </span>
                </label>
            </div>
        </div>

        {{-- ACTIONS --}}
        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.homepage-slides.index') }}"
               class="rounded-lg border border-slate-300 px-6 py-3 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                Cancel
            </a>

            <button type="submit"
                    class="rounded-lg bg-sky-500 px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-600">
                Update Homepage Slide
            </button>
        </div>

    </form>
</div>
@endsection
