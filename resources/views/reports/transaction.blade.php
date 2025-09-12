@extends('layouts.dashboard')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Laporan Transaksi</h2>
    <p class="text-gray-600">Monitor semua transaksi masuk dan keluar</p>
</div>

<!-- Filter Section -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Filter Transaksi</h3>
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" 
                   class="w-full border-gray-300 rounded-md shadow-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" 
                   class="w-full border-gray-300 rounded-md shadow-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Transaksi</label>
            <select name="type" class="w-full border-gray-300 rounded-md shadow-sm">
                <option value="">Semua Jenis</option>
                <option value="masuk" {{ request('type') == 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
                <option value="keluar" {{ request('type') == 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
            </select>
        </div>
        <div class="flex items-end space-x-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                Terapkan Filter
            </button>
            <a href="{{ route('reports.transaction') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-2xl font-bold text-gray-900">{{ $transactions->count() }}</p>
        <p class="text-sm text-gray-600">Total Transaksi</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-2xl font-bold text-green-600">{{ $totalMasuk }}</p>
        <p class="text-sm text-gray-600">Barang Masuk</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-2xl font-bold text-red-600">{{ $totalKeluar }}</p>
        <p class="text-sm text-gray-600">Barang Keluar</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        @php
            $profit = $totalNilaiKeluar - $totalNilaiMasuk;
            $profitColor = $profit >= 0 ? 'text-green-600' : 'text-red-600';
        @endphp
        <p class="text-2xl font-bold {{ $profitColor }}">Rp {{ number_format($profit, 0, ',', '.') }}</p>
        <p class="text-sm text-gray-600">Profit</p>
    </div>
</div>

<!-- Value Summary -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-green-50 rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-green-800 mb-2">Total Nilai Masuk</h3>
        <p class="text-2xl font-bold text-green-600">
            Rp {{ number_format($totalNilaiMasuk, 0, ',', '.') }}
        </p>
    </div>
    <div class="bg-red-50 rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-red-800 mb-2">Total Nilai Keluar</h3>
        <p class="text-2xl font-bold text-red-600">
            Rp {{ number_format($totalNilaiKeluar, 0, ',', '.') }}
        </p>
    </div>
</div>

<!-- Transactions Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-700">
            <thead class="text-xs uppercase bg-gray-100">
                <tr>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Barang</th>
                    <th class="px-6 py-3">Jenis</th>
                    <th class="px-6 py-3 text-right">Qty</th>
                    <th class="px-6 py-3 text-right">Harga</th>
                    <th class="px-6 py-3 text-right">Total</th>
                    <th class="px-6 py-3">Referensi</th>
                    <th class="px-6 py-3">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $transaction)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $transaction->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $transaction->barang->nama_barang }}</div>
                            <div class="text-sm text-gray-500">
                                {{ $transaction->barang->kode_barang }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($transaction->type === 'masuk')
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                    Masuk
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">
                                    Keluar
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right font-mono">
                            {{ number_format($transaction->quantity) }}
                        </td>
                        <td class="px-6 py-4 text-right font-mono">
                            Rp {{ number_format($transaction->price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-right font-mono font-semibold">
                            Rp {{ number_format($transaction->quantity * $transaction->price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $transaction->reference ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $transaction->description ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                            Tidak ada data transaksi
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination atau info jika banyak data -->
@if($transactions->count() > 0)
<div class="mt-4 text-sm text-gray-600">
    Menampilkan {{ $transactions->count() }} transaksi
</div>
@endif

<!-- Export Button -->
<div class="mt-6 flex justify-end">
    <a href="{{ route('reports.export.transaction-excel') }}" 
       class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition flex items-center">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        Export Excel
    </a>
</div>
@endsection
