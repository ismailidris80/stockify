@extends('layouts.dashboard')

@section('title', 'Daftar Transaksi')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Daftar Transaksi</h2>
    <p class="text-gray-600">Monitor semua transaksi masuk dan keluar</p>
</div>

<!-- Button to add new transaction -->
<div class="mb-4">
    <a href="{{ route('transactions.create.masuk') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
        Tambah Transaksi Masuk
    </a>
    <a href="{{ route('transactions.create.keluar') }}" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition">
        Tambah Transaksi Keluar
    </a>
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
                    <th class="px-6 py-3 text-center">Aksi</th>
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
                        <td class="px-6 py-4 text-center">
                            <div class="flex flex-col space-y-2 items-center">
                                <a href="{{ route('transactions.export.pdf', $transaction->id) }}" class="text-green-600 hover:text-green-900 text-sm">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Cetak
                                </a>
                                <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" onsubmit="return confirm('Yakin hapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                            Tidak ada data transaksi
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($transactions->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $transactions->links() }}
    </div>
@endif
@endsection
