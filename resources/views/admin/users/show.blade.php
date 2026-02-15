@extends('layouts.app-dashboard')

@section('title', 'Detail User')
@section('page-title', 'Detail User')

@section('sidebar')
    <x-sidebar.admin-sidebar />
@endsection

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="text-indigo-600 hover:text-indigo-900 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- User Profile -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="text-center">
                    <div class="mx-auto h-24 w-24 rounded-full bg-indigo-600 flex items-center justify-center text-white text-4xl font-bold mb-4">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-gray-600 mt-1">{{ $user->email }}</p>

                    @php
                        $role = $user->getRoleNames()->first();
                        $roleColors = [
                            'admin' => 'purple',
                            'kasir' => 'green',
                            'waiter' => 'blue',
                            'kitchen' => 'yellow',
                        ];
                        $color = $roleColors[$role] ?? 'gray';
                    @endphp

                    <span class="inline-block mt-3 px-4 py-2 rounded-full bg-{{ $color }}-100 text-{{ $color }}-800 text-sm font-semibold">
                        {{ ucfirst($role) }}
                    </span>

                    <div class="mt-4">
                        @if($user->is_active)
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-red-100 text-red-800 text-sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Nonaktif
                            </span>
                        @endif
                    </div>
                </div>

                <div class="mt-6 border-t pt-6 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">No. Telepon</span>
                        <span class="text-sm font-medium">{{ $user->phone ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Terdaftar</span>
                        <span class="text-sm font-medium">{{ $user->created_at->format('d M Y') }}</span>
                    </div>
                    @if($user->address)
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Alamat</p>
                            <p class="text-sm font-medium">{{ $user->address }}</p>
                        </div>
                    @endif
                </div>

                <!-- Actions -->
                <div class="mt-6 pt-6 border-t space-y-2">
                    <a href="{{ route('admin.users.edit', $user) }}"
                        class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white text-center py-2 rounded-lg">
                        Edit User
                    </a>

                    @if($user->id !== auth()->id())
                        <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="block w-full {{ $user->is_active ? 'bg-orange-600 hover:bg-orange-700' : 'bg-green-600 hover:bg-green-700' }} text-white text-center py-2 rounded-lg">
                                {{ $user->is_active ? 'Nonaktifkan User' : 'Aktifkan User' }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistics & Activity -->
        <div class="lg:col-span-2 space-y-6">
            @if(!empty($stats))
                <!-- Statistics -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold mb-4">Statistik</h3>

                    @if($user->hasRole('waiter'))
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-blue-50 rounded-lg p-4">
                                <p class="text-sm text-gray-600">Total Pesanan</p>
                                <p class="text-2xl font-bold text-blue-600 mt-1">{{ $stats['total_orders'] }}</p>
                            </div>
                            <div class="bg-yellow-50 rounded-lg p-4">
                                <p class="text-sm text-gray-600">Pesanan Aktif</p>
                                <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $stats['active_orders'] }}</p>
                            </div>
                            <div class="bg-green-50 rounded-lg p-4">
                                <p class="text-sm text-gray-600">Selesai</p>
                                <p class="text-2xl font-bold text-green-600 mt-1">{{ $stats['completed_orders'] }}</p>
                            </div>
                        </div>
                    @elseif($user->hasRole('kasir'))
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-green-50 rounded-lg p-4">
                                <p class="text-sm text-gray-600">Total Penjualan</p>
                                <p class="text-xl font-bold text-green-600 mt-1">Rp {{ number_format($stats['total_sales'], 0, ',', '.') }}</p>
                            </div>
                            <div class="bg-blue-50 rounded-lg p-4">
                                <p class="text-sm text-gray-600">Total Transaksi</p>
                                <p class="text-2xl font-bold text-blue-600 mt-1">{{ $stats['total_transactions'] }}</p>
                            </div>
                            <div class="bg-purple-50 rounded-lg p-4">
                                <p class="text-sm text-gray-600">Transaksi Hari Ini</p>
                                <p class="text-2xl font-bold text-purple-600 mt-1">{{ $stats['today_transactions'] }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- User Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Informasi User</h3>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Nama Lengkap</p>
                            <p class="font-semibold">{{ $user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Email</p>
                            <p class="font-semibold">{{ $user->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">No. Telepon</p>
                            <p class="font-semibold">{{ $user->phone ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Role</p>
                            <p class="font-semibold">{{ ucfirst($user->getRoleNames()->first()) }}</p>
                        </div>
                    </div>

                    @if($user->address)
                        <div>
                            <p class="text-sm text-gray-600">Alamat Lengkap</p>
                            <p class="font-semibold">{{ $user->address }}</p>
                        </div>
                    @endif

                    <div class="border-t pt-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Daftar</p>
                                <p class="font-semibold">{{ $user->created_at->format('d F Y, H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Terakhir Diupdate</p>
                                <p class="font-semibold">{{ $user->updated_at->format('d F Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role Permissions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Hak Akses</h3>

                @php
                    $rolePermissions = [
                        'admin' => [
                            'Akses penuh ke semua fitur',
                            'Manajemen user',
                            'Manajemen kategori & menu',
                            'Manajemen meja',
                            'Lihat semua laporan',
                        ],
                        'kasir' => [
                            'Buat pesanan baru',
                            'Proses pembayaran',
                            'Lihat riwayat transaksi',
                            'Cetak struk',
                        ],
                        'waiter' => [
                            'Buat pesanan baru',
                            'Edit pesanan aktif',
                            'Update status pesanan',
                            'Lihat semua pesanan',
                        ],
                        'kitchen' => [
                            'Lihat pesanan masuk',
                            'Update status masakan',
                            'Kitchen Display System',
                        ],
                    ];

                    $permissions = $rolePermissions[$role] ?? [];
                @endphp

                <ul class="space-y-2">
                    @foreach($permissions as $permission)
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-sm">{{ $permission }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection
