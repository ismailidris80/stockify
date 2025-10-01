@extends('layouts.dashboard')

@section('title', 'Edit Barang')

@section('content')
<div class="p-6 bg-white rounded-lg shadow-md">
    <h2 class="mb-4 text-2xl font-bold">Edit Barang</h2>

    <form action="{{ route('barang.update', $barang->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PATCH')

        <div>
            <label for="kode_barang" class="block text-sm font-medium text-gray-700">Kode Barang</label>
            <input type="text" name="kode_barang" id="kode_barang" 
                   value="{{ $barang->kode_barang }}" 
                   class="w-full border rounded-lg p-2 bg-gray-100" readonly>
        </div>

        <div>
            <label for="nama_barang" class="block text-sm font-medium text-gray-700">Nama Barang</label>
            <input type="text" name="nama_barang" id="nama_barang" 
                   value="{{ $barang->nama_barang }}" 
                   class="w-full border rounded-lg p-2" required>
        </div>

        <div>
            <label for="stok" class="block text-sm font-medium text-gray-700">Stok</label>
            <input type="number" name="stok" id="stok" 
                   value="{{ $barang->stok }}" 
                   class="w-full border rounded-lg p-2" required>
        </div>

        <div>
            <label for="harga" class="block text-sm font-medium text-gray-700">Harga</label>
            <input type="number" name="harga" id="harga" step="0.01"
                   value="{{ $barang->harga }}" 
                   class="w-full border rounded-lg p-2" required>
        </div>

        <div>
            <label for="satuan" class="block text-sm font-medium text-gray-700">Satuan</label>
            <input type="text" name="satuan" id="satuan" 
                   value="{{ $barang->satuan }}" 
                   class="w-full border rounded-lg p-2" required>
        </div>

        <div class="flex space-x-2">
            <button type="submit" 
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Update
            </button>
            <a href="{{ route('barang.index') }}" 
               class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
