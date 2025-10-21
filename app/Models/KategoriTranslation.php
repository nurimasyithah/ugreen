<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriTranslation extends Model
{
    use HasFactory;

    protected $fillable = ['kategori_id', 'nama', 'slug', 'bahasa'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}