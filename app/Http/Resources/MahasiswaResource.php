<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'nim'      => $this->nim,
            'nama'     => $this->nama,
            'alamat'   => $this->alamat,
            'kelas'    => $this->kelas,
            'jurusan'  => $this->jurusan,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
