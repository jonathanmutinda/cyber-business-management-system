
@extends('layouts.business-dashboard')

@section('title', 'Add Document')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">

    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('admin.documents.index') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-sky-600 mb-4">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Back to Document Centre
        </a>

        <h1 class="text-2xl font-bold text-gray-900">Add Document</h1>
        <p class="text-sm text-gray-500 mt-1">
            Add an official form or useful resource to the public Document Centre.
        </p>
    </div>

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

    <form action="{{ route('admin.documents.store') }}" method="POST">
        @csrf

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

            {{-- Document Information --}}
            <div class="p-6 sm:p-8 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">
                    Document Information
                </h2>
                <p class="text-sm text-gray-500 mt-1 mb-6">
                    Provide the details that visitors will see on the homepage.
                </p>

                <div class="space-y-5">

                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                            Document Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title') }}"
                               required
                               maxlength="255"
                               placeholder="e.g. TSC Forms & Downloads"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100">
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                            Description <span class="text-red-500">*</span>
                        </label>
                        <textarea id="description"
                                  name="description"
                                  rows="4"
                                  required
                                  placeholder="Briefly explain what visitors can find in this resource."
                                  class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">
                            Category
                        </label>
                        <input type="text"
                               id="category"
                               name="category"
                               value="{{ old('category') }}"
                               maxlength="255"
                               placeholder="e.g. Education, Government, Police"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100">
                    </div>

                </div>
            </div>

            {{-- Official Source --}}
            <div class="p-6 sm:p-8 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">
                    Official Source
                </h2>
                <p class="text-sm text-gray-500 mt-1 mb-6">
                    Link visitors directly to the official website or document.
                </p>

                <div class="space-y-5">

                    <div>
                        <label for="source_name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Source Name
                        </label>
                        <input type="text"
                               id="source_name"
                               name="source_name"
                               value="{{ old('source_name') }}"
                               maxlength="255"
                               placeholder="e.g. Teachers Service Commission"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100">
                    </div>

                    <div>
                        <label for="source_url" class="block text-sm font-semibold text-gray-700 mb-2">
                            Official Source URL <span class="text-red-500">*</span>
                        </label>
                        <input type="url"
                               id="source_url"
                               name="source_url"
                               value="{{ old('source_url') }}"
                               required
                               maxlength="2048"
                               placeholder="https://example.go.ke/document"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100">
                        <p class="text-xs text-gray-500 mt-2">
                            Use a verified official source URL beginning with https:// where possible.
                        </p>
                    </div>

                </div>
            </div>

            {{-- Button Settings --}}
            <div class="p-6 sm:p-8 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">
                    Button Settings
                </h2>
                <p class="text-sm text-gray-500 mt-1 mb-6">
                    Customize the labels displayed on the public document card.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <label for="view_button_label" class="block text-sm font-semibold text-gray-700 mb-2">
                            View Button Label <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="view_button_label"
                               name="view_button_label"
                               value="{{ old('view_button_label', 'View Document') }}"
                               required
                               maxlength="255"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100">
                    </div>

                    <div>
                        <label for="print_button_label" class="block text-sm font-semibold text-gray-700 mb-2">
                            Printing Button Label <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="print_button_label"
                               name="print_button_label"
                               value="{{ old('print_button_label', 'Request Printing') }}"
                               required
                               maxlength="255"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100">
                    </div>

                </div>
            </div>

            {{-- Display Settings --}}
            <div class="p-6 sm:p-8">
                <h2 class="text-lg font-semibold text-gray-900">
                    Display Settings
                </h2>
                <p class="text-sm text-gray-500 mt-1 mb-6">
                    Control the document's visibility and position on the homepage.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <label for="display_order" class="block text-sm font-semibold text-gray-700 mb-2">
                            Display Order
                        </label>
                        <input type="number"
                               id="display_order"
                               name="display_order"
                               value="{{ old('display_order', 0) }}"
                               min="0"
                               required
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100">
                        <p class="text-xs text-gray-500 mt-2">
                            Lower numbers appear first.
                        </p>
                    </div>

                    <div class="flex items-center pt-7">
                        <label class="inline-flex items-center gap-3 cursor-pointer">
                            <input type="checkbox"
                                   name="is_active"
                                   value="1"
                                   @checked(old('is_active', true))
                                   class="w-5 h-5 rounded border-gray-300 text-sky-600 focus:ring-sky-500">
                            <span class="text-sm font-semibold text-gray-700">
                                Publish this document
                            </span>
                        </label>
                    </div>

                </div>
            </div>

            {{-- Form Actions --}}
            <div class="px-6 sm:px-8 py-5 bg-gray-50 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                <a href="{{ route('admin.documents.index') }}"
                   class="inline-flex items-center justify-center px-5 py-3 rounded-xl border border-gray-300 bg-white text-gray-700 text-sm font-semibold hover:bg-gray-100 transition">
                    Cancel
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-sky-600 text-white text-sm font-semibold hover:bg-sky-700 transition shadow-sm">
                    <span class="material-symbols-outlined text-lg">save</span>
                    Save Document
                </button>

            </div>

        </div>
    </form>
</div>
@endsection
