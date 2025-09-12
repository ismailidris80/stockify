<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'barang_id',
        'type',
        'quantity',
        'price',
        'description',
        'reference'
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Relasi ke model Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    // Scope untuk transaksi masuk
    public function scopeMasuk($query)
    {
        return $query->where('type', 'masuk');
    }

    // Scope untuk transaksi keluar
    public function scopeKeluar($query)
    {
        return $query->where('type', 'keluar');
    }

    // Accessor untuk type formatted
    public function getTypeFormattedAttribute()
    {
        return $this->type === 'masuk' ? 'Masuk' : 'Keluar';
    }

    // Accessor untuk total value
    public function getTotalValueAttribute()
    {
        return $this->price * $this->quantity;
    }
}
