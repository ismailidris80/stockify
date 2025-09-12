<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Tampilkan daftar barang.
     */
    public function index(Request $request)
    {
        $query = Barang::query();
        
        // Pencarian berdasarkan nama atau kode barang
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }
        
        // Filter berdasarkan status stok
        if ($request->has('stock_status') && !empty($request->stock_status)) {
            switch ($request->stock_status) {
                case 'low':
                    $query->where('stok', '<', 10)->where('stok', '>', 0);
                    break;
                case 'out':
                    $query->where('stok', 0);
                    break;
                case 'safe':
                    $query->where('stok', '>=', 10);
                    break;
            }
        }

        $barangs = $query->paginate(10);
        return view('barang.index', compact('barangs'));
    }

    /**
     * Tampilkan form tambah barang.
     */
    public function create()
    {
        return view('barang.create');
    }

    /**
     * Simpan barang baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs',
            'nama_barang' => 'required',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'satuan' => 'required',
        ]);

        $barang = Barang::create($request->all());

        // Catat transaksi masuk awal jika stok > 0
        if ($barang->stok > 0) {
            $barang->updateStock('masuk', $barang->stok, $barang->harga, 'Stok awal');
        }

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail barang.
     */
    public function show(Barang $barang)
    {
        return view('barang.show', compact('barang'));
    }

    /**
     * Tampilkan form edit barang.
     */
    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    /**
     * Update data barang di database.
     */
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $barang->id, // ✔ validasi unik saat update
            'nama_barang' => 'required',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'satuan' => 'required',
        ]);

        $oldStock = $barang->stok;
        $newStock = $request->stok;
        
        // Update semua field termasuk harga
        $barang->update([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'stok' => $newStock,
            'harga' => $request->harga,
            'satuan' => $request->satuan,
        ]);

        // Catat transaksi jika ada perubahan stok
        if ($newStock != $oldStock) {
            $difference = abs($newStock - $oldStock);
            $type = $newStock > $oldStock ? 'masuk' : 'keluar';
            $description = $newStock > $oldStock ? 'Penambahan stok manual' : 'Pengurangan stok manual';
            
            $barang->updateStock($type, $difference, $barang->harga, $description);
        }

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * Hapus barang dari database.
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil dihapus!');
    }
}
