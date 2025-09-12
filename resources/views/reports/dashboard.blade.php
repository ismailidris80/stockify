@extends('layouts.dashboard')

@section('title', 'Dashboard Inventory')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Dashboard Inventory</h2>
    <p class="text-gray-600">Overview sistem inventory Anda</p>
</div>

<!-- Statistik Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Barang -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-gray-600">Total Barang</h3>
                <p class="text-2xl font-bold text-gray-900">{{ $totalBarang }}</p>
            </div>
        </div>
    </div>

    <!-- Total Stok -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-gray-600">Total Stok</h3>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($totalStok) }}</p>
            </div>
        </div>
    </div>

    <!-- Nilai Stok -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-gray-600">Nilai Stok</h3>
                <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Stok Rendah -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-gray-600">Stok Rendah</h3>
                <p class="text-2xl font-bold text-gray-900">{{ $lowStockItems }}</p>
                <p class="text-sm text-yellow-600">Perlu restock</p>
            </div>
        </div>
    </div>
</div>

<!-- Transaksi Hari Ini -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Transaksi Hari Ini</h3>
        <div class="text-center">
            <p class="text-3xl font-bold text-blue-600">{{ $transaksiHariIni }}</p>
            <p class="text-sm text-gray-600">Total transaksi</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Barang Masuk</h3>
        <div class="text-center">
            <p class="text-3xl font-bold text-green-600">{{ $transaksiMasukHariIni }}</p>
            <p class="text-sm text-gray-600">Transaksi masuk</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Barang Keluar</h3>
        <div class="text-center">
            <p class="text-3xl font-bold text-red-600">{{ $transaksiKeluarHariIni }}</p>
            <p class="text-sm text-gray-600">Transaksi keluar</p>
        </div>
    </div>
</div>

<!-- Transaksi Bulan Ini -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Transaksi Bulan Ini</h3>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="text-center">
            <p class="text-2xl font-bold text-gray-900">{{ $transaksiBulanIni }}</p>
            <p class="text-sm text-gray-600">Total Transaksi</p>
        </div>
        <div class="text-center">
            <p class="text-2xl font-bold text-green-600">Rp {{ number_format($totalNilaiMasuk, 0, ',', '.') }}</p>
            <p class="text-sm text-gray-600">Nilai Masuk</p>
        </div>
        <div class="text-center">
            <p class="text-2xl font-bold text-red-600">Rp {{ number_format($totalNilaiKeluar, 0, ',', '.') }}</p>
            <p class="text-sm text-gray-600">Nilai Keluar</p>
        </div>
        <div class="text-center">
            @php
                $profit = $totalNilaiKeluar - $totalNilaiMasuk;
                $profitColor = $profit >= 0 ? 'text-green-600' : 'text-red-600';
            @endphp
            <p class="text-2xl font-bold {{ $profitColor }}">Rp {{ number_format($profit, 0, ',', '.') }}</p>
            <p class="text-sm text-gray-600">Profit</p>
        </div>
    </div>
</div>

<!-- Notifikasi Stok Rendah -->
@if($lowStockItems > 0)
<div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
    <div class="flex">
        <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
        </div>
        <div class="ml-3">
            <p class="text-sm text-yellow-700">
                <strong>Peringatan:</strong> Terdapat {{ $lowStockItems }} barang dengan stok rendah yang perlu diperhatikan.
                <a href="{{ route('barang.index') }}?stock_status=low" class="font-medium underline text-yellow-700 hover:text-yellow-600">
                    Lihat daftar barang stok rendah
                </a>
            </p>
        </div>
    </div>
</div>
@endif

<!-- Quick Actions -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('barang.index') }}" class="p-4 bg-blue-100 rounded-lg text-center hover:bg-blue-200 transition">
            <svg class="w-8 h-8 text-blue-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
            <p class="text-sm font-medium text-blue-600">Kelola Barang</p>
        </a>
        
        <a href="{{ route('reports.stock') }}" class="p-4 bg-green-100 rounded-lg text-center hover:bg-green-200 transition">
            <svg class="w-8 h-8 text-green-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
            <p class="text-sm font-medium text-green-600">Laporan Stok</p>
        </a>
        
        <a href="{{ route('reports.transaction') }}" class="p-4 bg-purple-100 rounded-lg text-center hover:bg-purple-200 transition">
            <svg class="w-8 h-8 text-purple-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
            <p class="text-sm font-medium text-purple-600">Laporan Transaksi</p>
        </a>
        
        <a href="{{ route('reports.trend') }}" class="p-4 bg-orange-100 rounded-lg text-center hover:bg-orange-200 transition">
            <svg class="w-8 h-8 text-orange-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
            </svg>
            <p class="text-sm font-medium text-orange-600">Trend Stok</p>
        </a>
    </div>
</div>
@endsection
