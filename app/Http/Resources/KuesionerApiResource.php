<?php

// File: app/Http/Resources/KuesionerApiResource.php
// (BARU) Buat file ini dengan: php artisan make:resource KuesionerApiResource
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KuesionerApiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_kuesioner' => $this->id,
            'user_id' => $this->user_id,
            'nomor_kk' => $this->kk,
            'pendidikan_terakhir' => $this->latar_belakang_pendidikan,
            'pengalaman_kerja' => $this->pengalaman_kerja,
            'keterampilan_saat_ini' => $this->keterampilan_saat_ini,
            'keterampilan_diharapkan' => $this->keterampilan_diharapkan,
            'minat_bekerja_luar_negeri' => (bool) $this->minat_luar_negeri,
            'terakhir_diperbarui' => $this->updated_at->toDateTimeString(),
        ];
    }
}