
@extends('layouts.business-dashboard')

@section('title', 'Document Centre')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Document Centre
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Manage official forms and downloadable resources displayed on your public homepage.
            </p>
        </div>

        <a href="{{ route('admin.documents.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-sky-600 text-white text-sm font-semibold hover:bg-sky-700 transition shadow-sm">
            <span class="material-symbols-outlined text-lg">add</span>
            Add Document
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold mb-1">Please correct the following errors:</p>
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Documents Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900">
                Published Resources
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ $documents->total() }} document(s) registered.
            </p>
        </div>

        @if($documents->count())

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Document</th>
                            <th class="px-6 py-4">Source</th>
                            <th class="px-6 py-4">Order</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach($documents as $document)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-6 py-5">
                                    <div class="font-semibold text-gray-900">
                                        {{ $document->title }}
                                    </div>

                                    <div class="text-gray-500 text-xs mt-1 max-w-md">
                                        {{ \Illuminate\Support\Str::limit($document->description, 100) }}
                                    </div>

                                    @if($document->category)
                                        <span class="inline-block mt-2 text-xs bg-sky-50 text-sky-700 px-2 py-1 rounded-md">
                                            {{ $document->category }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-5">
                                    <div class="text-gray-800 font-medium">
                                        {{ $document->source_name ?: 'Not specified' }}
                                    </div>

                                    <a href="{{ $document->source_url }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="text-xs text-sky-600 hover:text-sky-800 break-all">
                                        Open source
                                    </a>
                                </td>

                                <td class="px-6 py-5 text-gray-700">
                                    {{ $document->display_order }}
                                </td>

                                <td class="px-6 py-5">
                                    @if($document->is_active)
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-5">
                                    <div class="flex items-center justify-end gap-2">

                                        <a href="{{ route('admin.documents.edit', $document) }}"
                                           class="px-3 py-2 rounded-lg text-xs font-semibold text-sky-700 bg-sky-50 hover:bg-sky-100 transition">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.documents.toggle-status', $document) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="px-3 py-2 rounded-lg text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 transition">
                                                {{ $document->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.documents.destroy', $document) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this document? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="px-3 py-2 rounded-lg text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 transition">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-6 py-5 border-t border-gray-100">
                {{ $documents->links() }}
            </div>

        @else

            <div class="px-6 py-16 text-center">
                <span class="material-symbols-outlined text-5xl text-gray-300">
                    description
                </span>

                <h3 class="mt-4 text-lg font-semibold text-gray-800">
                    No documents added yet
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Add your first document to start building the public Document Centre.
                </p>

                <a href="{{ route('admin.documents.create') }}"
                   class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-xl bg-sky-600 text-white text-sm font-semibold hover:bg-sky-700 transition">
                    <span class="material-symbols-outlined text-lg">add</span>
                    Add Your First Document
                </a>
            </div>

        @endif

    </div>
</div>
@endsection
