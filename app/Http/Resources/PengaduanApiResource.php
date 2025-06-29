<?php

// File: app/Http/Resources/PengaduanApiResource.php
// (BARU) Buat file ini dengan: php artisan make:resource PengaduanApiResource
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PengaduanApiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Resource untuk memformat data pengaduan
        return [
            'id_pengaduan' => $this->id,
            'nama_pelapor' => $this->nama_pelapor,
            'nik_pelapor' => $this->nik,
            'judul_pengaduan' => $this->judul,
            'isi_pengaduan' => $this->deskripsi,
            'status' => $this->status,
            'tanggal_dibuat' => $this->created_at->toDateString(),
            'tanggal_ditanggapi' => $this->ditutup_pada ? $this->ditutup_pada->toDateString() : null,
            'tanggapan' => $this->tanggapan,
        ];
    }
}