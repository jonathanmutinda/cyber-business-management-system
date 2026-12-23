@extends('layouts.business-dashboard')

@section('title', 'Add Category')
@section('page-title', 'Add Category')
@section('page-subtitle', 'Create a new category for your products and services.')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <div class="mb-6 border-b border-gray-100 pb-5">
            <h2 class="text-lg font-semibold text-brand-navy">Category Information</h2>
            <p class="mt-1 text-sm text-gray-500">
                Enter the details below to create a category.
            </p>
        </div>

        <form method="POST" action="{{ route('categories.store') }}" class="space-y-6">
            @csrf

            {{-- Category name --}}
            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-gray-700">
                    Category Name <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="e.g. Design & Printing"
                    required
                    maxlength="255"
                    class="w-full rounded-lg border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                >

                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="mb-2 block text-sm font-medium text-gray-700">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Describe what this category covers..."
                    class="w-full rounded-lg border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Category type --}}
            <div>
                <label for="type" class="mb-2 block text-sm font-medium text-gray-700">
                    Category Type <span class="text-red-500">*</span>
                </label>

                <select
                    id="type"
                    name="type"
                    required
                    class="w-full rounded-lg border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                >
                    <option value="both" @selected(old('type', 'both') === 'both')>
                        Products & Services
                    </option>

                    <option value="product" @selected(old('type') === 'product')>
                        Products Only
                    </option>

                    <option value="service" @selected(old('type') === 'service')>
                        Services Only
                    </option>
                </select>

                @error('type')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div>
                <label for="is_active" class="mb-2 block text-sm font-medium text-gray-700">
                    Status <span class="text-red-500">*</span>
                </label>

                <select
                    id="is_active"
                    name="is_active"
                    required
                    class="w-full rounded-lg border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                >
                    <option value="1" @selected(old('is_active', '1') === '1')>
                        Active
                    </option>

                    <option value="0" @selected(old('is_active') === '0')>
                        Inactive
                    </option>
                </select>

                @error('is_active')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('categories.index') }}"
                   class="rounded-lg border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                    Cancel
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-orange px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-orange-600">
                    <span class="material-symbols-outlined text-lg">save</span>
                    Save Category
                </button>

            </div>
        </form>
    </div>

</div>
@endsection
