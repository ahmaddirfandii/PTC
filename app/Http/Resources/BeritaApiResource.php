<?php

// File: app/Http/Resources/BeritaApiResource.php
// (BARU) Buat file ini dengan: php artisan make:resource BeritaApiResource
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class BeritaApiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Resource ini digunakan untuk memformat data berita
        return [
            'id_berita' => $this->id,
            'judul' => $this->judul,
            'slug' => $this->slug,
            'penulis' => $this->penulis,
            'tanggal_terbit' => $this->created_at->toDateString(),
            'url_gambar' => $this->gambar ? Storage::url($this->gambar) : null,
            'isi_konten' => $this->deskripsi, // Menggunakan kolom deskripsi sebagai isi konten
        ];
    }
}