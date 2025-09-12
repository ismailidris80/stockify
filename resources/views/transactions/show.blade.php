@extends('layouts.dashboard')

@section('title', 'Detail Transaksi')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Detail Transaksi</h2>
        <p class="text-gray-600">Informasi lengkap transaksi</p>
    </div>

    <!-- Transaction Details Card -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Basic Info -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Transaksi</h3>
                <div class="space-y-3">
                    <div>
                        <span class="text-sm font-medium text-gray-600">Tanggal:</span>
                        <p class="text-gray-900">{{ $transaction->created_at->format('d F Y H:i') }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Jenis:</span>
                        @if($transaction->type === 'masuk')
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                Barang Masuk
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">
                                Barang Keluar
                            </span>
                        @endif
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Referensi:</span>
                        <p class="text-gray-900">{{ $transaction->reference ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Item Info -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Barang</h3>
                <div class="space-y-3">
                    <div>
                        <span class="text-sm font-medium text-gray-600">Nama Barang:</span>
                        <p class="text-gray-900">{{ $transaction->barang->nama_barang }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Kode Barang:</span>
                        <p class="text-gray-900 font-mono">{{ $transaction->barang->kode_barang }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Jumlah:</span>
                        <p class="text-gray-900 font-mono">{{ number_format($transaction->quantity) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Price Info -->
        <div class="mt-6 pt-6 border-t border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Harga</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <span class="text-sm font-medium text-gray-600">Harga Satuan:</span>
                    <p class="text-gray-900 font-mono">Rp {{ number_format($transaction->price, 0, ',', '.') }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-600">Total Nilai:</span>
                    <p class="text-gray-900 font-mono font-semibold">
                        Rp {{ number_format($transaction->quantity * $transaction->price, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Description -->
        @if($transaction->description)
        <div class="mt-6 pt-6 border-t border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Keterangan</h3>
            <p class="text-gray-700 bg-gray-50 p-4 rounded-md">{{ $transaction->description }}</p>
        </div>
        @endif
    </div>

    <!-- Action Buttons -->
    <div class="flex justify-end space-x-3">
        <a href="{{ route('transactions.index') }}" 
           class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
            Kembali ke Daftar
        </a>
        <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" 
              onsubmit="return confirm('Yakin hapus transaksi ini? Stok akan dikembalikan.')">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition">
                Hapus Transaksi
            </button>
        </form>
        <a href="{{ route('transactions.export.pdf', $transaction->id) }}" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
            Cetak PDF
        </a>
    </div>
</div>
@endsection
