@extends('layouts.business-dashboard')

@section('title', 'Add Education Service | Skillful Computers')
@section('page-title', 'Add Education Service')
@section('page-subtitle', 'Add a new education service to your catalogue.')

@section('content')
<div class="mx-auto w-full max-w-[1100px] space-y-6 px-4 py-6 md:px-6">

    {{-- Breadcrumb --}}
    <div>
        <a href="{{ route('services.education.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-[#74777F] transition hover:text-[#102544]">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Back to Education Services
        </a>
    </div>

    {{-- Form Card --}}
    <section class="overflow-hidden rounded-md border border-[#C4C6CF] bg-white shadow-sm">

        {{-- Card Header --}}
        <div class="border-b border-[#C4C6CF] bg-[#F5F7FA] px-6 py-5">
            <h2 class="text-lg font-semibold text-[#102544]">
                Education Service Information
            </h2>
            <p class="mt-1 text-sm text-[#74777F]">
                Enter the details of the education service below.
            </p>
        </div>

        <form action="{{ route('services.education.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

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
                        value="{{ old('name') }}"
                        placeholder="e.g. Computer Packages Training"
                        required
                        class="w-full rounded-md border border-[#C4C6CF] bg-white px-4 py-3 text-sm text-[#1B1B1E] outline-none transition placeholder:text-[#9A9DA5] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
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
                        value="{{ old('category') }}"
                        placeholder="e.g. Computer Training"
                        required
                        class="w-full rounded-md border border-[#C4C6CF] bg-white px-4 py-3 text-sm text-[#1B1B1E] outline-none transition placeholder:text-[#9A9DA5] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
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
                        placeholder="Briefly describe this education service..."
                        class="w-full rounded-md border border-[#C4C6CF] bg-white px-4 py-3 text-sm text-[#1B1B1E] outline-none transition placeholder:text-[#9A9DA5] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                    >{{ old('short_description') }}</textarea>

                    @error('short_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                {{-- Service Image --}}
<div>
    <label for="image" class="mb-2 block text-sm font-semibold text-[#102544]">
        Service Image
    </label>

    <input
        type="file"
        name="image"
        id="image"
        accept="image/jpeg,image/png,image/webp"
        class="w-full rounded-md border border-[#C4C6CF] bg-white px-4 py-3 text-sm text-[#1B1B1E] outline-none transition focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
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
                            value="{{ old('price') }}"
                            min="0"
                            step="0.01"
                            placeholder="0.00"
                            required
                            class="w-full rounded-md border border-[#C4C6CF] bg-white py-3 pl-16 pr-4 text-sm text-[#1B1B1E] outline-none transition placeholder:text-[#9A9DA5] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                        >
                    </div>

                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Form Actions --}}
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-[#C4C6CF] bg-[#F5F7FA] px-6 py-5 sm:flex-row">

                <a href="{{ route('services.education.index') }}"
                   class="inline-flex items-center justify-center rounded-md border border-[#C4C6CF] bg-white px-5 py-2.5 text-sm font-semibold text-[#44474E] transition hover:bg-[#F1F3F7]">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-[#102544] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#19385F]"
                >
                    <span class="material-symbols-outlined text-lg">save</span>
                    Save Education Service
                </button>

            </div>
        </form>

    </section>
</div>
@endsection
