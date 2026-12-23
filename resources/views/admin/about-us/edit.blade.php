
@extends('layouts.business-dashboard')

@section('title', 'About Us Management')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                About Us Management
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Manage the content displayed on your public About Us page.
            </p>
        </div>

        <a href="{{ route('about') }}"
           target="_blank"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
            View Public About Page
        </a>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="mb-6 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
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

    <form action="{{ route('admin.about-us.update') }}"
          method="POST"
          class="space-y-8">

        @csrf
        @method('PUT')

        {{-- WHO WE ARE --}}
        <section class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">
                    Who We Are
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Manage the main introduction card on your About Us page.
                </p>
            </div>

            <div class="p-6 grid grid-cols-1 gap-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Section Heading
                    </label>

                    <input type="text"
                           name="about_heading"
                           value="{{ old('about_heading', $content->about_heading) }}"
                           maxlength="255"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>

                    <textarea name="about_description"
                              rows="6"
                              class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100">{{ old('about_description', $content->about_description) }}</textarea>
                </div>

                <label class="inline-flex items-center gap-3 text-sm text-gray-700">
                    <input type="checkbox"
                           name="show_about"
                           value="1"
                           @checked(old('show_about', $content->show_about))
                           class="rounded border-gray-300 text-sky-600 focus:ring-sky-500">
                    Display this section on the public page
                </label>

            </div>
        </section>


        {{-- WHY CHOOSE US --}}
        <section class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">
                    Why Choose Us
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Manage the reasons customers should choose Skillful Computers.
                </p>
            </div>

            <div class="p-6 space-y-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Section Heading
                    </label>

                    <input type="text"
                           name="why_choose_us_heading"
                           value="{{ old('why_choose_us_heading', $content->why_choose_us_heading) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Section Description
                    </label>

                    <textarea name="why_choose_us_description"
                              rows="3"
                              class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100">{{ old('why_choose_us_description', $content->why_choose_us_description) }}</textarea>
                </div>

                @php
                    $reasons = old('why_choose_us_items', $content->why_choose_us_items ?? [
                        ['title' => '', 'description' => ''],
                    ]);
                @endphp

                <div x-data="{ items: @js($reasons) }" class="space-y-4">

                    <div class="flex items-center justify-between gap-3">
                        <h3 class="font-semibold text-gray-800">
                            Reasons
                        </h3>

                        <button type="button"
                                @click="items.push({title: '', description: ''})"
                                class="px-4 py-2 rounded-lg bg-sky-50 text-sky-700 text-sm font-semibold hover:bg-sky-100">
                            + Add Reason
                        </button>
                    </div>

                    <template x-for="(item, index) in items" :key="index">
                        <div class="relative border border-gray-200 rounded-lg p-5 space-y-4">

                            <button type="button"
                                    @click="items.splice(index, 1)"
                                    class="absolute top-3 right-3 text-sm text-red-600 hover:text-red-800">
                                Remove
                            </button>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Title
                                </label>

                                <input type="text"
                                       :name="`why_choose_us_items[${index}][title]`"
                                       x-model="item.title"
                                       class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Description
                                </label>

                                <textarea :name="`why_choose_us_items[${index}][description]`"
                                          x-model="item.description"
                                          rows="3"
                                          class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"></textarea>
                            </div>

                        </div>
                    </template>

                </div>

            </div>
        </section>


        {{-- MISSION AND VISION --}}
        <section class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">
                    Mission & Vision
                </h2>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Our Mission
                    </label>

                    <textarea name="mission"
                              rows="5"
                              class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">{{ old('mission', $content->mission) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Our Vision
                    </label>

                    <textarea name="vision"
                              rows="5"
                              class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">{{ old('vision', $content->vision) }}</textarea>
                </div>

                <label class="md:col-span-2 inline-flex items-center gap-3 text-sm text-gray-700">
                    <input type="checkbox"
                           name="show_mission_vision"
                           value="1"
                           @checked(old('show_mission_vision', $content->show_mission_vision))
                           class="rounded border-gray-300 text-sky-600 focus:ring-sky-500">
                    Display Mission & Vision on the public page
                </label>

            </div>
        </section>


        {{-- CORE VALUES --}}
        <section class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">
                    Core Values
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Add, edit or remove your business values.
                </p>
            </div>

            <div class="p-6 space-y-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Section Heading
                    </label>

                    <input type="text"
                           name="core_values_heading"
                           value="{{ old('core_values_heading', $content->core_values_heading) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                </div>

                @php
                    $values = old('core_values_items', $content->core_values_items ?? [
                        ['title' => '', 'description' => ''],
                    ]);
                @endphp

                <div x-data="{ items: @js($values) }" class="space-y-4">

                    <div class="flex items-center justify-between gap-3">
                        <h3 class="font-semibold text-gray-800">
                            Values
                        </h3>

                        <button type="button"
                                @click="items.push({title: '', description: ''})"
                                class="px-4 py-2 rounded-lg bg-sky-50 text-sky-700 text-sm font-semibold hover:bg-sky-100">
                            + Add Value
                        </button>
                    </div>

                    <template x-for="(item, index) in items" :key="index">
                        <div class="relative border border-gray-200 rounded-lg p-5 space-y-4">

                            <button type="button"
                                    @click="items.splice(index, 1)"
                                    class="absolute top-3 right-3 text-sm text-red-600 hover:text-red-800">
                                Remove
                            </button>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Value Title
                                </label>

                                <input type="text"
                                       :name="`core_values_items[${index}][title]`"
                                       x-model="item.title"
                                       class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Description
                                </label>

                                <textarea :name="`core_values_items[${index}][description]`"
                                          x-model="item.description"
                                          rows="3"
                                          class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"></textarea>
                            </div>

                        </div>
                    </template>

                </div>

            </div>
        </section>


        {{-- WHAT WE DO --}}
        <section class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">
                    What We Do
                </h2>
            </div>

            <div class="p-6 space-y-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Section Heading
                    </label>

                    <input type="text"
                           name="what_we_do_heading"
                           value="{{ old('what_we_do_heading', $content->what_we_do_heading) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Section Description
                    </label>

                    <textarea name="what_we_do_description"
                              rows="3"
                              class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">{{ old('what_we_do_description', $content->what_we_do_description) }}</textarea>
                </div>

                @php
                    $services = old('what_we_do_items', $content->what_we_do_items ?? [
                        ['title' => '', 'description' => ''],
                    ]);
                @endphp

                <div x-data="{ items: @js($services) }" class="space-y-4">

                    <div class="flex items-center justify-between gap-3">
                        <h3 class="font-semibold text-gray-800">
                            Services
                        </h3>

                        <button type="button"
                                @click="items.push({title: '', description: ''})"
                                class="px-4 py-2 rounded-lg bg-sky-50 text-sky-700 text-sm font-semibold hover:bg-sky-100">
                            + Add Service
                        </button>
                    </div>

                    <template x-for="(item, index) in items" :key="index">
                        <div class="relative border border-gray-200 rounded-lg p-5 space-y-4">

                            <button type="button"
                                    @click="items.splice(index, 1)"
                                    class="absolute top-3 right-3 text-sm text-red-600 hover:text-red-800">
                                Remove
                            </button>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Service Title
                                </label>

                                <input type="text"
                                       :name="`what_we_do_items[${index}][title]`"
                                       x-model="item.title"
                                       class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Description
                                </label>

                                <textarea :name="`what_we_do_items[${index}][description]`"
                                          x-model="item.description"
                                          rows="3"
                                          class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"></textarea>
                            </div>

                        </div>
                    </template>

                </div>

            </div>
        </section>


        {{-- CALL TO ACTION --}}
        <section class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">
                    Call to Action
                </h2>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Heading
                    </label>

                    <input type="text"
                           name="cta_heading"
                           value="{{ old('cta_heading', $content->cta_heading) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Button Text
                    </label>

                    <input type="text"
                           name="cta_button_text"
                           value="{{ old('cta_button_text', $content->cta_button_text) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>

                    <textarea name="cta_description"
                              rows="3"
                              class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">{{ old('cta_description', $content->cta_description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Button URL
                    </label>

                    <input type="text"
                           name="cta_button_url"
                           value="{{ old('cta_button_url', $content->cta_button_url) }}"
                           placeholder="/#order"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                </div>

                <label class="md:col-span-2 inline-flex items-center gap-3 text-sm text-gray-700">
                    <input type="checkbox"
                           name="show_cta"
                           value="1"
                           @checked(old('show_cta', $content->show_cta))
                           class="rounded border-gray-300 text-sky-600 focus:ring-sky-500">
                    Display this section on the public page
                </label>

            </div>
        </section>


        {{-- SAVE BUTTON --}}
        <div class="flex justify-end">
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-sky-600 text-white font-semibold hover:bg-sky-700 focus:ring-4 focus:ring-sky-100 transition">

                <span class="material-symbols-outlined text-xl">
                    save
                </span>

                Save About Us Content
            </button>
        </div>

    </form>

</div>

@endsection
