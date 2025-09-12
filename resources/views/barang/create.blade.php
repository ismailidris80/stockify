@extends('layouts.dashboard')

@section('title', 'Tambah Barang')

@section('content')
<div class="p-6 bg-white rounded-lg shadow-md">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tambah Barang</h2>
        <a href="{{ route('barang.index') }}" 
           class="flex items-center px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    <!-- Form -->
    <form action="{{ route('barang.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Kode Barang -->
            <div>
                <label for="kode_barang" class="block mb-2 text-sm font-medium text-gray-900">
                    Kode Barang *
                </label>
                <input type="text" name="kode_barang" id="kode_barang" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Masukkan kode barang" required>
            </div>

            <!-- Nama Barang -->
            <div>
                <label for="nama_barang" class="block mb-2 text-sm font-medium text-gray-900">
                    Nama Barang *
                </label>
                <input type="text" name="nama_barang" id="nama_barang" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Masukkan nama barang" required>
            </div>

            <!-- Stok -->
            <div>
                <label for="stok" class="block mb-2 text-sm font-medium text-gray-900">
                    Stok *
                </label>
                <input type="number" name="stok" id="stok" min="0"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                       placeholder="0" required>
            </div>

            <!-- Harga -->
            <div>
                <label for="harga" class="block mb-2 text-sm font-medium text-gray-900">
                    Harga (Rp) *
                </label>
                <input type="number" name="harga" id="harga" min="0" step="0.01"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                       placeholder="0" required>
            </div>

            <!-- Satuan -->
            <div>
                <label for="satuan" class="block mb-2 text-sm font-medium text-gray-900">
                    Satuan *
                </label>
                <input type="text" name="satuan" id="satuan" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Contoh: pcs, kg, unit" required>
            </div>
        </div>

        <!-- Tombol -->
        <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
            <a href="{{ route('barang.index') }}" 
               class="px-6 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">
                Batal
            </a>
            <button type="submit" 
                    class="flex items-center px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Barang
            </button>
        </div>
    </form>
</div>
@endsection
