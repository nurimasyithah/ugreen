<?php

namespace App\Traits;

trait TranslationQuery
{
    /**
     * Fungsi untuk filter berdasarkan bahasa.
     *
     * Filter jika tidak ada bahasa maka akan menampilkan semua jenis bahasa.
     *
     * @param  $query Query builder instance
     * @param  $lang  (opsional) Bahasa yang ingin difilter
     * @param  $relations (opsional) Array relasi yang memiliki translations
     * @return query  Query dengan filter bahasa
     */
    protected function buildQueryWithTranslations($query, $lang = null, $relations = [])
    {
        if ($lang) {
            $withArray = [
                'translations' => function ($q) use ($lang) {
                    $q->where('bahasa', $lang);
                }
            ];

            // Tambahkan relasi lain yang memiliki translations
            foreach ($relations as $relation) {
                $withArray[$relation . '.translations'] = function ($q) use ($lang) {
                    $q->where('bahasa', $lang);
                };
            }

            $query->with($withArray);
        } else {
            $withArray = ['translations'];
            
            // Tambahkan relasi lain yang memiliki translations
            foreach ($relations as $relation) {
                $withArray[] = $relation . '.translations';
            }

            $query->with($withArray);
        }

        return $query;
    }

    /**
     * Fungsi khusus untuk produk dengan kategori
     */
    protected function buildProdukQueryWithTranslations($query, $lang = null)
    {
        return $this->buildQueryWithTranslations($query, $lang, ['kategori']);
    }

    /**
     * Fungsi untuk model yang hanya memiliki translations sendiri
     */
    protected function buildSimpleQueryWithTranslations($query, $lang = null)
    {
        return $this->buildQueryWithTranslations($query, $lang, []);
    }
}