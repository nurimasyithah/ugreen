<?php

namespace App\Repositories;

use App\Models\Produk;
use App\Models\ProdukTranslation;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Traits\TranslationQuery;

class ProdukRepository extends BaseRepository
{
    use TranslationQuery;

    public function __construct(Produk $model)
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

    public function getAllProduk($lang = null)
    {
        $query = $this->model->newQuery();
        $query = $this->buildQueryWithTranslations($query, $lang);
        $query->with(['kategori.translations' => function($q) use ($lang) {
            if ($lang) {
            $q->where('bahasa', $lang);
            }
        }]);

        $allProduk = $query->get();

        return $allProduk;
    }

    public function getProdukById($id, $lang = null)
    {
        $query = $this->model->newQuery();
        $query = $this->buildQueryWithTranslations($query, $lang);
                $query->with(['kategori.translations' => function($q) use ($lang) {
            if ($lang) {
            $q->where('bahasa', $lang);
            }
        }]);


        $produk = $query->find($id);

        return $produk;
    }

    public function getProdukBySlug($slug, $lang = null)
    {
        $query = $this->model->newQuery();
        $query = $this->buildQueryWithTranslations($query, $lang);
                $query->with(['kategori.translations' => function($q) use ($lang) {
            if ($lang) {
            $q->where('bahasa', $lang);
            }
        }]);


        // Join dengan produk_translations untuk mencari berdasarkan slug
        $query->whereHas('translations', function($q) use ($slug) {
            $q->where('slug', $slug);
        });

        $produk = $query->first();

        return $produk;
    }

    public function getLatestProduk($limit = 3, $lang = null)
    {
        $query = $this->model->newQuery();
        $query = $this->buildQueryWithTranslations($query, $lang);
        $query = $query->orderBy('created_at', 'desc')->take($limit);

        return $query->get();
    }

    public function getPaginatedProduk($perPage = 6, $lang = null)
    {
        $query = $this->model->newQuery();
        $query = $this->buildQueryWithTranslations($query, $lang);
        $query = $query->orderBy('created_at', 'desc');

        return $query->paginate($perPage);
    }
    /**
     * Create produk dengan translations untuk dua bahasa
     */
    public function createProdukWithTranslations(array $data)
    {
        DB::transaction(function () use ($data) {
            // 1. Buat produk utama
            $produk = $this->model->create([
                'harga' => $data['harga'],
                'stok' => $data['stok'],
                'satuan' => $data['satuan'],
                'image_url' => $data['image_url'] ?? null,
            ]);

            // 2. Buat translations untuk setiap bahasa
            if (isset($data['translations'])) {
                foreach ($data['translations'] as $lang => $translation) {
                    ProdukTranslation::create([
                        'produk_id' => $produk->id,
                        'nama' => $translation['nama'],
                        'slug' => $translation['slug'] ?? Str::slug($translation['nama']),
                        'deskripsi' => $translation['deskripsi'],
                        'manfaat' => $translation['manfaat'] ?? [],
                        'bahasa' => $lang,
                    ]);
                }
            }

            // 3. Attach kategori jika ada
            if (isset($data['kategori_ids']) && !empty($data['kategori_ids'])) {
                $produk->kategori()->attach($data['kategori_ids']);
            }

            // 4. Load dengan translations
            return $produk->load(['translations', 'kategori.translations']);
        });
    }

    public function updateProdukWithTranslations(array $data)
    {
        return DB::transaction(function () use ($data) {
            $produkId = $data['id'];

            $produk = $this->model->findOrFail($produkId);

            $produk->update([
                'harga' => $data['harga'],
                'stok' => $data['stok'],
                'satuan' => $data['satuan'],
                'image_url' => $data['image_url'],
            ]);

            if (isset($data['translations'])) {
                foreach ($data['translations'] as $lang => $translation) {
                    $produkTranslation = ProdukTranslation::where('produk_id', $produk->id)
                        ->where('bahasa', $lang)
                        ->first();

                    $translationData = [
                        'nama' => $translation['nama'],
                        'slug' => $translation['slug'] ?? $this->generateUniqueSlug($translation['nama'], $produk->id),
                        'deskripsi' => $translation['deskripsi'],
                        'manfaat' => $translation['manfaat'] ?? [],
                    ];

                    if ($produkTranslation) {
                        // Update existing translation
                        $produkTranslation->update($translationData);
                    } else {
                        // Create new translation
                        ProdukTranslation::create(array_merge($translationData, [
                            'produk_id' => $produk->id,
                            'bahasa' => $lang,
                        ]));
                    }
                }
            }

            if (isset($data['kategori_ids'])) {
                if (!empty($data['kategori_ids'])) {
                    $produk->kategori()->sync($data['kategori_ids']);
                } else {
                    $produk->kategori()->detach();
                }
            }

            return $produk->load(['translations', 'kategori.translations']);
        });
    }

    private function generateUniqueSlug($title, $excludeProdukId = null)
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while ($this->isSlugExists($slug, $excludeProdukId)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function isSlugExists($slug, $excludeProdukId = null)
    {
        $query = DB::table('produk_translations')
            ->where('slug', $slug);

        if ($excludeProdukId) {
            $query->where('produk_id', '!=', $excludeProdukId);
        }

        return $query->exists();
    }
}
