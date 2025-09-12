@extends('layouts.dashboard')

@section('title', 'Trend Stok Barang')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Trend Stok Barang</h2>
    <p class="text-gray-600">Monitor pergerakan stok barang dalam 30 hari terakhir</p>
</div>

<!-- Info Section -->
<div class="bg-blue-50 rounded-lg shadow p-6 mb-6">
    <div class="flex items-start">
        <svg class="w-6 h-6 text-blue-600 mr-3 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div>
            <h3 class="text-lg font-semibold text-blue-800">Informasi Trend Stok</h3>
            <p class="text-blue-600 mt-1">
                Grafik ini menunjukkan perkiraan trend stok barang dalam 30 hari terakhir. 
                Data aktual akan terlihat setelah ada transaksi yang tercatat.
            </p>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-2xl font-bold text-gray-900">{{ $barangs->count() }}</p>
        <p class="text-sm text-gray-600">Total Barang</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-2xl font-bold text-green-600">
            {{ $barangs->where('stock_status_color', 'green')->count() }}
        </p>
        <p class="text-sm text-gray-600">Stok Aman</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-2xl font-bold text-yellow-600">
            {{ $barangs->where('stock_status_color', 'yellow')->count() }}
        </p>
        <p class="text-sm text-gray-600">Stok Rendah</p>
    </div>
</div>

<!-- Chart Container -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Grafik Trend Stok</h3>
    
    <!-- Simple Chart using HTML/CSS (for demonstration) -->
    <div class="overflow-x-auto">
        <div class="min-w-full">
            <!-- Chart Header - Dates -->
            <div class="flex mb-2">
                <div class="w-48"></div> <!-- Empty space for item names -->
                @foreach(array_slice($dates, 0, 10) as $date) <!-- Show first 10 dates for simplicity -->
                    <div class="w-16 text-xs text-center text-gray-600 truncate">
                        {{ \Carbon\Carbon::parse($date)->format('d/m') }}
                    </div>
                @endforeach
            </div>

            <!-- Chart Rows -->
            @foreach($barangs->take(5) as $barang) <!-- Show first 5 items for simplicity -->
                <div class="flex items-center mb-3 py-2 border-b">
                    <div class="w-48">
                        <div class="font-medium text-sm">{{ $barang->nama_barang }}</div>
                        <div class="text-xs text-gray-500">
                            Stok: {{ $barang->stok }} {{ $barang->satuan }}
                        </div>
                    </div>
                    
                    @foreach(array_slice($dates, 0, 10) as $date)
                        @php
                            $stockValue = $stockData[$barang->nama_barang][$date] ?? 0;
                            $height = min(40, max(5, $stockValue / max(1, $barang->stok) * 40));
                            $color = match(true) {
                                $stockValue == 0 => 'bg-red-500',
                                $stockValue < 10 => 'bg-yellow-500',
                                default => 'bg-green-500'
                            };
                        @endphp
                        <div class="w-16 flex items-end justify-center">
                            <div class="tooltip" data-tip="Stok: {{ $stockValue }} pada {{ $date }}">
                                <div class="{{ $color }} rounded-t mx-auto" 
                                     style="width: 12px; height: {{ $height }}px;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    @if($barangs->count() > 5)
    <div class="mt-4 text-center text-sm text-gray-600">
        Menampilkan 5 dari {{ $barangs->count() }} barang. 
        <a href="{{ route('reports.stock') }}" class="text-blue-600 hover:underline">
            Lihat semua barang
        </a>
    </div>
    @endif
</div>

<!-- Stock Status Overview -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Stok Barang</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($barangs as $barang)
            <div class="border rounded-lg p-4 hover:shadow-md transition">
                <div class="flex items-start justify-between">
                    <div>
                        <h4 class="font-medium text-gray-900">{{ $barang->nama_barang }}</h4>
                        <p class="text-sm text-gray-500">{{ $barang->kode_barang }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs font-medium rounded-full 
                                {{ $barang->stock_status_color == 'green' ? 'bg-green-100 text-green-800' : 
                                   ($barang->stock_status_color == 'yellow' ? 'bg-yellow-100 text-yellow-800' : 
                                   'bg-red-100 text-red-800') }}">
                        {{ $barang->stock_status }}
                    </span>
                </div>
                
                <div class="mt-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Stok:</span>
                        <span class="font-mono">{{ $barang->stok }} {{ $barang->satuan }}</span>
                    </div>
                    <div class="flex justify-between text-sm mt-1">
                        <span class="text-gray-600">Nilai:</span>
                        <span class="font-mono">Rp {{ number_format($barang->stok * $barang->harga, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Progress bar for stock level -->
                <div class="mt-3">
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        @php
                            $percentage = min(100, ($barang->stok / max(1, $barang->stok + 10)) * 100);
                            $progressColor = match(true) {
                                $barang->stok == 0 => 'bg-red-500',
                                $barang->stok < 10 => 'bg-yellow-500',
                                default => 'bg-green-500'
                            };
                        @endphp
                        <div class="{{ $progressColor }} h-2 rounded-full" 
                             style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- JavaScript for tooltips -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tooltips = document.querySelectorAll('.tooltip');
    
    tooltips.forEach(tooltip => {
        tooltip.addEventListener('mouseenter', function(e) {
            const tip = this.getAttribute('data-tip');
            const tooltipElement = document.createElement('div');
            tooltipElement.className = 'absolute z-10 px-3 py-2 text-sm text-white bg-gray-900 rounded shadow-lg';
            tooltipElement.textContent = tip;
            tooltipElement.style.top = (e.clientY - 40) + 'px';
            tooltipElement.style.left = (e.clientX + 10) + 'px';
            document.body.appendChild(tooltipElement);
            
            this._tooltipElement = tooltipElement;
        });
        
        tooltip.addEventListener('mouseleave', function() {
            if (this._tooltipElement) {
                this._tooltipElement.remove();
            }
        });
    });
});
</script>

<style>
.tooltip {
    position: relative;
    cursor: help;
}
</style>
@endsection
