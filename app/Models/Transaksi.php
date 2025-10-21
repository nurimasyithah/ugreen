<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;
    protected $table = 'transaksi';

    protected $fillable = ['user_id', 'produk_id', 'jumlah', 'harga', 'no_hp', 'status'];

    protected $casts = [
        'harga' => 'decimal:2',
        'jumlah' => 'integer'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    // Accessor untuk format harga
    public function getFormattedHargaAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // Accessor untuk total harga
    public function getTotalHargaAttribute()
    {
        // Jika ada field total_harga, gunakan itu
        if (isset($this->attributes['total_harga'])) {
            return $this->attributes['total_harga'];
        }

        // Jika tidak, hitung dari harga * jumlah
        return $this->harga * $this->jumlah;
    }
}
