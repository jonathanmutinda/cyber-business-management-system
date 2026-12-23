
@extends('layouts.business-dashboard')

@section('title', 'System Audit Log')

@section('content')
<div class="space-y-6 px-4 pt-6 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#D5E3FF] text-[#0C2340]">
                    <span class="material-symbols-outlined text-2xl">history</span>
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-[#0C2340]">
                        System Audit Log
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Chronological record of staff actions, stock updates, and Daraja webhook events.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Audit log directory --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Table heading and filters --}}
        <div class="border-b border-slate-100 p-5">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                <div>
                    <h2 class="text-lg font-bold text-[#0C2340]">
                        Activity History
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Review recorded activities across the Skillful Computers system.
                    </p>
                </div>

                <form action="{{ route('admin.audit-logs.index') }}"
                      method="GET"
                      class="flex w-full flex-col gap-3 sm:flex-row xl:max-w-2xl">

                    {{-- Role filter --}}
                    <select
                        name="role"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 sm:w-52">

                        <option value="">All Roles</option>

                        <option value="admin"
                            {{ ($filters['role'] ?? '') === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                        <option value="customer_representative"
                            {{ ($filters['role'] ?? '') === 'customer_representative' ? 'selected' : '' }}>
                            Customer Representative
                        </option>

                        <option value="system"
                            {{ ($filters['role'] ?? '') === 'system' ? 'selected' : '' }}>
                            System
                        </option>
                    </select>

                    {{-- Search --}}
                    <div class="relative flex-1">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-xl text-slate-400">
                            search
                        </span>

                        <input
                            type="search"
                            name="search"
                            value="{{ $filters['search'] ?? '' }}"
                            placeholder="Search user, activity or reference..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-24 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100">

                        <button
                            type="submit"
                            class="absolute right-1.5 top-1/2 -translate-y-1/2 rounded-lg bg-[#0C2340] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#1B416E]">
                            Search
                        </button>
                    </div>
                </form>
            </div>

            {{-- Active filters --}}
            @if(($filters['role'] ?? '') || ($filters['search'] ?? ''))
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-blue-100 bg-blue-50/60 px-4 py-3">
                    <div class="flex flex-wrap items-center gap-2 text-sm text-slate-600">
                        <span>Active filters:</span>

                        @if($filters['role'] ?? '')
                            <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-[#0C2340]">
                                {{ match($filters['role']) {
                                    'admin' => 'Admin',
                                    'customer_representative' => 'Customer Representative',
                                    'system' => 'System',
                                    default => $filters['role'],
                                } }}
                            </span>
                        @endif

                        @if($filters['search'] ?? '')
                            <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-[#0C2340]">
                                Search: {{ $filters['search'] }}
                            </span>
                        @endif
                    </div>

                    <a href="{{ route('admin.audit-logs.index') }}"
                       class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                        Clear filters
                    </a>
                </div>
            @endif
        </div>

        {{-- Audit log table --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left">

                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Timestamp
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            User
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Role
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Activity
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Reference
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($logs as $log)

                        @php
                            $userName = $log->user?->name ?? 'System';

                            $initials = collect(explode(' ', trim($userName)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                ->implode('');

                            $roleStyles = match($log->role) {
                                'admin' => 'bg-blue-50 text-blue-700 ring-blue-100',
                                'customer_representative' => 'bg-violet-50 text-violet-700 ring-violet-100',
                                default => 'bg-slate-100 text-slate-600 ring-slate-200',
                            };

                            $actionLabel = str($log->action)
                                ->replace('.', ' ')
                                ->replace('_', ' ')
                                ->title();
                        @endphp

                        <tr class="transition hover:bg-slate-50/70">

                            {{-- Timestamp --}}
                            <td class="px-6 py-4">
                                <p class="whitespace-nowrap font-mono text-xs font-semibold text-[#0C2340]">
                                    {{ $log->created_at?->format('d M Y') ?? '—' }}
                                </p>
                                <p class="mt-1 whitespace-nowrap font-mono text-[11px] text-slate-400">
                                    {{ $log->created_at?->format('H:i:s') ?? '—' }}
                                </p>
                            </td>

                            {{-- User --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#D5E3FF] text-xs font-bold text-[#0C2340]">
                                        {{ $initials ?: 'S' }}
                                    </div>

                                    <div>
                                        <p class="font-semibold text-slate-800">
                                            {{ $userName }}
                                        </p>

                                        @if($log->user?->email)
                                            <p class="mt-0.5 text-xs text-slate-400">
                                                {{ $log->user->email }}
                                            </p>
                                        @else
                                            <p class="mt-0.5 text-xs text-slate-400">
                                                Automated activity
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Role --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex whitespace-nowrap items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $roleStyles }}">
                                    {{ $log->role_label }}
                                </span>
                            </td>

                            {{-- Activity --}}
                            <td class="max-w-md px-6 py-4">
                                <p class="text-sm font-semibold text-slate-800">
                                    {{ $actionLabel }}
                                </p>

                                <p class="mt-1 text-sm leading-5 text-slate-500">
                                    {{ $log->description }}
                                </p>
                            </td>

                            {{-- Reference --}}
                            <td class="px-6 py-4">
                                @if($log->reference)
                                    <span class="inline-flex whitespace-nowrap rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 font-mono text-xs font-medium text-[#0C2340]">
                                        {{ $log->reference }}
                                    </span>
                                @else
                                    <span class="text-sm text-slate-300">—</span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <span class="material-symbols-outlined text-3xl">
                                        history
                                    </span>
                                </div>

                                <h3 class="mt-4 text-base font-bold text-slate-800">
                                    @if(($filters['search'] ?? '') || ($filters['role'] ?? ''))
                                        No matching audit records
                                    @else
                                        No activity recorded yet
                                    @endif
                                </h3>

                                <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                                    @if(($filters['search'] ?? '') || ($filters['role'] ?? ''))
                                        Try changing your search term or selecting a different role.
                                    @else
                                        System activities will appear here as orders, transactions, inventory updates and other monitored events are recorded.
                                    @endif
                                </p>

                                @if(($filters['search'] ?? '') || ($filters['role'] ?? ''))
                                    <a href="{{ route('admin.audit-logs.index') }}"
                                       class="mt-4 inline-flex text-sm font-semibold text-blue-600 hover:text-blue-800">
                                        Clear filters
                                    </a>
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($logs->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $logs->links() }}
            </div>
        @endif

        {{-- Table footer --}}
        @if($logs->total() > 0)
            <div class="border-t border-slate-100 bg-slate-50/70 px-5 py-3">
                <p class="text-xs text-slate-500">
                    Showing
                    <span class="font-semibold text-slate-700">{{ $logs->firstItem() }}</span>
                    to
                    <span class="font-semibold text-slate-700">{{ $logs->lastItem() }}</span>
                    of
                    <span class="font-semibold text-slate-700">{{ $logs->total() }}</span>
                    recorded activities
                </p>
            </div>
        @endif

    </div>

    {{-- Audit integrity note --}}
    <div class="flex items-start gap-3 rounded-xl border border-amber-100 bg-amber-50/60 p-4">
        <span class="material-symbols-outlined mt-0.5 text-amber-700">
            verified_user
        </span>

        <div>
            <p class="text-sm font-semibold text-[#0C2340]">
                Audit history protection
            </p>
            <p class="mt-1 text-xs leading-5 text-slate-600">
                Audit records are maintained as historical system records. This page provides read-only access to recorded activities.
            </p>
        </div>
    </div>

</div>
@endsection
