
@extends('layouts.business-dashboard')

@section('title', 'Add eCitizen Service | Skillful Computers')
@section('page-title', 'Add eCitizen Service')
@section('page-subtitle', 'Register a new eCitizen service in your catalogue.')

@section('content')
<div class="mx-auto max-w-5xl space-y-6 p-5 lg:p-8">

    <a href="{{ route('services.ecitizen.index') }}"
       class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-[#102544]">
        <span class="material-symbols-outlined text-lg">arrow_back</span>
        Back to eCitizen Services
    </a>

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 p-6">
            <h2 class="text-lg font-bold text-[#102544]">eCitizen Service Information</h2>
            <p class="mt-1 text-sm text-slate-500">Enter the details of the new service below.</p>
        </div>

       <form action="{{ route('services.ecitizen.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 p-6">
            @csrf

            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Service Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                       placeholder="Enter service name"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category" class="mb-2 block text-sm font-semibold text-slate-700">Category</label>
                <input type="text" name="category" id="category" value="{{ old('category') }}"
                       placeholder="e.g. Applications, Renewals, Registrations"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                @error('category')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="short_description" class="mb-2 block text-sm font-semibold text-slate-700">
                    Short Description <span class="font-normal text-slate-400">(Optional)</span>
                </label>
                <textarea name="short_description" id="short_description" rows="4"
                          placeholder="Briefly describe this service..."
                          class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('short_description') }}</textarea>
                @error('short_description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
    <label for="image" class="mb-2 block text-sm font-medium text-slate-700">
        Service Image
    </label>

    <input
        type="file"
        name="image"
        id="image"
        accept="image/jpeg,image/png,image/webp"
        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm"
    >

    @error('image')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

            <div>
                <label for="price" class="mb-2 block text-sm font-semibold text-slate-700">Service Price (KSh)</label>
                <input type="number" name="price" id="price" value="{{ old('price', '0.00') }}"
                       min="0" step="0.01"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                @error('price')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">
                <a href="{{ route('services.ecitizen.index') }}"
                   class="rounded-lg border border-slate-300 px-6 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit"
                        class="rounded-lg bg-[#102544] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#183b68]">
                    Save eCitizen Service
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
