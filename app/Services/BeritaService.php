<?php

namespace App\Services;

use App\Repositories\BeritaRepository;
use App\Traits\ImageUploader;
use Illuminate\Support\Facades\App;

class BeritaService
{
    use ImageUploader;
    protected $repository;
    public function __construct(BeritaRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function getById($id)
    {
        return $this->repository->findById($id);
    }

    public function create(array $data)
    {
        return $this->repository->create($data);
    }

    public function update($id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }

    public function getAllBerita()
    {
        $lang = App::getLocale();
        $allBerita = $this->repository->getAllBerita($lang);
        return $allBerita;
    }
    public function getBeritaById($id)
    {
        $lang = App::getLocale();
        $berita = $this->repository->getBeritaById($id, $lang);
        return $berita;
    }

    public function getBeritaByAdmin($id)
    {
        $berita = $this->repository->getBeritaById($id);
        return $berita;
    }

    public function createBeritaWithTranslations($data)
    {
        try {
            $imageUrl = $this->handleImageUpload($data['image'] ?? null);
            $data['image_url'] = $imageUrl;

            $berita = $this->repository->createBeritaWithTranslations($data);

            return $berita;
        } catch (\Exception $e) {
            // Handle the exception as needed
            throw new \Exception("Failed to create product with translations: " . $e->getMessage());
        }
    }
    public function updateBeritaWithTranslations($id, $data)
    {
        try {
            $existingBerita = $this->repository->getBeritaById($id);

            if (!$existingBerita) {
                throw new \Exception("Berita not found");
            }

            $oldImageUrl = $existingBerita->image_url;

            if (isset($data['image']) && $data['image']) {
                $newImageUrl = $this->handleImageUpload($data['image']);
                $data['image_url'] = $newImageUrl;

                $shouldDeleteOldImage = $oldImageUrl &&
                    $oldImageUrl !== 'https://images.unsplash.com/photo-1709660628819-c8f1cb5d818b' &&
                    $oldImageUrl !== $newImageUrl;
            } else {
                $data['image_url'] = $oldImageUrl;
                $shouldDeleteOldImage = false;
            }

            unset($data['image_file']);

            $data['id'] = $id;

            $updatedBerita = $this->repository->updateBeritaWithTranslations($data);

            if ($shouldDeleteOldImage) {
                $this->deleteUploadedImage($oldImageUrl);
            }

            return $updatedBerita;
        } catch (\Exception $e) {
            if (
                isset($data['image_url']) &&
                $data['image_url'] !== $oldImageUrl &&
                $data['image_url'] !== 'https://images.unsplash.com/photo-1709660628819-c8f1cb5d818b'
            ) {
                $this->deleteUploadedImage($data['image_url']);
            }

            throw new \Exception("Failed to update berita with translations: " . $e->getMessage());
        }
    }

    public function getLatestBerita($limit = 2)
    {
        $lang = App::getLocale();
        return $this->repository->getLatestBerita($limit, $lang);
    }

    public function getPaginatedBerita($perPage = 6)
    {
        $lang = App::getLocale();
        return $this->repository->getPaginatedBerita($perPage, $lang);
    }
}
