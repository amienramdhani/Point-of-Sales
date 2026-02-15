@extends('layouts.app-dashboard')

@section('title', 'Edit Meja')
@section('page-title', 'Edit Meja')

@section('sidebar')
    <x-sidebar.admin-sidebar />
@endsection

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.tables.index') }}" class="text-indigo-600 hover:text-indigo-900 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Meja
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.tables.update', $table) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nomor Meja -->
                <div>
                    <label for="table_number" class="block text-sm font-medium text-gray-700 mb-2">Nomor Meja *</label>
                    <input type="text" name="table_number" id="table_number" value="{{ old('table_number', $table->table_number) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('table_number') border-red-500 @enderror"
                        placeholder="Contoh: 1, VIP-1, A1" required>
                    @error('table_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kapasitas -->
                <div>
                    <label for="capacity" class="block text-sm font-medium text-gray-700 mb-2">Kapasitas (Orang) *</label>
                    <input type="number" name="capacity" id="capacity" value="{{ old('capacity', $table->capacity) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('capacity') border-red-500 @enderror"
                        placeholder="4" min="1" max="50" required>
                    @error('capacity')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Lokasi -->
                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Lokasi</label>
                    <select name="location" id="location"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('location') border-red-500 @enderror">
                        <option value="">Pilih Lokasi</option>
                        <option value="Indoor" {{ old('location', $table->location) == 'Indoor' ? 'selected' : '' }}>Indoor</option>
                        <option value="Outdoor" {{ old('location', $table->location) == 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
                        <option value="VIP" {{ old('location', $table->location) == 'VIP' ? 'selected' : '' }}>VIP</option>
                        <option value="Smoking Area" {{ old('location', $table->location) == 'Smoking Area' ? 'selected' : '' }}>Smoking Area</option>
                    </select>
                    @error('location')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                    <select name="status" id="status" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('status') border-red-500 @enderror">
                        <option value="available" {{ old('status', $table->status) == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="occupied" {{ old('status', $table->status) == 'occupied' ? 'selected' : '' }}>Terisi</option>
                        <option value="reserved" {{ old('status', $table->status) == 'reserved' ? 'selected' : '' }}>Reservasi</option>
                        <option value="cleaning" {{ old('status', $table->status) == 'cleaning' ? 'selected' : '' }}>Dibersihkan</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Catatan -->
            <div class="mt-6">
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                <textarea name="notes" id="notes" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('notes') border-red-500 @enderror"
                    placeholder="Catatan khusus untuk meja ini...">{{ old('notes', $table->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status Aktif -->
            <div class="mt-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $table->is_active) ? 'checked' : '' }}
                        class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    <span class="ml-2 text-sm text-gray-700">Meja Aktif</span>
                </label>
            </div>

            <!-- Buttons -->
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.tables.index') }}"
                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Update Meja
                </button>
            </div>
        </form>
    </div>
@endsection
