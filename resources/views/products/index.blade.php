
@extends('layouts.business-dashboard')

@section('title', 'Products & Inventory')
@section('page-title', 'Products & Inventory')
@section('page-subtitle', 'Manage your products, pricing, and stock levels.')

@section('content')
<div class="mx-auto w-full max-w-[1440px] space-y-6">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mx-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 md:mx-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search and Add Product Row --}}
    <div class="mx-4 mt-6 flex flex-wrap items-center justify-between gap-4 md:mx-6">

        {{-- Search Bar --}}
        <form action="{{ route('products.index') }}"
              method="GET"
              class="relative min-w-[240px] max-w-md flex-1">

            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[19px] text-[#44474E]">
                search
            </span>

            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search products by item name or category..."
                class="w-full rounded border border-[#C4C6CF] bg-white py-2 pl-10 pr-3 text-sm text-[#1B1B1E] placeholder:text-[#75777E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
            >
        </form>

        {{-- Add Product --}}
        @if(auth()->user()->isAdmin())
            <a href="{{ route('products.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded bg-[#102544] px-4 py-2 text-sm font-semibold text-white transition hover:opacity-90">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Add Product
            </a>
        @endif

    </div>


    {{-- Summary Cards --}}
    <div class="mx-4 grid grid-cols-1 gap-4 md:mx-6 md:grid-cols-3">

        {{-- Total Products --}}
        <div class="flex flex-col gap-4 rounded-md border border-[#C4C6CF] bg-[#F5F7FA] p-4 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">

            <div class="flex items-start justify-between gap-3">
                <span class="font-label text-label-sm uppercase text-[#44474E]">
                    Total Products
                </span>

                <span class="material-symbols-outlined text-[24px] text-[#102544]">
                    inventory_2
                </span>
            </div>

            <div class="font-title text-title-md text-[#102544]">
                {{ number_format($totalProducts) }}
            </div>

            <div class="border-t border-[#C4C6CF] pt-3 text-sm text-[#44474E]">
                Products in catalogue
            </div>
        </div>


        {{-- Active Products --}}
        <div class="flex flex-col gap-4 rounded-md border border-[#C4C6CF] bg-[#F5F7FA] p-4 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">

            <div class="flex items-start justify-between gap-3">
                <span class="font-label text-label-sm uppercase text-green-700">
                    Active Products
                </span>

                <span class="material-symbols-outlined text-[24px] text-green-600">
                    check_circle
                </span>
            </div>

            <div class="font-title text-title-md text-green-700">
                {{ number_format($activeProducts) }}
            </div>

            <div class="border-t border-[#C4C6CF] pt-3 text-sm text-green-700">
                Currently available
            </div>
        </div>


        {{-- Inactive Products --}}
        <div class="flex flex-col gap-4 rounded-md border border-[#C4C6CF] bg-[#F5F7FA] p-4 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">

            <div class="flex items-start justify-between gap-3">
                <span class="font-label text-label-sm uppercase text-red-700">
                    Inactive Products
                </span>

                <span class="material-symbols-outlined text-[24px] text-red-600">
                    block
                </span>
            </div>

            <div class="font-title text-title-md text-red-700">
                {{ number_format($inactiveProducts) }}
            </div>

            <div class="border-t border-[#C4C6CF] pt-3 text-sm text-red-700">
                Currently unavailable
            </div>
        </div>

    </div>


    {{-- Products Table --}}
    <section class="mx-4 overflow-hidden rounded-md border border-[#C4C6CF] bg-white md:mx-6">

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] border-collapse text-left">

                <thead class="bg-[#F5F7FA]">
                    <tr class="border-b border-[#C4C6CF]">

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-[#44474E]">
                            Item Name
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-[#44474E]">
                            Category
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-[#44474E]">
                            Price
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-[#44474E]">
                            Duration
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-[#44474E]">
                            Created On
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-[#44474E]">
                            Action
                        </th>

                    </tr>
                </thead>


                <tbody class="divide-y divide-[#E1E2E8]">

                    @forelse($products as $product)

                        <tr class="transition hover:bg-[#F8F9FC]">

                            {{-- Item Name --}}
                            <td class="px-5 py-4">
                                <div class="text-sm font-semibold text-[#102544]">
                                    {{ $product->name }}
                                </div>

                                @if($product->sku)
                                    <div class="mt-1 text-xs text-[#75777E]">
                                        SKU: {{ $product->sku }}
                                    </div>
                                @endif
                            </td>


                            {{-- Category --}}
                            <td class="px-5 py-4 text-sm text-[#44474E]">
                                {{ $product->category?->name ?? 'Uncategorised' }}
                            </td>


                            {{-- Price --}}
                            <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-[#102544]">
                                KSh {{ number_format((float) $product->price, 2) }}
                            </td>


                            {{-- Duration --}}
                            <td class="px-5 py-4 text-sm text-[#44474E]">
                                {{ $product->duration ?: '—' }}
                            </td>


                            {{-- Created On --}}
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-[#44474E]">
                                {{ $product->created_at?->format('d M Y, h:i A') ?? '—' }}
                            </td>


                            {{-- Actions --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-3">

                                    {{-- View --}}
                                    <a href="{{ route('products.show', $product) }}"
                                       class="inline-flex items-center gap-1 text-sm font-semibold text-[#102544] transition hover:text-[#F07828]">
                                        <span class="material-symbols-outlined text-[18px]">
                                            visibility
                                        </span>
                                        View
                                    </a>

                                    {{-- Admin Actions --}}
                                    @if(auth()->user()->isAdmin())

                                        <a href="{{ route('products.edit', $product) }}"
                                           class="inline-flex items-center gap-1 text-sm font-semibold text-[#102544] transition hover:text-[#F07828]">
                                            <span class="material-symbols-outlined text-[18px]">
                                                edit
                                            </span>
                                            Edit
                                        </a>

                                        <form action="{{ route('products.destroy', $product) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this product?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 text-sm font-semibold text-red-600 transition hover:text-red-800">
                                                <span class="material-symbols-outlined text-[18px]">
                                                    delete
                                                </span>
                                                Delete
                                            </button>

                                        </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">

                                <div class="flex flex-col items-center gap-2">

                                    <span class="material-symbols-outlined text-4xl text-[#A0A2AA]">
                                        inventory_2
                                    </span>

                                    <p class="text-sm font-semibold text-[#44474E]">
                                        No products found
                                    </p>

                                    <p class="text-xs text-[#75777E]">
                                        Products you add will appear here.
                                    </p>

                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('products.create') }}"
                                           class="mt-2 text-sm font-semibold text-[#102544] hover:underline">
                                            Add your first product
                                        </a>
                                    @endif

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>


        {{-- Pagination --}}
        @if($products->hasPages())

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#C4C6CF] px-5 py-4">

                <p class="text-sm text-[#75777E]">
                    Showing
                    <span class="font-semibold text-[#102544]">
                        {{ $products->firstItem() }}
                    </span>
                    to
                    <span class="font-semibold text-[#102544]">
                        {{ $products->lastItem() }}
                    </span>
                    of
                    <span class="font-semibold text-[#102544]">
                        {{ $products->total() }}
                    </span>
                    products
                </p>

                <div>
                    {{ $products->withQueryString()->links() }}
                </div>

            </div>

        @endif

    </section>

</div>
@endsection
