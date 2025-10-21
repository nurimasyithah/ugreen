<?php

namespace App\Services;

use App\Repositories\ProdukRepository;
use App\Traits\ImageUploader;
use Illuminate\Support\Facades\App;

class ProdukService
{
    use ImageUploader;

    protected $repository;
    protected $lang;
    public function __construct(ProdukRepository $repository)
    {
        $this->repository = $repository;
        $this->lang = App::getLocale();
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


    public function getAllProdukAdmin(){
        $allProduk = $this->repository->getAllProduk();

        return $allProduk;
    }

    public function getAllProduk()
    {
        $lang = App::getLocale();
        $allProduk = $this->repository->getAllProduk($lang);
        return $allProduk;
    }

    public function getProdukById($id)
    {
        $lang = App::getLocale();
        $produk = $this->repository->getProdukById($id, $lang);
        return $produk;
    }
    public function getProdukByIdAdmin($id)
    {
        $produk = $this->repository->getProdukById($id);
        return $produk;
    }

    public function getLatestProduk($limit = 2)
    {
        $lang = App::getLocale();
        return $this->repository->getLatestProduk($limit, $lang);
    }

    public function getPaginatedProduk($perPage = 6)
    {
        $lang = App::getLocale();
        return $this->repository->getPaginatedProduk($perPage, $lang);
    }

    public function getProdukBySlug($slug)
    {
        $lang = App::getLocale();
        return $this->repository->getProdukBySlug($slug, $lang);
    }

    public function createProdukWithTranslations($data)
    {
        try {

            $imageUrl = $this->handleImageUpload($data['image'] ?? null);
            $data['image_url'] = $imageUrl;
            // dd($data['image_url']);

            //remove from data
            unset($data['image']);

            $produk = $this->repository->createProdukWithTranslations($data);
            return $produk;
        } catch (\Exception $e) {
            // Handle the exception as needed
            throw new \Exception("Failed to create product with translations: " . $e->getMessage());
        }
    }


    public function updateProdukWithTranslations($id, $data)
    {
        try {
            $existingProduk = $this->repository->getProdukById($id);

            if (!$existingProduk) {
                throw new \Exception("Product not found");
            }

            $oldImageUrl = $existingProduk->image_url;

            if (isset($data['image']) && $data['image']) {
                $newImageUrl = $this->handleImageUpload($data['image']);
                $data['image_url'] = $newImageUrl;

                // Mark old image for deletion (will delete after successful update)
                $shouldDeleteOldImage = $oldImageUrl &&
                    $oldImageUrl !== 'https://images.unsplash.com/photo-1709660628819-c8f1cb5d818b' &&
                    $oldImageUrl !== $newImageUrl;
            } else {
                // Keep existing image
                $data['image_url'] = $oldImageUrl;
                $shouldDeleteOldImage = false;
            }

            unset($data['image_file']);

            $data['id'] = $id;

            $updatedProduk = $this->repository->updateProdukWithTranslations($data);

            if ($shouldDeleteOldImage) {
                $this->deleteUploadedImage($oldImageUrl);
            }

            return $updatedProduk;

        } catch (\Exception $e) {
            if (isset($data['image_url']) &&
                $data['image_url'] !== $oldImageUrl &&
                $data['image_url'] !== 'https://images.unsplash.com/photo-1709660628819-c8f1cb5d818b') {
                $this->deleteUploadedImage($data['image_url']);
            }

            throw new \Exception("Failed to update product with translations: " . $e->getMessage());
        }
    }

}
