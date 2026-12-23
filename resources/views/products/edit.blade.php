
@extends('layouts.business-dashboard')

@section('title', 'Edit Product | Skillful Computers')

@section('content')
<div class="mx-auto max-w-5xl space-y-6 p-5 lg:p-8">

    {{-- Heading --}}
    <div>
        <a href="{{ route('products.index') }}"
           class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-[#102544]">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Back to Products
        </a>

        <p class="font-mono text-xs uppercase tracking-widest text-slate-500">
            Inventory Management
        </p>
        <h1 class="mt-1 text-3xl font-bold text-[#102544]">Edit Product</h1>
        <p class="mt-1 text-sm text-slate-500">
            Update the information for {{ $product->name }}.
        </p>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Please correct the following errors:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST"
          class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        @csrf
        @method('PUT')

        {{-- Basic Information --}}
        <div class="border-b border-slate-200 p-6">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-[#102544]">Basic Information</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Update the product name and classification.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div class="md:col-span-2">
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                        Product Name <span class="text-red-500">*</span>
                    </label>
                    <input id="name" name="name" type="text"
                           value="{{ old('name', $product->name) }}" required
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label for="category_id" class="mb-2 block text-sm font-semibold text-slate-700">
                        Category <span class="text-red-500">*</span>
                    </label>
                    <select id="category_id" name="category_id" required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $product->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="sku" class="mb-2 block text-sm font-semibold text-slate-700">
                        SKU / Product Code
                    </label>
                    <input id="sku" name="sku" type="text"
                           value="{{ old('sku', $product->sku) }}"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                        Product Description
                    </label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $product->description) }}</textarea>
                </div>

            </div>
        </div>

        {{-- Pricing and Availability --}}
        <div class="border-b border-slate-200 p-6">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-[#102544]">Pricing & Availability</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Update pricing, duration and stock levels.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <label for="price" class="mb-2 block text-sm font-semibold text-slate-700">
                        Selling Price (KSh) <span class="text-red-500">*</span>
                    </label>
                    <input id="price" name="price" type="number"
                           min="0" step="0.01"
                           value="{{ old('price', $product->price) }}" required
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label for="duration" class="mb-2 block text-sm font-semibold text-slate-700">
                        Fulfilment Duration
                    </label>
                    <input id="duration" name="duration" type="text"
                           value="{{ old('duration', $product->duration) }}"
                           placeholder="e.g. Same Day, 2–4 Hours, Instant"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label for="stock_quantity" class="mb-2 block text-sm font-semibold text-slate-700">
                        Stock Quantity <span class="text-red-500">*</span>
                    </label>
                    <input id="stock_quantity" name="stock_quantity" type="number"
                           min="0"
                           value="{{ old('stock_quantity', $product->stock_quantity) }}" required
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label for="low_stock_threshold" class="mb-2 block text-sm font-semibold text-slate-700">
                        Low Stock Alert Level <span class="text-red-500">*</span>
                    </label>
                    <input id="low_stock_threshold" name="low_stock_threshold" type="number"
                           min="0"
                           value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" required
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div class="md:col-span-2">
                    <label for="is_active" class="mb-2 block text-sm font-semibold text-slate-700">
                        Product Status <span class="text-red-500">*</span>
                    </label>
                    <select id="is_active" name="is_active" required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="1" @selected(old('is_active', (string) (int) $product->is_active) == '1')>Active</option>
                        <option value="0" @selected(old('is_active', (string) (int) $product->is_active) == '0')>Inactive</option>
                    </select>
                </div>

            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col-reverse justify-end gap-3 bg-slate-50 px-6 py-5 sm:flex-row">
            <a href="{{ route('products.index') }}"
               class="rounded-lg border border-slate-300 bg-white px-5 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-100">
                Cancel
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#102544] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#183b65]">
                <span class="material-symbols-outlined text-lg">save</span>
                Update Product
            </button>
        </div>

    </form>
</div>
@endsection
