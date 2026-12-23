
@extends('layouts.business-dashboard')

@section('title', 'Edit User | Skillful Computers')
@section('page-title', 'Edit User')
@section('page-subtitle', 'Manage user details and password.')

@section('content')

<div class="mx-auto w-full max-w-[1000px] space-y-6">

    {{-- Back Button --}}
    <div class="mx-4 mt-6 md:mx-6">
        <a href="{{ route('admin.roles.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 transition hover:text-[#102544]">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Back to Roles & Permissions
        </a>
    </div>

    <div class="mx-4 overflow-hidden rounded-md border border-[#C4C6CF] bg-white md:mx-6">

        {{-- Header --}}
        <div class="border-b border-[#C4C6CF] bg-[#F5F7FA] px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#102544]/10">
                    <span class="material-symbols-outlined text-2xl text-[#102544]">manage_accounts</span>
                </div>

                <div>
                    <h2 class="text-lg font-semibold text-[#102544]">Edit User Account</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Update details and manage the account password for {{ $user->name }}.
                    </p>
                </div>
            </div>
        </div>

        <form method="POST"
              action="{{ route('admin.roles.update', $user) }}"
              class="space-y-6 p-6">

            @csrf
            @method('PUT')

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
                    class="w-full rounded-md border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#102544] focus:ring-2 focus:ring-[#102544]/10 @error('name') border-red-500 @enderror">

                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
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
                    class="w-full rounded-md border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#102544] focus:ring-2 focus:ring-[#102544]/10 @error('email') border-red-500 @enderror">

                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Permanent Role --}}
            <div class="rounded-md border border-slate-200 bg-slate-50 p-4">
                <p class="text-sm font-semibold text-slate-700">Account Role</p>

                <p class="mt-1 text-sm text-slate-600">
                    {{ $user->isAdmin() ? 'Administrator' : 'Customer Representative' }}
                </p>

                <p class="mt-2 text-xs text-slate-500">
                    Account roles are permanent and cannot be changed.
                </p>
            </div>

            {{-- Password Section --}}
            <div class="border-t border-slate-200 pt-6">

                <div class="mb-5">
                    <h3 class="text-base font-semibold text-[#102544]">Change Password</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Leave both password fields blank to keep the existing password.
                    </p>
                </div>

                {{-- New Password --}}
                <div class="mb-5">
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                        New Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        autocomplete="new-password"
                        placeholder="Enter a new password"
                        class="w-full rounded-md border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#102544] focus:ring-2 focus:ring-[#102544]/10 @error('password') border-red-500 @enderror">

                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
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
                        placeholder="Confirm the new password"
                        class="w-full rounded-md border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#102544] focus:ring-2 focus:ring-[#102544]/10">
                </div>

                <div class="mt-4 rounded-md border border-blue-200 bg-blue-50 p-4">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-xl text-blue-700">info</span>
                        <p class="text-sm text-blue-700">
                            The new password will replace the existing password in the user's account after you save the changes.
                        </p>
                    </div>
                </div>

            </div>

            {{-- Actions --}}
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">

                <a href="{{ route('admin.roles.index') }}"
                   class="inline-flex items-center justify-center rounded-md border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-[#102544] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1b3b64]">
                    <span class="material-symbols-outlined text-lg">save</span>
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
