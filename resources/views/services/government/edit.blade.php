
@extends('layouts.business-dashboard')

@section('title', 'Edit government Service | Skillful Computers')
@section('page-title', 'Edit Education Service')
@section('page-subtitle', 'Update government service information and pricing.')

@section('content')
<div class="mx-auto w-full max-w-[1100px] space-y-6 px-4 py-6 md:px-6">

    {{-- Breadcrumb --}}
    <div>
        <a href="{{ route('services.government.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-[#74777F] transition hover:text-[#102544]">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Back to government Services
        </a>
    </div>

    {{-- Form Card --}}
    <section class="overflow-hidden rounded-md border border-[#C4C6CF] bg-white shadow-sm">

        {{-- Card Header --}}
        <div class="border-b border-[#C4C6CF] bg-[#F5F7FA] px-6 py-5">
            <h2 class="text-lg font-semibold text-[#102544]">
                Edit government Service
            </h2>

            <p class="mt-1 text-sm text-[#74777F]">
                Update the details for {{ $service->name }}.
            </p>
        </div>

        {{-- EDIT FORM --}}
        <form
            action="{{ route('services.government.update', $service->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="space-y-6 p-6">

                {{-- Service Name --}}
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-[#102544]">
                        Service Name <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $service->name) }}"
                        required
                        class="w-full rounded-md border border-[#C4C6CF] bg-white px-4 py-3 text-sm text-[#1B1B1E] outline-none transition focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                    >

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category --}}
                <div>
                    <label for="category" class="mb-2 block text-sm font-semibold text-[#102544]">
                        Category <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        name="category"
                        id="category"
                        value="{{ old('category', $service->category) }}"
                        required
                        class="w-full rounded-md border border-[#C4C6CF] bg-white px-4 py-3 text-sm text-[#1B1B1E] outline-none transition focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                    >

                    @error('category')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Short Description --}}
                <div>
                    <label for="short_description" class="mb-2 block text-sm font-semibold text-[#102544]">
                        Short Description
                    </label>

                    <textarea
                        name="short_description"
                        id="short_description"
                        rows="4"
                        class="w-full rounded-md border border-[#C4C6CF] bg-white px-4 py-3 text-sm text-[#1B1B1E] outline-none transition focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                    >{{ old('short_description', $service->short_description) }}</textarea>

                    @error('short_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Current Service Image --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#102544]">
                        Current Service Image
                    </label>

                    @if($service->image)
                        <div class="mb-4">
                            <img
                                src="{{ asset('storage/' . $service->image) }}"
                                alt="{{ $service->name }}"
                                class="h-48 w-full max-w-sm rounded-lg border border-slate-200 object-cover"
                            >
                        </div>
                    @else
                        <p class="mb-4 text-sm text-slate-500">
                            No image has been uploaded for this service.
                        </p>
                    @endif

                    {{-- Upload New Image --}}
                    <label for="image" class="mb-2 block text-sm font-semibold text-[#102544]">
                        Upload New Image
                        <span class="font-normal text-slate-400">(Optional)</span>
                    </label>

                    <input
                        type="file"
                        name="image"
                        id="image"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition file:mr-4 file:rounded-md file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-700 hover:file:bg-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    <p class="mt-2 text-xs text-slate-500">
                        Accepted formats: JPG, JPEG, PNG and WEBP.
                        Maximum file size: 2MB.
                        Leave empty to keep the current image.
                    </p>

                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Price --}}
                <div>
                    <label for="price" class="mb-2 block text-sm font-semibold text-[#102544]">
                        Price (KSh) <span class="text-red-600">*</span>
                    </label>

                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-medium text-[#74777F]">
                            KSh
                        </span>

                        <input
                            type="number"
                            name="price"
                            id="price"
                            value="{{ old('price', $service->price) }}"
                            min="0"
                            step="0.01"
                            required
                            class="w-full rounded-md border border-[#C4C6CF] bg-white py-3 pl-16 pr-4 text-sm text-[#1B1B1E] outline-none transition focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                        >
                    </div>

                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Form Actions --}}
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-[#C4C6CF] bg-[#F5F7FA] px-6 py-5 sm:flex-row">

                <a href="{{ route('services.government.show', $service->id) }}"
                   class="inline-flex items-center justify-center rounded-md border border-[#C4C6CF] bg-white px-5 py-2.5 text-sm font-semibold text-[#44474E] transition hover:bg-[#F1F3F7]">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-[#102544] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#19385F]"
                >
                    <span class="material-symbols-outlined text-lg">save</span>
                    Update government Service
                </button>

            </div>
        </form>

    </section>
</div>
@endsection
