@php
    $websiteSettings = \App\Models\WebsiteSetting::first();
@endphp

{{-- DYNAMIC WEBSITE FAVICON --}}
@if($websiteSettings?->logo_path)
    <link
        rel="icon"
        type="image/png"
        href="{{ asset('storage/' . $websiteSettings->logo_path) }}?v={{ $websiteSettings->updated_at?->timestamp }}"
    >
@endif