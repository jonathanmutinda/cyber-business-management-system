@extends('layouts.business-dashboard')

@section('title', 'Category Management')
@section('page-title', 'Categories')
@section('page-subtitle', 'Organize product and service categories across your business.')

@section('content')
<div class="w-full max-w-[1440px] mx-auto">

    {{-- Category Management Panel --}}
    <section class="flex flex-col gap-6 rounded-md border border-[#C4C6CF] bg-white p-6">

        {{-- Search and Add Category --}}
        <div class="flex flex-wrap items-center justify-between gap-4">

            <form action="{{ route('categories.index') }}" method="GET"
                  class="relative flex-1 min-w-[240px] max-w-md">

                <label for="categorySearch" class="sr-only">Search category</label>

                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[19px] text-[#44474E] pointer-events-none">
                    search
                </span>

                <input
                    id="categorySearch"
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search category..."
                    class="w-full pl-10 pr-3 py-2 rounded border border-[#C4C6CF] bg-white text-sm text-[#1B1B1E] placeholder:text-[#75777E] focus:border-[#102544] focus:ring-1 focus:ring-[#102544]"
                >
            </form>

            @if(auth()->user()->isAdmin())
                <a href="{{ route('categories.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-[#102544] text-white text-sm font-semibold transition hover:opacity-90">

                    <span class="material-symbols-outlined text-[18px]">add</span>
                    Add Category
                </a>
            @endif

        </div>

        {{-- Category Cards --}}
        @if($categories->count())

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                @foreach($categories as $category)

                    <article class="flex flex-col justify-between gap-4 rounded-md border border-[#C4C6CF] bg-[#F5F7FA] p-4 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">

                        {{-- Category Information --}}
                        <div>
                            <span class="font-label text-label-sm uppercase text-[#44474E]">
                                Category
                            </span>

                           <h2 class="mt-1 font-title text-title-md text-[#102544]">
                                {{ $category->name }}
                            </h2>
                        </div>

                       {{-- Category Actions --}}
<div class="pt-3 border-t border-[#C4C6CF] flex items-center justify-between gap-2">

    {{-- View --}}
    <a href="{{ route('categories.show', $category) }}"
       class="inline-flex items-center gap-1 text-sm font-semibold text-[#102544] transition hover:underline">
        <span class="material-symbols-outlined text-[17px]">visibility</span>
        View
    </a>

    @if(auth()->user()->isAdmin())

        {{-- Edit --}}
        <a href="{{ route('categories.edit', $category) }}"
           class="inline-flex items-center gap-1 text-sm font-semibold text-[#102544] transition hover:underline">
            <span class="material-symbols-outlined text-[17px]">edit</span>
            Edit
        </a>

        {{-- Delete --}}
        <form action="{{ route('categories.destroy', $category) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this category?')">
            @csrf
            @method('DELETE')

            <button type="submit"
                    class="inline-flex items-center gap-1 text-sm font-semibold text-[#BA1A1A] transition hover:underline">
                <span class="material-symbols-outlined text-[17px]">delete</span>
                Delete
            </button>
        </form>

    @endif

</div>

                    </article>

                @endforeach

            </div>

            {{-- Pagination --}}
            <div class="border-t border-[#C4C6CF] pt-4">
                {{ $categories->links() }}
            </div>

        @else

            {{-- Empty State --}}
            <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-[#C4C6CF] bg-[#F5F7FA] px-5 py-12 text-center">

                <span class="material-symbols-outlined text-4xl text-[#75777E]">
                    category
                </span>

                <h2 class="mt-3 text-base font-semibold text-[#102544]">
                    No categories found
                </h2>

                <p class="mt-1 text-sm text-[#44474E]">
                    @if(request('search'))
                        No categories match "{{ request('search') }}".
                    @else
                        Start by adding your first product or service category.
                    @endif
                </p>

                @if(auth()->user()->isAdmin() && !request('search'))
                    <a href="{{ route('categories.create') }}"
                       class="mt-4 inline-flex items-center gap-2 rounded-lg bg-[#102544] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">

                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Add Category
                    </a>
                @endif

            </div>

        @endif

    </section>
</div>
@endsection
