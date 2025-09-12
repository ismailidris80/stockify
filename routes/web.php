<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route('reports.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Route untuk barang dengan middleware auth
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('barang', \App\Http\Controllers\BarangController::class);
});

// Route untuk transaksi
Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('transactions')->group(function () {
        Route::get('/', [\App\Http\Controllers\TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/masuk/create', [\App\Http\Controllers\TransactionController::class, 'createMasuk'])->name('transactions.create.masuk');
        Route::get('/keluar/create', [\App\Http\Controllers\TransactionController::class, 'createKeluar'])->name('transactions.create.keluar');
        Route::post('/masuk', [\App\Http\Controllers\TransactionController::class, 'storeMasuk'])->name('transactions.store.masuk');
        Route::post('/keluar', [\App\Http\Controllers\TransactionController::class, 'storeKeluar'])->name('transactions.store.keluar');
        Route::get('/{transaction}', [\App\Http\Controllers\TransactionController::class, 'show'])->name('transactions.show');
        Route::delete('/{transaction}', [\App\Http\Controllers\TransactionController::class, 'destroy'])->name('transactions.destroy');
        Route::get('/{transaction}/export-pdf', [\App\Http\Controllers\TransactionController::class, 'exportNotaPDF'])->name('transactions.export.pdf');
    });
});

// Route untuk reports juga dilindungi
Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('reports')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\ReportController::class, 'dashboard'])->name('reports.dashboard');
        Route::get('/stock', [\App\Http\Controllers\ReportController::class, 'stockReport'])->name('reports.stock');
        Route::get('/transaction', [\App\Http\Controllers\ReportController::class, 'transactionReport'])->name('reports.transaction');
        Route::get('/trend', [\App\Http\Controllers\ReportController::class, 'stockTrendReport'])->name('reports.trend');
        Route::get('/export/stock-pdf', [\App\Http\Controllers\ReportController::class, 'exportStockPDF'])->name('reports.export.stock-pdf');
        Route::get('/export/stock-excel', [\App\Http\Controllers\ReportController::class, 'exportStockExcel'])->name('reports.export.stock-excel');
        Route::get('/export/transaction-excel', [\App\Http\Controllers\ReportController::class, 'exportTransactionExcel'])->name('reports.export.transaction-excel');
    });
});
