
@extends('layouts.business-dashboard')

@section('title', 'Homepage Service Cards')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Homepage Service Cards
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Manage the four curated service sections displayed on your public homepage.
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


    {{-- Homepage Cards --}}
    <div class="space-y-8">

        @foreach($categories as $category)

            @php
                $selectedKeys = $category->items
                    ->map(fn($item) => $item->service_type . ':' . $item->service_id)
                    ->all();
            @endphp

            <form
                method="POST"
                action="{{ route('admin.website.settings.service-cards.update', $category) }}"
                class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden"
            >

                @csrf
                @method('PUT')


                {{-- Card Header --}}
                <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div>
                        <h2 class="text-lg font-bold text-gray-900">
                            {{ $category->title }}
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Configure this homepage section and its selected services.
                        </p>
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ $category->is_active ? 'checked' : '' }}
                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        >

                        Display on homepage

                    </label>

                </div>


                {{-- Card Configuration --}}
                <div class="p-6 space-y-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Card Title
                            </label>

                            <input
                                type="text"
                                name="title"
                                value="{{ $category->title }}"
                                maxlength="150"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            >
                        </div>


                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Display Order
                            </label>

                            <input
                                type="number"
                                name="sort_order"
                                value="{{ $category->sort_order }}"
                                min="1"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            >
                        </div>

                    </div>


                    {{-- Description --}}
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Card Description
                        </label>

                        <textarea
                            name="description"
                            rows="3"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Enter a short description for this homepage card..."
                        >{{ $category->description }}</textarea>

                    </div>


                    {{-- Service Selection --}}
                    <div class="border-t border-gray-100 pt-6">

                        <div class="mb-5">
                            <h3 class="font-semibold text-gray-900">
                                Select Services
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Choose which existing services should appear as clickable links inside this card.
                            </p>
                        </div>


                        {{-- Four Approved Service Sources --}}
                        @foreach($serviceSources as $type => $source)

                            <div class="mb-7">

                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="text-sm font-bold text-gray-800">
                                        {{ $source['label'] }}
                                    </h4>

                                    <span class="text-xs text-gray-400">
                                        {{ $availableServices[$type]->count() }} available
                                    </span>
                                </div>


                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                                    @forelse($availableServices[$type] as $service)

                                        @php
                                            $key = $type . ':' . $service->id;

                                            $selected = in_array($key, $selectedKeys);

                                            $existingItem = $category->items->first(
                                                function ($item) use ($type, $service) {
                                                    return $item->service_type === $type
                                                        && $item->service_id === $service->id;
                                                }
                                            );
                                        @endphp


                                        <label class="flex items-start gap-3 p-3 rounded-lg border border-gray-200 hover:border-blue-300 hover:bg-blue-50/30 cursor-pointer transition">

                                            {{-- Selection Checkbox --}}
                                            <input
                                                type="checkbox"
                                                name="services[{{ $type }}_{{ $service->id }}][selected]"
                                                value="1"
                                                {{ $selected ? 'checked' : '' }}
                                                class="service-checkbox mt-1 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                            >


                                            {{-- Service Identification --}}
                                            <input
                                                type="hidden"
                                                name="services[{{ $type }}_{{ $service->id }}][type]"
                                                value="{{ $type }}"
                                            >

                                            <input
                                                type="hidden"
                                                name="services[{{ $type }}_{{ $service->id }}][id]"
                                                value="{{ $service->id }}"
                                            >


                                            {{-- Service Information --}}
                                            <div class="flex-1 min-w-0">

                                                <span class="block text-sm font-medium text-gray-800">
                                                    {{ $service->name }}
                                                </span>

                                                @if($service->category)
                                                    <span class="block text-xs text-gray-500 mt-1">
                                                        {{ $service->category }}
                                                    </span>
                                                @endif


                                                {{-- Service Display Order --}}
                                                <div class="mt-3">

                                                    <label class="block text-xs text-gray-500 mb-1">
                                                        Display order
                                                    </label>

                                                    <input
                                                        type="number"
                                                        name="services[{{ $type }}_{{ $service->id }}][sort_order]"
                                                        value="{{ $existingItem?->sort_order ?? 1 }}"
                                                        min="1"
                                                        class="service-order w-24 rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                                                    >

                                                </div>

                                            </div>

                                        </label>


                                    @empty

                                        <div class="col-span-full rounded-lg bg-gray-50 border border-dashed border-gray-200 p-4">

                                            <p class="text-sm text-gray-500">
                                                No services available in {{ $source['label'] }}.
                                            </p>

                                        </div>

                                    @endforelse

                                </div>

                            </div>

                        @endforeach

                    </div>


                    {{-- Save Button --}}
                    <div class="flex justify-end border-t border-gray-100 pt-5">

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center px-6 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition"
                        >
                            Save Changes
                        </button>

                    </div>

                </div>

            </form>

        @endforeach

    </div>

</div>

@endsection
