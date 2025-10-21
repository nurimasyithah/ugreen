<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;
    protected $table = 'produk';

    protected $fillable = ['harga', 'stok', 'satuan', 'image_url'];

    public function translations()
    {
        return $this->hasMany(ProdukTranslation::class);
    }

    public function kategori()
    {
        return $this->belongsToMany(Kategori::class, 'kategori_produk');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}
