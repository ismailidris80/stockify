<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\StockExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    /**
     * Dashboard dengan statistik
     */
    public function dashboard()
    {
        $totalBarang = Barang::count();
        $totalStok = Barang::sum('stok');
        $totalNilaiStok = Barang::sum(\DB::raw('stok * harga'));
        
        $lowStockItems = Barang::lowStock()->count();
        
        // Transaksi hari ini
        $today = Carbon::today();
        $transaksiHariIni = Transaction::whereDate('created_at', $today)->count();
        $transaksiMasukHariIni = Transaction::whereDate('created_at', $today)->masuk()->count();
        $transaksiKeluarHariIni = Transaction::whereDate('created_at', $today)->keluar()->count();

        // Transaksi bulan ini
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        
        $transaksiBulanIni = Transaction::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
        $totalNilaiMasuk = Transaction::whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->masuk()
            ->sum(\DB::raw('quantity * price'));
            
        $totalNilaiKeluar = Transaction::whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->keluar()
            ->sum(\DB::raw('quantity * price'));

        return view('reports.dashboard', compact(
            'totalBarang',
            'totalStok',
            'totalNilaiStok',
            'lowStockItems',
            'transaksiHariIni',
            'transaksiMasukHariIni',
            'transaksiKeluarHariIni',
            'transaksiBulanIni',
            'totalNilaiMasuk',
            'totalNilaiKeluar'
        ));
    }

    /**
     * Laporan stok barang
     */
    public function stockReport(Request $request)
    {
        $query = Barang::query();
        
        // Filter stok rendah
        if ($request->has('low_stock')) {
            $query->lowStock();
        }
        
        // Filter berdasarkan status stok
        if ($request->has('stock_status')) {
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

        $barangs = $query->orderBy('stok')->get();

        return view('reports.stock', compact('barangs'));
    }

    /**
     * Laporan transaksi
     */
    public function transactionReport(Request $request)
    {
        $query = Transaction::with('barang');
        
        // Filter berdasarkan tanggal
        if ($request->has('start_date') && $request->has('end_date')) {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $query->whereBetween('created_at', [$startDate, $endDate]);
        } else {
            // Default: bulan ini
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth();
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }
        
        // Filter berdasarkan jenis transaksi
        if ($request->has('type') && in_array($request->type, ['masuk', 'keluar'])) {
            $query->where('type', $request->type);
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();
        
        $totalMasuk = $transactions->where('type', 'masuk')->sum('quantity');
        $totalKeluar = $transactions->where('type', 'keluar')->sum('quantity');
        $totalNilaiMasuk = $transactions->where('type', 'masuk')->sum(function($transaction) {
            return $transaction->quantity * $transaction->price;
        });
        $totalNilaiKeluar = $transactions->where('type', 'keluar')->sum(function($transaction) {
            return $transaction->quantity * $transaction->price;
        });

        return view('reports.transaction', compact(
            'transactions',
            'totalMasuk',
            'totalKeluar',
            'totalNilaiMasuk',
            'totalNilaiKeluar'
        ));
    }

    /**
     * Laporan trend stok
     */
    public function stockTrendReport()
    {
        // Data untuk 30 hari terakhir
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();
        
        $dates = [];
        $stockData = [];
        
        $barangs = Barang::all();
        
        foreach ($barangs as $barang) {
            $stockData[$barang->nama_barang] = [];
            
            for ($i = 0; $i <= 30; $i++) {
                $date = $startDate->copy()->addDays($i);
                $dates[] = $date->format('Y-m-d');
                
                // Untuk simplicity, kita asumsikan stok konstan (dalam real app, perlu history tracking)
                $stockData[$barang->nama_barang][$date->format('Y-m-d')] = $barang->stok;
            }
        }

        return view('reports.trend', compact('barangs', 'dates', 'stockData'));
    }

    /**
     * Export laporan stok ke PDF
     */
    public function exportStockPDF()
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        
        // Hitung total nilai stok
        $totalNilaiStok = $barangs->sum(function($barang) {
            return $barang->stok * $barang->harga;
        });
        
        $pdf = Pdf::loadView('reports.pdf.stock', [
            'barangs' => $barangs,
            'totalNilaiStok' => $totalNilaiStok,
            'tanggal' => now()->format('d F Y')
        ]);
        
        return $pdf->download('laporan-stok-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export laporan stok ke Excel
     */
    public function exportStockExcel()
    {
        return Excel::download(new StockExport, 'laporan-stok-' . now()->format('Y-m-d') . '.xlsx');
    }

    /**
     * Export laporan transaksi ke Excel
     */
    public function exportTransactionExcel(Request $request)
    {
        // TODO: Implement Excel export menggunakan Laravel Excel
        return response()->json(['message' => 'Excel export akan diimplementasikan']);
    }
}
