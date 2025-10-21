<?php

namespace App\Repositories;

use App\Models\Transaksi;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TransaksiRepository extends BaseRepository
{
    public function __construct(Transaksi $model)
    {
        parent::__construct($model);
    }

    public function getAllTransaksi()
    {
        return $this->model->with([
            'user',
            'produk.translations' => function ($query) {
                $query->where('bahasa', 'id'); // Filter untuk bahasa Indonesia
            }
        ])->orderBy('created_at', 'desc')->get();
    }

    public function getTransaksiById($id)
    {
        return $this->model->with([
            'user',
            'produk.translations' => function ($query) {
                $query->where('bahasa', 'id'); // Filter untuk bahasa Indonesia
            }
        ])->find($id);
    }

    public function updateStatus($id, $status)
    {
        $transaksi = $this->model->find($id);
        if ($transaksi) {
            $transaksi->status = $status;
            $transaksi->save();
            return $transaksi;
        }
        return null;
    }
}
