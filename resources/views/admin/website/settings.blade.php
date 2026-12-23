
@extends('layouts.business-dashboard')

@section('content')
<div class="mx-auto max-w-5xl space-y-6 p-6">

    <!-- PAGE HEADER -->
    <div>
        <h1 class="text-2xl font-bold text-[#102544]">
            Header Settings
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Manage your public website header, branding, logo and contact information.
        </p>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <!-- VALIDATION ERRORS -->
    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Please correct the following errors:</p>
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- SETTINGS FORM -->
    <form action="{{ route('admin.website.settings.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PATCH')

        <!-- BRANDING INFORMATION -->
        <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            <h2 class="text-lg font-bold text-[#102544]">
                Branding Information
            </h2>

            <p class="mb-5 mt-1 text-sm text-gray-500">
                Configure the business identity displayed on your public website.
            </p>

            <div class="grid gap-5 md:grid-cols-2">

                <!-- BUSINESS NAME -->
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Business Name
                    </label>

                    <input type="text"
                           name="business_name"
                           value="{{ old('business_name', $settings->business_name) }}"
                           required
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <!-- TAGLINE -->
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Tagline
                    </label>

                    <input type="text"
                           name="tagline"
                           value="{{ old('tagline', $settings->tagline) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <!-- LOGO -->
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Business Logo
                    </label>

                    @if($settings->logo_path)
                        <div class="mb-3">
                            <p class="mb-2 text-xs text-gray-500">Current logo</p>
                            <img src="{{ asset('storage/' . $settings->logo_path) }}"
                                 alt="Business Logo"
                                 class="h-20 max-w-48 rounded-lg border border-gray-200 bg-gray-50 object-contain p-2">
                        </div>
                    @endif

                    <input type="file"
                           name="logo"
                           accept=".jpg,.jpeg,.png,.webp"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">

                    <p class="mt-1 text-xs text-gray-500">
                        Accepted formats: JPG, PNG and WEBP. Maximum size: 2MB.
                    </p>
                </div>

            </div>
        </div>

        <!-- CONTACT INFORMATION -->
        <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            <h2 class="text-lg font-bold text-[#102544]">
                Contact Information
            </h2>

            <p class="mb-5 mt-1 text-sm text-gray-500">
                Manage the details displayed in your public website contact bar.
            </p>

            <!-- CONTACT BAR VISIBILITY -->
            <div class="mb-5 flex items-center gap-3">
                <input type="checkbox"
                       name="contact_bar_enabled"
                       value="1"
                       @checked(old('contact_bar_enabled', $settings->contact_bar_enabled))
                       class="h-4 w-4 rounded border-gray-300 text-sky-600 focus:ring-sky-500">

                <label class="text-sm font-medium text-gray-700">
                    Display contact bar on the website
                </label>
            </div>

            <div class="grid gap-5 md:grid-cols-2">

                <!-- LOCATION -->
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Business Location
                    </label>

                    <input type="text"
                           name="contact_location"
                           value="{{ old('contact_location', $settings->contact_location) }}"
                           placeholder="Matiliku Shopping Centre, Makueni County, Kenya"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <!-- PHONE -->
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Phone Number
                    </label>

                    <input type="text"
                           name="contact_phone"
                           value="{{ old('contact_phone', $settings->contact_phone) }}"
                           placeholder="0723 331256"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <!-- WHATSAPP -->
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        WhatsApp Number
                    </label>

                    <input type="text"
                           name="whatsapp_number"
                           value="{{ old('whatsapp_number', $settings->whatsapp_number) }}"
                           placeholder="+254723331256"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <!-- EMAIL -->
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Email Address
                    </label>

                    <input type="email"
                           name="contact_email"
                           value="{{ old('contact_email', $settings->contact_email) }}"
                           placeholder="skillfulcomputers@gmail.com"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

            </div>
        </div>

        <!-- SAVE BUTTON -->
        <div class="flex justify-end">
            <button type="submit"
                    class="rounded-lg bg-sky-500 px-6 py-3 text-sm font-bold text-white transition hover:bg-sky-600">
                Save Header Settings
            </button>
        </div>

    </form>

</div>
@endsection
