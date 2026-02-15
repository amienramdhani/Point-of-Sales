@extends('layouts.app-dashboard')

@section('title', 'Kitchen Dashboard')
@section('page-title', 'Kitchen Dashboard')

@section('sidebar')
    <x-sidebar.kitchen-sidebar />
@endsection

@section('content')
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <!-- New Orders -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Pesanan Baru</p>
                    <p class="text-3xl font-bold text-red-600 mt-2">{{ $newOrders }}</p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Cooking Orders -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Sedang Dimasak</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $cookingOrders }}</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Ready Orders -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Siap Disajikan</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ $readyOrders }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Completed Today -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Selesai Hari Ini</p>
                    <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $completedToday }}</p>
                </div>
                <div class="bg-indigo-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert for New Orders -->
    @if($newOrders > 0)
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded" role="alert">
            <div class="flex items-center">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <div>
                    <p class="font-bold">Ada {{ $newOrders }} pesanan baru menunggu!</p>
                    <p class="text-sm">Silakan cek Kitchen Display untuk memulai memasak.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Status Overview -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4">Status Overview</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-red-500 rounded-full mr-3"></div>
                    <span class="text-gray-700">Pesanan Baru (Menunggu Diproses)</span>
                </div>
                <span class="font-bold text-red-600">{{ $newOrders }}</span>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-yellow-500 rounded-full mr-3"></div>
                    <span class="text-gray-700">Sedang Dimasak</span>
                </div>
                <span class="font-bold text-yellow-600">{{ $cookingOrders }}</span>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-500 rounded-full mr-3"></div>
                    <span class="text-gray-700">Siap Disajikan (Menunggu Waiter)</span>
                </div>
                <span class="font-bold text-green-600">{{ $readyOrders }}</span>
            </div>
            <div class="flex items-center justify-between border-t pt-3">
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-indigo-500 rounded-full mr-3"></div>
                    <span class="text-gray-700 font-semibold">Total Selesai Hari Ini</span>
                </div>
                <span class="font-bold text-indigo-600">{{ $completedToday }}</span>
            </div>
        </div>
    </div>

    <!-- Quick Action -->
    <div class="grid grid-cols-1 gap-6">
        <a href="{{ route('kitchen.orders.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg shadow-md p-8 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Buka</p>
                    <p class="text-2xl font-bold mt-1">Kitchen Display System</p>
                    <p class="text-sm opacity-90 mt-2">Lihat dan kelola semua pesanan yang perlu diproses</p>
                </div>
                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </a>
    </div>

    <!-- Info -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="text-sm text-blue-700">
                <p class="font-semibold mb-1">Tips:</p>
                <ul class="list-disc list-inside space-y-1">
                    <li>Kitchen Display System akan auto-refresh setiap 30 detik</li>
                    <li>Klik "Mulai Masak" untuk memindahkan pesanan ke kolom Cooking</li>
                    <li>Klik "Selesai Masak" ketika makanan sudah siap disajikan</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
