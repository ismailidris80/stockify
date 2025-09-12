<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class BarangTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nonaktifkan foreign key checks sementara
        \DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Hapus data existing
        Transaction::truncate();
        Barang::truncate();
        
        // Aktifkan kembali foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Data barang contoh
        $barangs = [
            [
                'kode_barang' => 'BRG001',
                'nama_barang' => 'Laptop ASUS ROG',
                'stok' => 15,
                'harga' => 15000000,
                'satuan' => 'unit'
            ],
            [
                'kode_barang' => 'BRG002',
                'nama_barang' => 'Mouse Wireless',
                'stok' => 8,
                'harga' => 250000,
                'satuan' => 'pcs'
            ],
            [
                'kode_barang' => 'BRG003',
                'nama_barang' => 'Keyboard Mechanical',
                'stok' => 25,
                'harga' => 800000,
                'satuan' => 'pcs'
            ],
            [
                'kode_barang' => 'BRG004',
                'nama_barang' => 'Monitor 24 inch',
                'stok' => 0,
                'harga' => 2000000,
                'satuan' => 'unit'
            ],
            [
                'kode_barang' => 'BRG005',
                'nama_barang' => 'Headphone Gaming',
                'stok' => 3,
                'harga' => 500000,
                'satuan' => 'pcs'
            ]
        ];

        foreach ($barangs as $barangData) {
            $barang = Barang::create($barangData);
            
            // Buat transaksi awal untuk stok
            if ($barang->stok > 0) {
                $barang->updateStock('masuk', $barang->stok, $barang->harga, 'Stok awal');
            }
        }

        // Buat transaksi contoh untuk 30 hari terakhir
        $barangIds = Barang::pluck('id');
        $startDate = Carbon::now()->subDays(30);

        for ($i = 0; $i < 50; $i++) {
            $barang = Barang::find($barangIds->random());
            $date = $startDate->copy()->addDays(rand(0, 30))->addHours(rand(0, 23))->addMinutes(rand(0, 59));
            
            $type = rand(0, 1) ? 'masuk' : 'keluar';
            $quantity = rand(1, 10);
            $price = $type === 'masuk' ? $barang->harga * (rand(90, 110) / 100) : $barang->harga;
            
            Transaction::create([
                'barang_id' => $barang->id,
                'type' => $type,
                'quantity' => $quantity,
                'price' => $price,
                'description' => 'Transaksi contoh ' . ($i + 1),
                'reference' => 'REF' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'created_at' => $date,
                'updated_at' => $date
            ]);

            // Update stok barang
            if ($type === 'masuk') {
                $barang->stok += $quantity;
            } else {
                $barang->stok = max(0, $barang->stok - $quantity);
            }
            $barang->save();
        }
    }
}
