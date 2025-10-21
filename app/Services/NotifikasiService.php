<?php

namespace App\Services;

use App\Repositories\NotifikasiRepository;

class NotifikasiService
{
    protected $repository;
    public function __construct(NotifikasiRepository $repository)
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

    public function getAllNotifikasi(){
        $allNotifikasi = $this->repository->getAllNotifikasi();
        return $allNotifikasi;
    }

    public function getNotifikasiById($id){
        $Notifikasi = $this->repository->getNotifikasiById($id);
        return $Notifikasi;
    }

    public function markAsRead($id)
    {
        $transaksi = $this->repository->markAsRead($id);
        return $transaksi;
    }
}