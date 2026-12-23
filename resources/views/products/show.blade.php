
@extends('layouts.business-dashboard')

@section('title', $product->name . ' | Skillful Computers')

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
            Product Catalogue
        </p>

        <div class="mt-2 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-3xl font-bold text-[#102544]">{{ $product->name }}</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Product details and availability information.
                </p>
            </div>

            @if(auth()->user()->isAdmin())
                <a href="{{ route('products.edit', $product) }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#102544] px-5 py-3 text-sm font-semibold text-white hover:bg-[#183b65]">
                    <span class="material-symbols-outlined text-lg">edit</span>
                    Edit Product
                </a>
            @endif
        </div>
    </div>

    {{-- Product Details --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-4 border-b border-slate-200 bg-slate-50 p-6 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Product Information
                </p>
                <p class="mt-2 font-mono text-sm text-slate-500">
                    Product ID: #{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}
                </p>
            </div>

            @if($product->is_active)
                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-green-100 px-3 py-1.5 text-xs font-semibold text-green-700">
                    <span class="h-2 w-2 rounded-full bg-green-500"></span>
                    Active
                </span>
            @else
                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">
                    <span class="h-2 w-2 rounded-full bg-red-500"></span>
                    Inactive
                </span>
            @endif
        </div>

        <div class="grid grid-cols-1 gap-8 p-6 md:grid-cols-2">

            <div class="space-y-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Product Name</p>
                    <p class="mt-2 text-lg font-semibold text-[#102544]">{{ $product->name }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Category</p>
                    <p class="mt-2 text-sm font-medium text-slate-700">{{ $product->category->name }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">SKU / Product Code</p>
                    <p class="mt-2 font-mono text-sm text-slate-700">{{ $product->sku ?: 'Not assigned' }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Description</p>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $product->description ?: 'No description provided.' }}</p>
                </div>
            </div>

            <div class="space-y-6">

                <div class="rounded-xl bg-blue-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Selling Price</p>
                    <p class="mt-2 text-3xl font-bold text-[#102544]">
                        KSh {{ number_format($product->price, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Fulfilment Duration</p>
                    <p class="mt-2 text-sm font-medium text-slate-700">{{ $product->duration ?: 'Not specified' }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Stock Quantity</p>
                    <p class="mt-2 text-sm font-medium text-slate-700">{{ number_format($product->stock_quantity) }} units</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Low Stock Alert Level</p>
                    <p class="mt-2 text-sm font-medium text-slate-700">{{ number_format($product->low_stock_threshold) }} units</p>
                </div>

            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 border-t border-slate-200 bg-slate-50 p-6 sm:grid-cols-2">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Date Created</p>
                <p class="mt-2 font-mono text-sm text-slate-600">
                    {{ $product->created_at->format('d M Y, h:i A') }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Last Updated</p>
                <p class="mt-2 font-mono text-sm text-slate-600">
                    {{ $product->updated_at->format('d M Y, h:i A') }}
                </p>
            </div>
        </div>

    </div>

    <div>
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Return to Products
        </a>
    </div>

</div>
@endsection
