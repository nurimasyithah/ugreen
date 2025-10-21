<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TransaksiResource extends JsonResource
{
    protected $lang;

    public function __construct($resource)
    {
        parent::__construct($resource);
    }

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user' => $this->user,
            'jumlah' => $this->jumlah,
            'harga' => $this->harga,
            'no_hp' => $this->no_hp,
            'alamat' => $this->alamat,
            'status' => $this->status,
            'produk' => $this->produk,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
