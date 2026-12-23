
@extends('layouts.business-dashboard')

@section('title', 'Online Inquiries')

@section('content')

<div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">

    {{-- PAGE HEADER --}}
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-800">
            Online Inquiries
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            View and manage customer inquiries submitted through the website.
        </p>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- SEARCH SECTION --}}
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">

        <form action="{{ route('online-inquiries.index') }}" method="GET"
              class="flex flex-col gap-3 sm:flex-row">

            <div class="relative flex-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-xl text-slate-400">
                    search
                </span>

                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search by customer name or phone number..."
                    class="w-full rounded-lg border border-slate-300 py-3 pl-11 pr-4 text-sm focus:border-sky-500 focus:ring-sky-500"
                >
            </div>

            <div class="flex gap-2">

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-sky-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-800">
                    <span class="material-symbols-outlined text-lg">search</span>
                    Search
                </button>

                @if($search)
                    <a href="{{ route('online-inquiries.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Clear
                    </a>
                @endif

            </div>
        </form>

    </div>

    {{-- INQUIRIES TABLE --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="font-semibold text-slate-800">
                    Inquiry Records
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Customer requests received through the online inquiry form.
                </p>
            </div>

            <span class="text-sm font-medium text-slate-500">
                {{ $inquiries->total() }} {{ Str::plural('inquiry', $inquiries->total()) }}
            </span>

        </div>

        <div class="overflow-x-auto">
    <table class="w-full table-auto text-left text-sm">
        <thead>
            <tr class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-600">
                <th class="whitespace-nowrap px-2 py-3">#</th>
                <th class="min-w-[180px] px-3 py-3">Customer Name</th>
                <th class="whitespace-nowrap px-2 py-3">Phone</th>
                <th class="min-w-[200px] px-3 py-3">Email</th>
                <th class="whitespace-nowrap px-2 py-3">Category</th>
                <th class="whitespace-nowrap px-2 py-3">Item/Service</th>
                <th class="whitespace-nowrap px-2 py-3">Qty</th>
                <th class="whitespace-nowrap px-2 py-3">Delivery</th>
                <th class="whitespace-nowrap px-2 py-3">Required Date</th>
                <th class="whitespace-nowrap px-2 py-3">Actions</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
            @forelse ($inquiries as $inquiry)
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-2 py-3">
                        {{ $inquiries->firstItem() + $loop->index }}
                    </td>

                    <td class="px-3 py-3 font-medium text-gray-900">
                        {{ $inquiry->full_name }}
                    </td>

                    <td class="whitespace-nowrap px-2 py-3">
                        {{ $inquiry->phone_number }}
                    </td>

                    <td class="px-3 py-3">
                        {{ $inquiry->email ?: '—' }}
                    </td>

                    <td class="whitespace-nowrap px-2 py-3">
                        {{ $inquiry->category }}
                    </td>

                    <td class="whitespace-nowrap px-2 py-3">
                        {{ $inquiry->item_service }}
                    </td>

                    <td class="whitespace-nowrap px-2 py-3">
                        {{ $inquiry->quantity }}
                    </td>

                    <td class="whitespace-nowrap px-2 py-3">
                        {{ $inquiry->delivery_method ?: '—' }}
                    </td>

                    <td class="whitespace-nowrap px-2 py-3">
                        {{ $inquiry->required_date?->format('d M Y') ?? '—' }}
                    </td>

                    <td class="whitespace-nowrap px-2 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('online-inquiries.show', $inquiry) }}"
                               class="text-blue-600 hover:text-blue-800">
                                View
                            </a>

                            <a href="{{ route('online-inquiries.edit', $inquiry) }}"
                               class="text-indigo-600 hover:text-indigo-800">
                                Edit
                            </a>

                            @if(auth()->user()->isAdmin())
                                <form action="{{ route('online-inquiries.destroy', $inquiry) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this inquiry?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800">
                                        Delete
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="px-4 py-8 text-center text-gray-500">
                        No online inquiries found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
        {{-- PAGINATION --}}
        @if($inquiries->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $inquiries->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
