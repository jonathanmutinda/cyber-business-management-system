@extends('layouts.business-dashboard')

@section('title', $category->name)
@section('page-title', 'Category Details')
@section('page-subtitle', 'View information about this category.')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    {{-- Category information --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">

            <div class="flex items-start gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-brand-orange">
                    <span class="material-symbols-outlined text-3xl">category</span>
                </div>

                <div>
                    <h2 class="text-2xl font-bold text-brand-navy">
                        {{ $category->name }}
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Category #{{ $category->id }}
                    </p>
                </div>
            </div>

            <span class="w-fit rounded-full px-4 py-2 text-xs font-semibold
                {{ $category->is_active
                    ? 'bg-green-50 text-green-700'
                    : 'bg-gray-100 text-gray-600' }}">
                {{ $category->is_active ? 'Active' : 'Inactive' }}
            </span>

        </div>

        <div class="mt-8 grid grid-cols-1 gap-6 border-t border-gray-100 pt-6 sm:grid-cols-2">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                    Category Name
                </p>
                <p class="mt-2 font-medium text-gray-800">
                    {{ $category->name }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                    Category Type
                </p>
                <p class="mt-2 font-medium capitalize text-gray-800">
                    {{ $category->type === 'both' ? 'Products & Services' : $category->type }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                    Description
                </p>
                <p class="mt-2 leading-7 text-gray-600">
                    {{ $category->description ?: 'No description provided.' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                    Created On
                </p>
                <p class="mt-2 text-sm text-gray-700">
                    {{ $category->created_at->format('d M Y, h:i A') }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                    Last Updated
                </p>
                <p class="mt-2 text-sm text-gray-700">
                    {{ $category->updated_at->format('d M Y, h:i A') }}
                </p>
            </div>

        </div>

        {{-- Actions --}}
        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:items-center sm:justify-between">

            <a href="{{ route('categories.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                <span class="material-symbols-outlined text-lg">arrow_back</span>
                Back to Categories
            </a>

            @if(auth()->user()->isAdmin())
                <div class="flex flex-col gap-3 sm:flex-row">

                    <a href="{{ route('categories.edit', $category) }}"
                       class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                        <span class="material-symbols-outlined text-lg">edit</span>
                        Edit Category
                    </a>

                    <form method="POST"
                          action="{{ route('categories.destroy', $category) }}"
                          onsubmit="return confirm('Are you sure you want to delete this category? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-red-200 px-5 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                            <span class="material-symbols-outlined text-lg">delete</span>
                            Delete Category
                        </button>
                    </form>

                </div>
            @endif

        </div>

    </div>
</div>
@endsection
