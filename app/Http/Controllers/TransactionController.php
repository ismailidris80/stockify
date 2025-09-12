<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Barang;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    /**
     * Tampilkan daftar transaksi
     */
    public function index()
    {
        $transactions = Transaction::with('barang')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('transactions.index', compact('transactions'));
    }

    /**
     * Tampilkan form tambah transaksi masuk
     */
    public function createMasuk()
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        return view('transactions.create-masuk', compact('barangs'));
    }

    /**
     * Tampilkan form tambah transaksi keluar
     */
    public function createKeluar()
    {
        $barangs = Barang::where('stok', '>', 0)->orderBy('nama_barang')->get();
        return view('transactions.create-keluar', compact('barangs'));
    }

    /**
     * Simpan transaksi masuk
     */
    public function storeMasuk(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'reference' => 'nullable|string|max:100'
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // Update stok dan catat transaksi
        $barang->updateStock('masuk', $request->quantity, $request->price, $request->description, $request->reference);

        return redirect()->route('transactions.index')
                         ->with('success', 'Transaksi masuk berhasil dicatat!');
    }

    /**
     * Simpan transaksi keluar
     */
    public function storeKeluar(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'reference' => 'nullable|string|max:100'
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // Validasi stok cukup
        if ($barang->stok < $request->quantity) {
            return back()->withErrors([
                'quantity' => 'Stok tidak cukup. Stok tersedia: ' . $barang->stok
            ])->withInput();
        }

        // Update stok dan catat transaksi
        $barang->updateStock('keluar', $request->quantity, $request->price, $request->description, $request->reference);

        return redirect()->route('transactions.index')
                         ->with('success', 'Transaksi keluar berhasil dicatat!');
    }

    /**
     * Tampilkan detail transaksi
     */
    public function show(Transaction $transaction)
    {
        $transaction->load('barang');
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Hapus transaksi (dengan mengembalikan stok)
     */
    public function destroy(Transaction $transaction)
    {
        $barang = $transaction->barang;
        
        // Kembalikan stok
        if ($transaction->type === 'masuk') {
            $barang->stok -= $transaction->quantity;
        } else {
            $barang->stok += $transaction->quantity;
        }
        
        $barang->save();
        $transaction->delete();

        return redirect()->route('transactions.index')
                         ->with('success', 'Transaksi berhasil dihapus dan stok dikembalikan!');
    }

    /**
     * Export nota transaksi ke PDF
     */
    public function exportNotaPDF(Transaction $transaction)
    {
        $transaction->load('barang');
        
        $pdf = Pdf::loadView('transactions.pdf.nota', [
            'transaction' => $transaction
        ]);
        
        $filename = 'nota-transaksi-' . $transaction->id . '-' . now()->format('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }
}
