@extends('layouts.dashboard')

@section('title', 'Laporan Stok Barang')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Laporan Stok Barang</h2>
    <p class="text-gray-600">Monitor stok barang dan status inventory</p>
</div>

<!-- Filter Section -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Filter Laporan</h3>
    <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Status Stok</label>
            <select name="stock_status" class="w-full border-gray-300 rounded-md shadow-sm">
                <option value="">Semua Status</option>
                <option value="safe" {{ request('stock_status') == 'safe' ? 'selected' : '' }}>Stok Aman (≥10)</option>
                <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Stok Rendah (1-9)</option>
                <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Stok Habis (0)</option>
            </select>
        </div>
        <div class="flex items-end">
            <div class="flex items-center">
                <input type="checkbox" id="low_stock" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }} 
                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                <label for="low_stock" class="ml-2 text-sm text-gray-700">Tampilkan stok rendah saja</label>
            </div>
        </div>
        <div class="flex items-end space-x-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                Terapkan Filter
            </button>
            <a href="{{ route('reports.stock') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-2xl font-bold text-gray-900">{{ $barangs->count() }}</p>
        <p class="text-sm text-gray-600">Total Barang</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-2xl font-bold text-green-600">
            {{ $barangs->where('stok_status_color', 'green')->count() }}
        </p>
        <p class="text-sm text-gray-600">Stok Aman</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-2xl font-bold text-yellow-600">
            {{ $barangs->where('stok_status_color', 'yellow')->count() }}
        </p>
        <p class="text-sm text-gray-600">Stok Rendah</p>
    </div>
</div>

<!-- Stok Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-700">
            <thead class="text-xs uppercase bg-gray-100">
                <tr>
                    <th class="px-6 py-3">Kode Barang</th>
                    <th class="px-6 py-3">Nama Barang</th>
                    <th class="px-6 py-3 text-right">Stok</th>
                    <th class="px-6 py-3 text-right">Harga</th>
                    <th class="px-6 py-3">Satuan</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Nilai Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barangs as $barang)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-mono">{{ $barang->kode_barang }}</td>
                        <td class="px-6 py-4">{{ $barang->nama_barang }}</td>
                        <td class="px-6 py-4 text-right font-mono">{{ number_format($barang->stok) }}</td>
                        <td class="px-6 py-4 text-right font-mono">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">{{ $barang->satuan }}</td>
                        <td class="px-6 py-4">
                            @php
                                $statusColor = [
                                    'green' => 'bg-green-100 text-green-800',
                                    'yellow' => 'bg-yellow-100 text-yellow-800',
                                    'red' => 'bg-red-100 text-red-800'
                                ][$barang->stock_status_color];
                            @endphp
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $statusColor }}">
                                {{ $barang->stock_status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-mono">
                            Rp {{ number_format($barang->stok * $barang->harga, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            Tidak ada data barang
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot class="bg-gray-100">
                <tr>
                    <td colspan="6" class="px-6 py-3 text-right font-semibold">Total Nilai Stok:</td>
                    <td class="px-6 py-3 text-right font-mono font-semibold">
                        Rp {{ number_format($barangs->sum(fn($b) => $b->stok * $b->harga), 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Export Buttons -->
<div class="mt-6 flex justify-end space-x-4">
    <a href="{{ route('reports.export.stock-pdf') }}" 
       class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition flex items-center">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        Export PDF
    </a>
    <a href="{{ route('reports.export.stock-excel') }}" 
       class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition flex items-center">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        Export Excel
    </a>
</div>
@endsection
