
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Skillful Computers') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen antialiased">
    <main class="min-h-screen w-full"
          style="background: linear-gradient(135deg, #38bdf8 0%, #0284c7 48%, #dc2626 100%);">

        {{ $slot }}

    </main>
</body>
</html>
