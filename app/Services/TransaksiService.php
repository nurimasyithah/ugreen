<?php

namespace App\Services;

use App\Repositories\TransaksiRepository;

class TransaksiService
{
    protected $repository;
    public function __construct(TransaksiRepository $repository)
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

    public function getAllTransaksi()
    {
        $allTransaksi = $this->repository->getAllTransaksi();
        return $allTransaksi;
    }

    public function getTransaksiById($id)
    {
        $transaksi = $this->repository->getTransaksiById($id);
        return $transaksi;
    }

    public function updateLunasStatus($id)
    {
        $updatedTransaksi = $this->repository->updateStatus($id, 'lunas');
        return $updatedTransaksi;
    }

    public function updateCancelStatus($id)
    {
        $updatedTransaksi = $this->repository->updateStatus($id, 'canceled');
        return $updatedTransaksi;
    }
}
