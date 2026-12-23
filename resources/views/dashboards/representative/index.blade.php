@extends('layouts.business-dashboard')

@section('title', 'Customer Representative Dashboard')
@section('page-title', 'Dashboard Overview')
@section('page-subtitle', 'Manage customer interactions, orders and daily sales.')

@section('content')
    <div class="space-y-6">

    
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">My Customers</p>
                <h2 class="mt-2 text-2xl font-bold text-gray-900">0</h2>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">My Orders</p>
                <h2 class="mt-2 text-2xl font-bold text-gray-900">0</h2>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Pending Orders</p>
                <h2 class="mt-2 text-2xl font-bold text-gray-900">0</h2>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">My Sales</p>
                <h2 class="mt-2 text-2xl font-bold text-gray-900">
                    KSh 0.00
                </h2>
            </div>

        </div>

    </div>
@endsection