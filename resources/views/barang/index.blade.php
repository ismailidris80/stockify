@extends('layouts.dashboard')

@section('title', 'Kelola Barang')

@section('content')
    <!-- Header dengan tombol dan judul -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 md:mb-0">Daftar Barang</h2>
        
        <div class="flex flex-col sm:flex-row gap-3">
            <!-- Tombol tambah barang -->
            <a href="{{ route('barang.create') }}" 
               class="flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Tambah Barang
            </a>
        </div>
    </div>

    <!-- Alert sukses -->
    @if(session('success'))
        <div class="p-4 mb-6 text-sm text-green-800 bg-green-100 rounded-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    <!-- Form Pencarian dan Filter -->
    <div class="mb-4">
        <form action="{{ route('barang.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Pencarian -->
            <div>
                <input type="text" name="search" placeholder="Cari barang (nama/kode)..." 
                       class="border border-gray-300 rounded-lg p-2 w-full" 
                       value="{{ request('search') }}">
            </div>
            
            <!-- Filter Status Stok -->
            <div>
                <select name="stock_status" class="border border-gray-300 rounded-lg p-2 w-full">
                    <option value="">Semua Status Stok</option>
                    <option value="safe" {{ request('stock_status') == 'safe' ? 'selected' : '' }}>Stok Aman (≥10)</option>
                    <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Stok Rendah (1-9)</option>
                    <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Stok Habis (0)</option>
                </select>
            </div>
            
            <!-- Tombol -->
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                    Terapkan
                </button>
                <a href="{{ route('barang.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Card untuk tabel -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Data Barang</h3>
        </div>

        <!-- Tabel barang -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-700">
                <thead class="text-xs uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-3">Kode Barang</th>
                        <th class="px-6 py-3">Nama Barang</th>
                        <th class="px-6 py-3 text-right">Stok</th>
                        <th class="px-6 py-3 text-right">Harga</th>
                        <th class="px-6 py-3">Satuan</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($barangs as $barang)
                        <tr class="bg-white hover:bg-gray-50">
                            <td class="px-6 py-4 font-mono text-sm text-gray-600">
                                {{ $barang->kode_barang }}
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $barang->nama_barang }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="px-2 py-1 text-xs font-medium rounded-full 
                                    {{ $barang->stok > 10 ? 'bg-green-100 text-green-800' : 
                                       ($barang->stok > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ $barang->stok }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-gray-900">
                                Rp {{ number_format($barang->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                    {{ $barang->satuan }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center space-x-2">
                                    <a href="{{ route('barang.edit', $barang->id) }}" 
                                       class="p-2 text-blue-600 hover:text-blue-900"
                                       title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" 
                                          onsubmit="return confirm('Yakin hapus barang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-2 text-red-600 hover:text-red-900"
                                                title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-16"/>
                                    </svg>
                                    <p class="text-lg font-medium">Belum ada data barang</p>
                                    <p class="text-sm">Klik tombol "Tambah Barang" untuk menambahkan data</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($barangs->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $barangs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
