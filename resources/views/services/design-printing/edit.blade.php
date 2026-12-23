@extends('layouts.business-dashboard')

@section('title', 'Edit Service | Skillful Computers')
@section('page-title', 'Edit Design & Printing Service')
@section('page-subtitle', 'Update the service information, pricing and availability.')

@section('content')
<div class="mx-auto w-full max-w-5xl space-y-6 p-5 lg:p-8">

    {{-- Header --}}
    <div>
        <a href="{{ route('services.design-printing.show', $service) }}"
           class="mb-3 inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-[#102544]">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Back to Service Details
        </a>

        <h2 class="text-2xl font-bold text-[#102544]">Edit Service</h2>
        <p class="mt-1 text-sm text-slate-500">Update {{ $service->name }}.</p>
    </div>

    {{-- Form --}}
    <form action="{{ route('services.design-printing.update', $service) }}"
          method="POST"
          enctype="multipart/form-data"
          class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        @csrf
        @method('PUT')

        <div class="space-y-8 p-6">

            {{-- Basic Information --}}
            <section>
                <div class="mb-5 border-b border-slate-100 pb-3">
                    <h3 class="text-lg font-bold text-[#102544]">Basic Information</h3>
                    <p class="mt-1 text-sm text-slate-500">Update the service name and description.</p>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Service Name *</label>
                        <input type="text" id="name" name="name"
                               value="{{ old('name', $service->name) }}" required
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500">
                        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="category" class="mb-2 block text-sm font-semibold text-slate-700">Category *</label>
                        <select id="category" name="category" required
                                class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500">
                            @foreach([
                                'Graphic Design',
                                'Digital Printing',
                                'Photocopying & Scanning',
                                'Binding & Finishing',
                                'Large Format Printing',
                                'Custom Printing'
                            ] as $category)
                                <option value="{{ $category }}"
                                    @selected(old('category', $service->category) === $category)>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                        @error('category') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Description</label>
                        <textarea id="description" name="description" rows="4"
                                  class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500">{{ old('description', $service->description) }}</textarea>
                        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                </div>
            </section>

            {{-- Image --}}
            <section>
                <div class="mb-5 border-b border-slate-100 pb-3">
                    <h3 class="text-lg font-bold text-[#102544]">Service Image</h3>
                    <p class="mt-1 text-sm text-slate-500">Upload a new image only if you want to replace the current one.</p>
                </div>

                @if($service->image)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $service->image) }}"
                             alt="{{ $service->name }}"
                             class="h-40 w-64 rounded-lg border border-slate-200 object-cover">
                        <p class="mt-2 text-xs text-slate-500">Current service image</p>
                    </div>
                @endif

                <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.webp"
                       class="block w-full rounded-lg border border-slate-300 text-sm text-slate-600 file:mr-4 file:border-0 file:bg-slate-100 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-slate-700 hover:file:bg-slate-200">
                <p class="mt-1 text-xs text-slate-500">Accepted formats: JPG, JPEG, PNG and WEBP. Maximum size: 2MB.</p>
                @error('image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </section>

            {{-- Pricing --}}
            <section>
                <div class="mb-5 border-b border-slate-100 pb-3">
                    <h3 class="text-lg font-bold text-[#102544]">Pricing Information</h3>
                    <p class="mt-1 text-sm text-slate-500">Configure how this service is priced.</p>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div>
                        <label for="pricing_type" class="mb-2 block text-sm font-semibold text-slate-700">Pricing Type *</label>
                        <select id="pricing_type" name="pricing_type" required
                                class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500">
                            @foreach([
                                'fixed' => 'Fixed Price',
                                'per_page' => 'Per Page',
                                'per_copy' => 'Per Copy',
                                'per_unit' => 'Per Unit',
                                'per_sqm' => 'Per Square Metre',
                                'quotation' => 'Quotation'
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('pricing_type', $service->pricing_type) === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('pricing_type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="price" class="mb-2 block text-sm font-semibold text-slate-700">Price (KSh)</label>
                        <input type="number" id="price" name="price" step="0.01" min="0"
                               value="{{ old('price', $service->price) }}"
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500">
                        <p class="mt-1 text-xs text-slate-500">Leave blank when pricing type is quotation.</p>
                        @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="minimum_quantity" class="mb-2 block text-sm font-semibold text-slate-700">Minimum Quantity *</label>
                        <input type="number" id="minimum_quantity" name="minimum_quantity" min="1" required
                               value="{{ old('minimum_quantity', $service->minimum_quantity) }}"
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500">
                        @error('minimum_quantity') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="turnaround_time" class="mb-2 block text-sm font-semibold text-slate-700">Turnaround Time</label>
                        <input type="text" id="turnaround_time" name="turnaround_time"
                               value="{{ old('turnaround_time', $service->turnaround_time) }}"
                               placeholder="e.g. Same day, 2-3 working days"
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-sky-500">
                        @error('turnaround_time') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                </div>
            </section>

            {{-- Availability --}}
            <section>
                <div class="mb-4 border-b border-slate-100 pb-3">
                    <h3 class="text-lg font-bold text-[#102544]">Availability</h3>
                    <p class="mt-1 text-sm text-slate-500">Choose whether customers can access this service.</p>
                </div>

                <label class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1"
                           @checked(old('is_active', $service->is_active))
                           class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                    <span class="text-sm font-medium text-slate-700">Service is active and available</span>
                </label>
            </section>

        </div>

        {{-- Actions --}}
        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 py-5 sm:flex-row">
            <a href="{{ route('services.design-printing.show', $service) }}"
               class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                Cancel
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#102544] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#18385f]">
                <span class="material-symbols-outlined text-lg">save</span>
                Update Service
            </button>
        </div>
    </form>
</div>
@endsection