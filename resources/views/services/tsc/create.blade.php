
@extends('layouts.business-dashboard')

@section('title', 'Add TSC Service | Skillful Computers')
@section('page-title', 'Add TSC Service')
@section('page-subtitle', 'Register a new TSC service in your catalogue.')

@section('content')
<div class="mx-auto w-full max-w-5xl space-y-6 px-4 py-6 md:px-6 lg:px-8">

    {{-- Breadcrumb --}}
    <div>
        <a href="{{ route('services.tsc.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-[#102544]">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Back to TSC Services
        </a>
    </div>

    {{-- Form Card --}}
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        {{-- Card Header --}}
        <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
            <h2 class="text-lg font-bold text-[#102544]">
                TSC Service Information
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Enter the details of the new TSC service below.
            </p>
        </div>

        {{-- Create Form --}}
        <form action="{{ route('services.tsc.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="space-y-6 p-6">

                {{-- Service Name --}}
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                        Service Name <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        placeholder="Enter service name"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category --}}
                <div>
                    <label for="category" class="mb-2 block text-sm font-semibold text-slate-700">
                        Category <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        name="category"
                        id="category"
                        value="{{ old('category') }}"
                        placeholder="Enter service category"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('category')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Short Description --}}
                <div>
                    <label for="short_description" class="mb-2 block text-sm font-semibold text-slate-700">
                        Short Description
                        <span class="font-normal text-slate-400">(Optional)</span>
                    </label>

                    <textarea
                        name="short_description"
                        id="short_description"
                        rows="4"
                        placeholder="Briefly describe this TSC service..."
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >{{ old('short_description') }}</textarea>

                    @error('short_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Service Image --}}
                <div>
                    <label for="image" class="mb-2 block text-sm font-semibold text-slate-700">
                        Service Image
                        <span class="font-normal text-slate-400">(Optional)</span>
                    </label>

                    <input
                        type="file"
                        name="image"
                        id="image"
                        accept="image/jpeg,image/png,image/webp"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition file:mr-4 file:rounded-md file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-700 hover:file:bg-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    <div class="mt-2 space-y-1">
    <p class="text-xs font-medium text-slate-600">
        Recommended image dimensions: <span class="font-bold text-sky-700">400 × 300 pixels</span>
    </p>

    <p class="text-xs text-slate-500">
        Accepted formats: JPG, JPEG, PNG and WEBP. Maximum file size: 2MB.
    </p>
</div>

                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Service Price --}}
                <div>
                    <label for="price" class="mb-2 block text-sm font-semibold text-slate-700">
                        Service Price (KSh) <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        name="price"
                        id="price"
                        value="{{ old('price', '0.00') }}"
                        min="0"
                        step="0.01"
                        placeholder="0.00"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Form Actions --}}
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 py-5 sm:flex-row">

                <a href="{{ route('services.tsc.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-sky-100 px-6 py-3 text-sm font-semibold text-sky-800 shadow-sm transition hover:bg-sky-200 focus:outline-none focus:ring-2 focus:ring-sky-300 focus:ring-offset-2"
                >
                    <span class="material-symbols-outlined text-lg">save</span>
                    Save TSC Service
                </button>

            </div>

        </form>
    </section>
</div>
@endsection
