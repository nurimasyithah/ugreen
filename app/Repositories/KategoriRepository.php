<?php

namespace App\Repositories;

use App\Models\Kategori;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class KategoriRepository extends BaseRepository
{
    public function __construct(Kategori $model)
    {
        parent::__construct($model);
    }
    
    /**
     * Fungsi untuk filter berdasarkan bahasa.
     *
     * Filter jika tidak ada bahasa maka akan menampilkan semua jenis bahasa.
     *
     * @param  lang  (opsional) Bahasa yang ingin difilter
     * @return query  Query dengan filter bahasa
     */
    private function buildQueryWithTranslations($query, $lang = null)
    {
        if ($lang) {
            $query->with(['translations' => function ($q) use ($lang) {
                $q->where('bahasa', $lang);
            }]);
        } else {
            $query->with(['translations']);
        }

        return $query;
    }

    public function getAllKategori($lang = null)
    {
        $query = $this->model->newQuery();
        $query = $this->buildQueryWithTranslations($query, $lang);

        $allKategori = $query->get();

        return $allKategori;
    }

    public function getKategoriById($id, $lang = null)
    {
        $query = $this->model->newQuery();
        $query = $this->buildQueryWithTranslations($query, $lang);

        $kategori = $query->find($id);

        return $kategori;
    }
}
