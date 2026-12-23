
@extends('layouts.business-dashboard')

@section('title', 'Roles & Permissions | Skillful Computers')
@section('page-title', 'Roles & Permissions')
@section('page-subtitle', 'Manage system users and their access roles.')

@section('content')

<div class="mx-auto w-full max-w-[1440px] space-y-6">

    {{-- Success Message --}}
    @if (session('success'))
        <div class="mx-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 md:mx-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if (session('error'))
        <div class="mx-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 md:mx-6">
            {{ session('error') }}
        </div>
    @endif

    {{-- Page Actions --}}
    <div class="mx-4 mt-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center md:mx-6">

        <div>
            <h2 class="text-lg font-semibold text-[#102544]">
                System Users
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                View and manage administrator and customer representative accounts.
            </p>
        </div>

        <a href="{{ route('admin.roles.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-md bg-[#102544] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1b3b64]">

            <span class="material-symbols-outlined text-lg">person_add</span>
            Add User
        </a>

    </div>

    {{-- Summary Cards --}}
    <div class="mx-4 mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 md:mx-6">

        <div class="rounded-md border border-[#C4C6CF] bg-[#F5F7FA] p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Users</p>
                    <h3 class="mt-2 text-2xl font-bold text-[#102544]">
                        {{ $users->total() }}
                    </h3>
                </div>

                <span class="material-symbols-outlined text-3xl text-[#102544]">
                    groups
                </span>
            </div>
        </div>

        <div class="rounded-md border border-[#C4C6CF] bg-[#F5F7FA] p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Administrators</p>
                    <h3 class="mt-2 text-2xl font-bold text-green-700">
                        {{ \App\Models\User::where('role', 'admin')->count() }}
                    </h3>
                </div>

                <span class="material-symbols-outlined text-3xl text-green-700">
                    admin_panel_settings
                </span>
            </div>
        </div>

        <div class="rounded-md border border-[#C4C6CF] bg-[#F5F7FA] p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Customer Representatives</p>
                    <h3 class="mt-2 text-2xl font-bold text-orange-600">
                        {{ \App\Models\User::where('role', 'customer_representative')->count() }}
                    </h3>
                </div>

                <span class="material-symbols-outlined text-3xl text-orange-600">
                    support_agent
                </span>
            </div>
        </div>

    </div>

    {{-- Users Table --}}
    <div class="mx-4 mt-8 overflow-hidden rounded-md border border-[#C4C6CF] bg-white md:mx-6">

        <div class="border-b border-[#C4C6CF] bg-[#F5F7FA] px-5 py-4">
            <h3 class="font-semibold text-[#102544]">
                Registered Users
            </h3>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-[#F5F7FA] text-xs uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Name</th>
                        <th class="px-5 py-4 font-semibold">Email</th>
                        <th class="px-5 py-4 font-semibold">Role</th>
                        <th class="px-5 py-4 text-center font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($users as $user)

                        <tr class="transition hover:bg-slate-50">

                            <td class="whitespace-nowrap px-5 py-4 font-medium text-[#102544]">
                                {{ $user->name }}

                                @if ($user->id === auth()->id())
                                    <span class="ml-1 text-xs text-blue-600">(You)</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $user->email }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">

                                @if ($user->isAdmin())
                                    <span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                        Administrator
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                                        Customer Representative
                                    </span>
                                @endif

                            </td>

                            <td class="whitespace-nowrap px-5 py-4">

                                <div class="flex items-center justify-center gap-4">

                                    <a href="{{ route('admin.roles.edit', $user) }}"
                                       class="font-medium text-blue-600 transition hover:text-blue-800">
                                        Edit
                                    </a>

                                    @if ($user->id !== auth()->id())
                                        <form method="POST"
                                              action="{{ route('admin.roles.destroy', $user) }}"
                                              onsubmit="return confirm('Are you sure you want to delete this user account? This action cannot be undone.');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="font-medium text-red-600 transition hover:text-red-800">
                                                Delete
                                            </button>

                                        </form>
                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center">

                                <span class="material-symbols-outlined text-5xl text-slate-300">
                                    manage_accounts
                                </span>

                                <p class="mt-3 font-medium text-slate-600">
                                    No users found.
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Create a user account to get started.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($users->hasPages())
            <div class="flex flex-col justify-between gap-3 border-t border-[#C4C6CF] px-5 py-4 sm:flex-row sm:items-center">

                <p class="text-sm text-slate-500">
                    Showing {{ $users->firstItem() }} to {{ $users->lastItem() }}
                    of {{ $users->total() }} users
                </p>

                {{ $users->links() }}

            </div>
        @endif

    </div>

</div>

@endsection
