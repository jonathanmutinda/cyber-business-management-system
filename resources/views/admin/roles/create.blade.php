
@extends('layouts.business-dashboard')

@section('title', 'Add User | Skillful Computers')
@section('page-title', 'Add User')
@section('page-subtitle', 'Create a new Customer Representative account.')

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

    {{-- Form Container --}}
    <div class="mx-4 overflow-hidden rounded-md border border-[#C4C6CF] bg-white md:mx-6">

        {{-- Form Header --}}
        <div class="border-b border-[#C4C6CF] bg-[#F5F7FA] px-6 py-5">

            <div class="flex items-center gap-3">

                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#102544]/10">
                    <span class="material-symbols-outlined text-2xl text-[#102544]">
                        person_add
                    </span>
                </div>

                <div>
                    <h2 class="text-lg font-semibold text-[#102544]">
                        New User Account
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Enter the account details below.
                    </p>
                </div>

            </div>

        </div>

        {{-- Form --}}
        <form method="POST"
              action="{{ route('admin.roles.store') }}"
              class="space-y-6 p-6">

            @csrf

            {{-- Name --}}
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                    Full Name <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    placeholder="Enter full name"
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
                    value="{{ old('email') }}"
                    required
                    placeholder="Enter email address"
                    class="w-full rounded-md border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#102544] focus:ring-2 focus:ring-[#102544]/10 @error('email') border-red-500 @enderror">

                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                    Password <span class="text-red-500">*</span>
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    required
                    autocomplete="new-password"
                    placeholder="Enter password"
                    class="w-full rounded-md border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#102544] focus:ring-2 focus:ring-[#102544]/10 @error('password') border-red-500 @enderror">

                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                    Confirm Password <span class="text-red-500">*</span>
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Confirm password"
                    class="w-full rounded-md border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#102544] focus:ring-2 focus:ring-[#102544]/10">
            </div>

            {{-- Role Information --}}
            <div class="rounded-md border border-blue-200 bg-blue-50 p-4">

                <div class="flex items-start gap-3">

                    <span class="material-symbols-outlined text-xl text-blue-700">
                        info
                    </span>

                    <div>
                        <p class="text-sm font-semibold text-blue-800">
                            Assigned Role: Customer Representative
                        </p>

                        <p class="mt-1 text-sm text-blue-700">
                            New accounts created here are automatically assigned the Customer Representative role.
                        </p>
                    </div>

                </div>

            </div>

            {{-- Form Actions --}}
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">

                <a href="{{ route('admin.roles.index') }}"
                   class="inline-flex items-center justify-center rounded-md border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-[#102544] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1b3b64]">

                    <span class="material-symbols-outlined text-lg">save</span>
                    Save User
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
