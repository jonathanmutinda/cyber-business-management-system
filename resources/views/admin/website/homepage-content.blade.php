
@extends('layouts.business-dashboard')

@section('title', 'Homepage Content Management')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Homepage Content Management
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Manage the text and messages displayed across your public homepage.
            </p>
        </div>

        <a href="{{ route('admin.website.settings') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
            Back to Website Settings
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-6 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3">
            <p class="font-semibold mb-2">
                Please correct the following errors:
            </p>

            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.website.homepage-content.update') }}"
          method="POST"
          class="space-y-8">

        @csrf
        @method('PUT')

       

@foreach($definitions as $section => $data)

    @continue(!in_array($section, [
        'highlights',
        'place_order',
        'find_service',
        'featured_categories',
        'basic_training',
        'document_centre',
        'footer',
        'general',
    ]))

    <section class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

        {{-- Section Header --}}
        <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
            <h2 class="text-lg font-semibold text-gray-900">
                {{ $data['label'] }}
            </h2>
        </div>

        {{-- Section Fields --}}
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

            @foreach($data['fields'] as $key => $field)

                @php
                    $contentRecord = $contents->get($section . '.' . $key);

                    $value = old(
                        "content.{$section}.{$key}",
                        $contentRecord?->content_value ?? $field['default']
                    );
                @endphp

                <div class="{{ $field['type'] === 'textarea' ? 'md:col-span-2' : '' }}">

                    <label for="{{ $section }}_{{ $key }}"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $field['label'] }}
                    </label>

                    @if($field['type'] === 'textarea')

                        <textarea
                            id="{{ $section }}_{{ $key }}"
                            name="content[{{ $section }}][{{ $key }}]"
                            rows="4"
                            maxlength="10000"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition"
                        >{{ $value }}</textarea>

                    @else

                        <input
                            type="text"
                            id="{{ $section }}_{{ $key }}"
                            name="content[{{ $section }}][{{ $key }}]"
                            value="{{ $value }}"
                            maxlength="10000"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition"
                        >

                    @endif

                </div>

            @endforeach

        </div>

    </section>

@endforeach


        {{-- Save Button --}}
        <div class="flex justify-end">
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-sky-600 text-white font-semibold hover:bg-sky-700 focus:ring-4 focus:ring-sky-100 transition">

                <span class="material-symbols-outlined text-xl">
                    save
                </span>

                Save Homepage Content
            </button>
        </div>

    </form>

</div>

@endsection
