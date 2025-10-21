<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProdukResource extends JsonResource
{
    protected $lang;

    public function __construct($resource, $lang = null)
    {
        parent::__construct($resource);
        $this->lang = $lang;
    }

    public function toArray($request)
    {
        $translation = $this->getTranslation($this->lang);
        
        return [
            'id' => $this->id,
            'harga' => $this->harga,
            'stok' => $this->stok,
            'satuan' => $this->satuan,
            'nama' => $translation['nama'] ?? null,
            'slug' => $translation['slug'] ?? null,
            'deskripsi' => $translation['deskripsi'] ?? null,
            'manfaat' => $translation['manfaat'] ?? [],
            'bahasa' => $this->lang,
            'kategori' => KategoriResource::collection($this->kategori)->map(function ($kategori) {
                return new KategoriResource($kategori->resource, $this->lang);
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    private function getTranslation($lang)
    {
        if (!$lang) {
            // Jika tidak ada bahasa, ambil yang pertama
            $translation = $this->translations->first();
        } else {
            // Cari translation berdasarkan bahasa
            $translation = $this->translations->where('bahasa', $lang)->first();
        }

        if (!$translation) {
            return [
                'nama' => null,
                'slug' => null,
                'deskripsi' => null,
                'manfaat' => []
            ];
        }

        return [
            'nama' => $translation->nama,
            'slug' => $translation->slug,
            'deskripsi' => $translation->deskripsi,
            'manfaat' => $translation->manfaat
        ];
    }
}
