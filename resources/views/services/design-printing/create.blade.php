
@extends('layouts.business-dashboard')

@section('title', 'Add Service | Skillful Computers')
@section('page-title', 'Add Design & Printing Service')
@section('page-subtitle', 'Register a new creative design or printing service.')

@section('content')
<div class="w-full max-w-5xl mx-auto">

    <section class="rounded-md border border-[#C4C6CF] bg-white p-6">

        {{-- Header --}}
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="font-title text-title-lg text-[#102544]">
                    Service Information
                </h2>
                <p class="mt-1 text-sm text-[#44474E]">
                    Enter the details of the service you want to offer.
                </p>
            </div>

            <a href="{{ route('services.design-printing.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-[#102544] hover:underline">

                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                Back
            </a>
        </div>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="mb-6 rounded-md border border-red-200 bg-red-50 p-4">
                <p class="font-semibold text-sm text-red-700">
                    Please correct the following errors:
                </p>

                <ul class="mt-2 list-disc pl-5 text-sm text-red-600">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('services.design-printing.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">

            @csrf

            {{-- Basic Information --}}
            <div class="space-y-4">

                <h3 class="border-b border-[#C4C6CF] pb-2 text-sm font-bold uppercase tracking-wide text-[#44474E]">
                    Basic Information
                </h3>

                <div>
                    <label for="name" class="mb-1 block text-sm font-semibold text-[#102544]">
                        Service Name <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="e.g. Business Cards"
                        required
                        class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2 text-sm text-[#1B1B1E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                    >
                </div>

                <div>
                    <label for="category" class="mb-1 block text-sm font-semibold text-[#102544]">
                        Service Group <span class="text-red-600">*</span>
                    </label>

                    <select
                        id="category"
                        name="category"
                        required
                        class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2 text-sm text-[#1B1B1E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                    >
                        <option value="">Select service group</option>
                        <option value="Graphic Design" @selected(old('category') === 'Graphic Design')>Graphic Design</option>
                        <option value="Digital Printing" @selected(old('category') === 'Digital Printing')>Digital Printing</option>
                        <option value="Photocopying & Scanning" @selected(old('category') === 'Photocopying & Scanning')>Photocopying & Scanning</option>
                        <option value="Binding & Finishing" @selected(old('category') === 'Binding & Finishing')>Binding & Finishing</option>
                        <option value="Large Format Printing" @selected(old('category') === 'Large Format Printing')>Large Format Printing</option>
                        <option value="Custom Printing" @selected(old('category') === 'Custom Printing')>Custom Printing</option>
                    </select>
                </div>

                <div>
                    <label for="description" class="mb-1 block text-sm font-semibold text-[#102544]">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Describe the service..."
                        class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2 text-sm text-[#1B1B1E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                    >{{ old('description') }}</textarea>
                </div>

                <div>
                    <label for="image" class="mb-1 block text-sm font-semibold text-[#102544]">
                        Service Image
                    </label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/*"
                        class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2 text-sm text-[#1B1B1E]"
                    >

                    <p class="mt-1 text-xs text-[#75777E]">
                        Upload an image representing this service.
                    </p>
                </div>

            </div>

            {{-- Pricing Information --}}
            <div class="space-y-4">

                <h3 class="border-b border-[#C4C6CF] pb-2 text-sm font-bold uppercase tracking-wide text-[#44474E]">
                    Pricing Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label for="pricing_type" class="mb-1 block text-sm font-semibold text-[#102544]">
                            Pricing Method <span class="text-red-600">*</span>
                        </label>

                        <select
                            id="pricing_type"
                            name="pricing_type"
                            required
                            class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2 text-sm text-[#1B1B1E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                        >
                            <option value="fixed" @selected(old('pricing_type', 'fixed') === 'fixed')>Fixed Price</option>
                            <option value="per_page" @selected(old('pricing_type') === 'per_page')>Per Page</option>
                            <option value="per_copy" @selected(old('pricing_type') === 'per_copy')>Per Copy</option>
                            <option value="per_unit" @selected(old('pricing_type') === 'per_unit')>Per Unit</option>
                            <option value="per_sqm" @selected(old('pricing_type') === 'per_sqm')>Per Square Metre</option>
                            <option value="quotation" @selected(old('pricing_type') === 'quotation')>Quotation</option>
                        </select>
                    </div>

                    <div>
                        <label for="price" class="mb-1 block text-sm font-semibold text-[#102544]">
                            Price (KES)
                        </label>

                        <input
                            type="number"
                            id="price"
                            name="price"
                            value="{{ old('price') }}"
                            min="0"
                            step="0.01"
                            placeholder="e.g. 500.00"
                            class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2 text-sm text-[#1B1B1E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                        >
                    </div>

                    <div>
                        <label for="minimum_quantity" class="mb-1 block text-sm font-semibold text-[#102544]">
                            Minimum Quantity <span class="text-red-600">*</span>
                        </label>

                        <input
                            type="number"
                            id="minimum_quantity"
                            name="minimum_quantity"
                            value="{{ old('minimum_quantity', 1) }}"
                            min="1"
                            required
                            class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2 text-sm text-[#1B1B1E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                        >
                    </div>

                    <div>
                        <label for="turnaround_time" class="mb-1 block text-sm font-semibold text-[#102544]">
                            Estimated Turnaround
                        </label>

                        <input
                            type="text"
                            id="turnaround_time"
                            name="turnaround_time"
                            value="{{ old('turnaround_time') }}"
                            placeholder="e.g. 1–2 working days"
                            class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2 text-sm text-[#1B1B1E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                        >
                    </div>

                </div>

            </div>

            {{-- Availability --}}
            <div class="space-y-3">

                <h3 class="border-b border-[#C4C6CF] pb-2 text-sm font-bold uppercase tracking-wide text-[#44474E]">
                    Availability
                </h3>

                <label class="flex items-center gap-3 text-sm font-medium text-[#102544]">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(old('is_active', '1') == '1')
                        class="h-4 w-4 rounded border-[#C4C6CF] text-[#102544] focus:ring-[#102544]"
                    >
                    Make this service available
                </label>

            </div>

            {{-- Form Actions --}}
            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-[#C4C6CF] pt-5">

                <a href="{{ route('services.design-printing.index') }}"
                   class="rounded border border-[#C4C6CF] px-5 py-2 text-sm font-semibold text-[#44474E] transition hover:bg-[#F5F7FA]">
                    Cancel
                </a>

                <button type="submit"
                        class="inline-flex items-center gap-2 rounded bg-[#102544] px-5 py-2 text-sm font-semibold text-white transition hover:opacity-90">

                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Save Service
                </button>

            </div>

        </form>

    </section>
</div>
@endsection
