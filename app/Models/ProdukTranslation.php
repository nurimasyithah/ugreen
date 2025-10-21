<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukTranslation extends Model
{
    use HasFactory;

    protected $fillable = ['produk_id', 'nama', 'slug', 'deskripsi', 'manfaat', 'bahasa'];

    protected $casts = [
        'manfaat' => 'array',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
