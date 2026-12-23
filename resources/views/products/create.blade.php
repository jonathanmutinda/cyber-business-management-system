
@extends('layouts.business-dashboard')

@section('title', 'Add Product | Skillful Computers')
@section('page-title', 'Add Product')
@section('page-subtitle', 'Register a new product in your inventory catalogue.')

@section('content')
<div class="mx-auto w-full max-w-[1440px] space-y-6">

    {{-- Back Navigation --}}
    <div class="mx-4 md:mx-6">
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-[#44474E] transition hover:text-[#102544]">
            <span class="material-symbols-outlined text-[19px]">arrow_back</span>
            Back to Products
        </a>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="mx-4 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-700 md:mx-6">
            <p class="font-semibold">Please correct the following errors:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Product Form --}}
    <form action="{{ route('products.store') }}"
          method="POST"
          class="mx-4 overflow-hidden rounded-md border border-[#C4C6CF] bg-white md:mx-6">

        @csrf

        {{-- Basic Information --}}
        <div class="border-b border-[#C4C6CF] p-5 md:p-6">

            <div class="mb-6">
                <h2 class="font-title text-lg font-semibold text-[#102544]">
                    Basic Information
                </h2>
                <p class="mt-1 text-sm text-[#75777E]">
                    Provide the product name and classification.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- Product Name --}}
                <div class="md:col-span-2">
                    <label for="name" class="mb-2 block text-sm font-semibold text-[#44474E]">
                        Product Name <span class="text-red-600">*</span>
                    </label>
                    <input id="name" name="name" type="text"
                           value="{{ old('name') }}"
                           required
                           placeholder="e.g. HP LaserJet Pro Printer"
                           class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2.5 text-sm text-[#1B1B1E] placeholder:text-[#75777E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]">
                </div>

                {{-- Category --}}
                <div>
                    <label for="category_id" class="mb-2 block text-sm font-semibold text-[#44474E]">
                        Category <span class="text-red-600">*</span>
                    </label>
                    <select id="category_id" name="category_id" required
                            class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2.5 text-sm text-[#1B1B1E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]">
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- SKU --}}
                <div>
                    <label for="sku" class="mb-2 block text-sm font-semibold text-[#44474E]">
                        SKU / Product Code
                    </label>
                    <input id="sku" name="sku" type="text"
                           value="{{ old('sku') }}"
                           placeholder="e.g. HP-LJ-001"
                           class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2.5 text-sm text-[#1B1B1E] placeholder:text-[#75777E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]">
                </div>

                {{-- Description --}}
                <div class="md:col-span-2">
                    <label for="description" class="mb-2 block text-sm font-semibold text-[#44474E]">
                        Product Description
                    </label>
                    <textarea id="description" name="description" rows="4"
                              placeholder="Describe the product..."
                              class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2.5 text-sm text-[#1B1B1E] placeholder:text-[#75777E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]">{{ old('description') }}</textarea>
                </div>

            </div>
        </div>

        {{-- Pricing and Availability --}}
        <div class="border-b border-[#C4C6CF] p-5 md:p-6">

            <div class="mb-6">
                <h2 class="font-title text-lg font-semibold text-[#102544]">
                    Pricing & Availability
                </h2>
                <p class="mt-1 text-sm text-[#75777E]">
                    Configure the product price, duration and stock levels.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- Price --}}
                <div>
                    <label for="price" class="mb-2 block text-sm font-semibold text-[#44474E]">
                        Selling Price (KSh) <span class="text-red-600">*</span>
                    </label>
                    <input id="price" name="price" type="number"
                           min="0" step="0.01"
                           value="{{ old('price') }}"
                           required
                           placeholder="0.00"
                           class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2.5 text-sm text-[#1B1B1E] placeholder:text-[#75777E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]">
                </div>

                {{-- Duration --}}
                <div>
                    <label for="duration" class="mb-2 block text-sm font-semibold text-[#44474E]">
                        Fulfilment Duration
                    </label>
                    <input id="duration" name="duration" type="text"
                           value="{{ old('duration') }}"
                           placeholder="e.g. Same Day, 2–4 Hours, Instant"
                           class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2.5 text-sm text-[#1B1B1E] placeholder:text-[#75777E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]">
                </div>

                {{-- Stock Quantity --}}
                <div>
                    <label for="stock_quantity" class="mb-2 block text-sm font-semibold text-[#44474E]">
                        Stock Quantity <span class="text-red-600">*</span>
                    </label>
                    <input id="stock_quantity" name="stock_quantity" type="number"
                           min="0"
                           value="{{ old('stock_quantity', 0) }}"
                           required
                           class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2.5 text-sm text-[#1B1B1E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]">
                </div>

                {{-- Low Stock Threshold --}}
                <div>
                    <label for="low_stock_threshold" class="mb-2 block text-sm font-semibold text-[#44474E]">
                        Low Stock Alert Level <span class="text-red-600">*</span>
                    </label>
                    <input id="low_stock_threshold" name="low_stock_threshold" type="number"
                           min="0"
                           value="{{ old('low_stock_threshold', 5) }}"
                           required
                           class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2.5 text-sm text-[#1B1B1E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]">
                </div>

                {{-- Status --}}
                <div class="md:col-span-2">
                    <label for="is_active" class="mb-2 block text-sm font-semibold text-[#44474E]">
                        Product Status <span class="text-red-600">*</span>
                    </label>
                    <select id="is_active" name="is_active" required
                            class="w-full rounded border border-[#C4C6CF] bg-white px-3 py-2.5 text-sm text-[#1B1B1E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]">
                        <option value="1" @selected(old('is_active', '1') == '1')>
                            Active
                        </option>
                        <option value="0" @selected(old('is_active') == '0')>
                            Inactive
                        </option>
                    </select>
                </div>

            </div>
        </div>

        {{-- Form Actions --}}
        <div class="flex flex-col-reverse justify-end gap-3 bg-[#F5F7FA] px-5 py-4 sm:flex-row md:px-6">

            <a href="{{ route('products.index') }}"
               class="inline-flex items-center justify-center rounded border border-[#C4C6CF] bg-white px-4 py-2 text-sm font-semibold text-[#44474E] transition hover:bg-[#F5F7FA]">
                Cancel
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded bg-[#102544] px-4 py-2 text-sm font-semibold text-white transition hover:opacity-90">
                <span class="material-symbols-outlined text-[18px]">save</span>
                Save Product
            </button>

        </div>

    </form>

</div>
@endsection
