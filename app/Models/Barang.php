<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    // Nama tabel (opsional, kalau sama dengan plural model nggak perlu ditulis)
    protected $table = 'barangs';

    // Kolom yang bisa diisi (mass assignment)
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'stok',
        'harga',
        'satuan',
    ];

    // Casts untuk tipe data
    protected $casts = [
        'harga' => 'decimal:2',
    ];

    // Relasi ke transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Scope untuk barang dengan stok rendah (kurang dari 10)
    public function scopeLowStock($query)
    {
        return $query->where('stok', '<', 10);
    }

    // Accessor untuk status stok
    public function getStockStatusAttribute()
    {
        if ($this->stok == 0) {
            return 'Habis';
        } elseif ($this->stok < 10) {
            return 'Rendah';
        } else {
            return 'Aman';
        }
    }

    // Accessor untuk status stok dengan warna
    public function getStockStatusColorAttribute()
    {
        if ($this->stok == 0) {
            return 'red';
        } elseif ($this->stok < 10) {
            return 'yellow';
        } else {
            return 'green';
        }
    }

    // Method untuk mencatat transaksi (stok sudah diupdate sebelumnya)
    public function updateStock($type, $quantity, $price = null, $description = null, $reference = null)
    {
        // Catat transaksi
        $this->transactions()->create([
            'type' => $type,
            'quantity' => $quantity,
            'price' => $price ?? $this->harga,
            'description' => $description,
            'reference' => $reference
        ]);

        return $this;
    }
}
