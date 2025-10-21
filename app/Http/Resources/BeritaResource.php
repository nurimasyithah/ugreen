<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BeritaResource extends JsonResource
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
        if($this->lang){

            return [
                'id' => $this->id,
                'author' => $this->author,
                'image_url' => $this->image_url,
                'judul' =>  $translation['judul'] ?? null,
                'deskripsi' => $translation['deskripsi'] ?? null,
                'bahasa' => $this->translations->first()->bahasa ?? null,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,
            ];
        }else{
            return [
                'id' => $this->id,
                'author' => $this->author,
                'image_url' => $this->image_url,
                'translations' => $translation,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,
            ];
        }
    }

    private function getTranslation($lang)
    {
        if (!$lang) {
            // Jika tidak ada bahasa, buatkan dua dua
            $translation = $this->translations->whereIn('bahasa', ['id', 'en'])->keyBy('bahasa');
            $translation = $translation->map(function ($item) {
                return [
                    'judul' => $item->judul,
                    'deskripsi' => $item->deskripsi,
                ];
            });

        } else {
            // Cari translation berdasarkan bahasa
            $translation = $this->translations->where('bahasa', $lang)->first();
        }

        if (!$translation) {
            return [
                'judul' => null,
                'deskripsi' => null,
            ];
        }

        return [
            'judul' => $translation->judul,
            'deskripsi' => $translation->deskripsi,
        ];
    }
}
