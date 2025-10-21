<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotifikasiResource extends JsonResource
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
            'judul' => $this->judul,
            'is_read' => $this->is_read,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
