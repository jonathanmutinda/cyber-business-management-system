
@extends('layouts.business-dashboard')

@section('title', 'My Profile | Skillful Computers')
@section('page-title', 'My Profile')
@section('page-subtitle', 'Manage your personal information and account security.')

@section('content')
@php
    $initials = collect(preg_split('/\s+/', trim($user->name)))
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
@endphp

<div class="mx-auto w-full max-w-[1440px] space-y-6 px-6 pt-6">

    {{-- Success Message --}}
    @if (session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            <div class="mb-2 flex items-center gap-2 font-semibold">
                <span class="material-symbols-outlined">error</span>
                Please correct the following errors.
            </div>

            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Two Profile Cards --}}
    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

        {{-- Card 1: Profile Information --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-2">

           {{-- Profile Header --}}
<div class="border-b border-slate-100 px-6 py-4">
    <div class="flex flex-col items-center gap-3 sm:flex-row">

        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#0B5E99] via-[#4A3D70] to-[#9E2630] text-2xl font-bold text-white shadow-md">
            {{ $initials }}
        </div>

        <div class="text-center sm:text-left">
            <h2 class="text-xl font-bold text-[#102544]">
                {{ $user->name }}
            </h2>

            <p class="mt-0.5 text-sm text-slate-500">
                {{ $user->email }}
            </p>

            <span class="mt-1 inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-[#0B5E99]">
                <span class="material-symbols-outlined text-sm">verified_user</span>
                System Administrator
            </span>
        </div>

    </div>
</div>

            {{-- Profile Form --}}
            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                @method('PATCH')

                
                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                    {{-- Full Name --}}
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Full Name <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            autocomplete="name"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#0B5E99] focus:ring-2 focus:ring-blue-100"
                        >

                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                            Email Address <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            autocomplete="email"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#0B5E99] focus:ring-2 focus:ring-blue-100"
                        >

                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">
                            Phone Number
                        </label>

                        <input
                            type="text"
                            name="phone"
                            id="phone"
                            value="{{ old('phone', $user->phone) }}"
                            placeholder="e.g. 0712345678"
                            autocomplete="tel"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#0B5E99] focus:ring-2 focus:ring-blue-100"
                        >

                        @error('phone')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- WhatsApp --}}
                    <div>
                        <label for="whatsapp" class="mb-2 block text-sm font-semibold text-slate-700">
                            WhatsApp Number
                        </label>

                        <input
                            type="text"
                            name="whatsapp"
                            id="whatsapp"
                            value="{{ old('whatsapp', $user->whatsapp) }}"
                            placeholder="e.g. 0712345678"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#0B5E99] focus:ring-2 focus:ring-blue-100"
                        >

                        @error('whatsapp')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Save Profile --}}
                <div class="flex justify-end border-t border-slate-100 px-6 py-5">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B5E99] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#084b7a]"
                    >
                        <span class="material-symbols-outlined text-lg">save</span>
                        Save Profile
                    </button>
                </div>
            </form>
        </div>

        {{-- Card 2: Password & Security --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-[#F07828]">
                        <span class="material-symbols-outlined">lock</span>
                    </div>

                    <div>
                        <h3 class="font-bold text-[#102544]">
                            Password & Security
                        </h3>
                        <p class="text-sm text-slate-500">
                            Update your account password.
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-5 p-6">
                @csrf
                @method('PATCH')

                <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[#0B5E99]">info</span>

                        <p class="text-sm text-slate-600">
                            Leave both password fields empty if you do not want to change your current password.
                        </p>
                    </div>
                </div>

                {{-- Password Fields: Same Row --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    {{-- New Password --}}
                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                            New Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            autocomplete="new-password"
                            placeholder="Enter new password"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#0B5E99] focus:ring-2 focus:ring-blue-100"
                        >

                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                            Confirm New Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            autocomplete="new-password"
                            placeholder="Confirm new password"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#0B5E99] focus:ring-2 focus:ring-blue-100"
                        >
                    </div>

                </div>

                {{-- Update Password --}}
                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#0B5E99] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#084b7a]"
                >
                    <span class="material-symbols-outlined text-lg">lock_reset</span>
                    Update Password
                </button>

            </form>
        </div>

    </div>
</div>
@endsection
