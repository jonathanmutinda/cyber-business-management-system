<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    

    <title>@yield('title', 'Skillful Computers')</title>

   <link rel="stylesheet" href="{{ asset('css/local-fonts.css') }}">
   <link rel="stylesheet" href="{{ asset('css/material-icons.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-light-surface font-body text-light-on-surface antialiased">

    <div class="flex min-h-screen" x-data="{ mobileMenuOpen: false }">
        {{-- Mobile sidebar backdrop --}}
<div
    x-cloak
    x-show="mobileMenuOpen"
    x-transition.opacity
    @click="mobileMenuOpen = false"
    class="fixed inset-0 z-40 bg-black/50 lg:hidden">
</div>

        @include('layouts.partials.business-sidebar')

       <main class="min-w-0 flex-1">

    @include('layouts.partials.business-header')

    @yield('content')

</main>

    </div>

    @stack('scripts')

</body>
</html>
