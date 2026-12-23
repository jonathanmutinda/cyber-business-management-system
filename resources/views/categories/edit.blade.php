
@extends('layouts.business-dashboard')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')
@section('page-subtitle', 'Update the information and settings for this category.')

@section('content')
<div class="mx-auto max-w-3xl">

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <div class="mb-6 border-b border-gray-100 pb-5">
            <h2 class="text-lg font-semibold text-brand-navy">Category Information</h2>
            <p class="mt-1 text-sm text-gray-500">
                Editing: {{ $category->name }}
            </p>
        </div>

        <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-gray-700">
                    Category Name <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    required
                    maxlength="255"
                    class="w-full rounded-lg border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                >

                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-medium text-gray-700">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="w-full rounded-lg border-gray-300 px-4 py-3 text-sm focus:border-brand-navy focus:ring-brand-navy"
                >{{ old('description', $category->description) }}</textarea>

                @error('description')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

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
                    <option value="both" @selected(old('type', $category->type) === 'both')>
                        Products & Services
                    </option>
                    <option value="product" @selected(old('type', $category->type) === 'product')>
                        Products Only
                    </option>
                    <option value="service" @selected(old('type', $category->type) === 'service')>
                        Services Only
                    </option>
                </select>

                @error('type')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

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
                    <option value="1" @selected((string) old('is_active', (int) $category->is_active) === '1')>
                        Active
                    </option>
                    <option value="0" @selected((string) old('is_active', (int) $category->is_active) === '0')>
                        Inactive
                    </option>
                </select>

                @error('is_active')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('categories.show', $category) }}"
                   class="rounded-lg border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-600 hover:bg-gray-50">
                    Cancel
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-orange px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-orange-600">
                    <span class="material-symbols-outlined text-lg">save</span>
                    Update Category
                </button>

            </div>
        </form>
    </div>
</div>
@endsection
