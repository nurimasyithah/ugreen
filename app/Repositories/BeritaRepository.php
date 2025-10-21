<?php

namespace App\Repositories;

use App\Models\Berita;
use App\Models\BeritaTranslation;
use App\Traits\TranslationQuery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class BeritaRepository extends BaseRepository
{
    use TranslationQuery;

    public function __construct(Berita $model)
    {
        parent::__construct($model);
    }
    // fungsi untuk periksa apakah ada slug yang sama dengan yang lain di semua bahasa
    public function isSlugExists($slug, $excludeBeritaId = null)
    {
        $query = DB::table('berita_translations')
            ->where('slug', $slug);

        // Jika sedang update, exclude berita yang sedang diedit
        if ($excludeBeritaId) {
            $query->where('berita_id', '!=', $excludeBeritaId);
        }

        return $query->exists();
    }

    public function generateUniqueSlug($title, $excludeBeritaId = null)
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        // Loop sampai menemukan slug yang unik
        while ($this->isSlugExists($slug, $excludeBeritaId)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function getLatestBerita($limit = 2, $lang = null)
    {
        $query = $this->model->newQuery();
        $query = $this->buildQueryWithTranslations($query, $lang);
        $query = $query->with('author');
        $query = $query->orderBy('created_at', 'desc')->take($limit);

        return $query->get();
    }

    public function getPaginatedBerita($perPage = 6, $lang = null)
    {
        $query = $this->model->newQuery();
        $query = $this->buildQueryWithTranslations($query, $lang);
        $query = $query->with('author');
        $query = $query->orderBy('created_at', 'desc');

        return $query->paginate($perPage);
    }

    public function getAllBerita($lang = null)
    {
        $query = $this->model->newQuery();
        $query = $this->buildQueryWithTranslations($query, $lang);
        $query = $query->with('author');


        return $query->get();
    }

    public function getBeritaById($id, $lang = null)
    {
        $query = $this->model->newQuery();
        $query = $this->buildQueryWithTranslations($query, $lang);
        $query = $query->with('author');

        return $query->find($id);
    }


    public function createBeritaWithTranslations($data)
    {
        DB::beginTransaction();
        try {

            $berita = $this->model->create([
                'author_id' => $data['author_id'],
                'image_url' => $data['image_url'],
            ]);
            foreach ($data['translations'] as $lang => $trans) {
                $slug =  $this->generateUniqueSlug($trans['slug'] ?? $trans['judul']);
                $berita->translations()->create([
                    'bahasa' => $lang,
                    'judul' => $trans['judul'],
                    'slug' => $slug,
                    'deskripsi' => $trans['deskripsi'],
                ]);
            }
            DB::commit();
            return $this->model->with('translations')->find($berita->id);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateBeritaWithTranslations($data)
    {
        try {
            $data_id = $data['id'];
            $berita = $this->getBeritaById($data_id);

            if (isset($data['image_url'])) {
                $berita->image_url = $data['image_url'];
            }
            $berita->save();
            // Update translations
            if (isset($data['translations'])) {
                foreach ($data['translations'] as $lang => $translation) {
                    $beritaTranslation = BeritaTranslation::where('berita_id', $berita->id)
                        ->where('bahasa', $lang)
                        ->first();
                    if ($beritaTranslation) {
                        $beritaTranslation->update([
                            'judul' => $translation['judul'],
                            'slug' => $translation['slug'] ?? Str::slug($translation['judul']),
                            'deskripsi' => $translation['deskripsi'],
                        ]);
                    } else {
                        // Jika translation untuk bahasa tersebut belum ada, buat baru
                        BeritaTranslation::create([
                            'berita_id' => $berita->id,
                            'judul' => $translation['judul'],
                            'slug' => $translation['slug'] ?? Str::slug($translation['judul']),
                            'deskripsi' => $translation['deskripsi'],
                            'bahasa' => $lang,
                        ]);
                    }
                }

                return $berita->load(['translations']);
            }
        } catch (\Exception $e) {
            throw new \Exception("Failed to edit berita with translations: " . $e->getMessage());
        }
    }
}
