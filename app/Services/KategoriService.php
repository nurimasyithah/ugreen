<?php

namespace App\Services;

use App\Repositories\KategoriRepository;

class KategoriService
{
    protected $repository;
    public function __construct(KategoriRepository $repository)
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

    public function getAllKategori($lang = null)
    {
        $allKategori = $this->repository->getAllKategori($lang);
        return $allKategori;
    }

    public function getKategoriById($id, $lang = null)
    {
        $kategori = $this->repository->getKategoriById($id, $lang);
        return $kategori;
    }
}
