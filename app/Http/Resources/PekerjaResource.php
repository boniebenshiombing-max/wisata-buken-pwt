<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PekerjaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->name,
            'email' => $this->email,
            'no_hp' => $this->phone,
            'alamat' => $this->address,
            'role' => $this->role,
            'status' => $this->is_active ? 'aktif' : 'nonaktif',
            'jumlah_jadwal' => $this->whenCounted('schedules'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}