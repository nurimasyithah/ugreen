<?php

namespace App\Repositories;

use App\Models\Notifikasi;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NotifikasiRepository extends BaseRepository
{
    public function __construct(Notifikasi $model)
    {
        parent::__construct($model);
    }

    public function getAllNotifikasi()
    {
        return $this->model->with('user')->get();
    }

    public function getNotifikasiById($id)
    {
        return $this->model->with('user')->find($id);
    }

    public function markAsRead($id)
    {
        $notifikasi = $this->model->find($id);
        if ($notifikasi) {
            $notifikasi->is_read = true;
            $notifikasi->save();
            return $notifikasi;
        }
        return null;
    }
    
}
