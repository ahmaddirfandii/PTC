<?php

// File: app/Http/Resources/LowonganApiResource.php
// (DIPERBARUI) - Menambahkan pembersihan data gaji sebelum di-format.
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LowonganApiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Logika untuk memformat gaji dengan aman
        $gajiFormatted = "Tidak ditampilkan";
        if ($this->gaji) {
            // 1. Hapus semua karakter yang bukan angka (seperti 'Rp', '.', spasi)
            $numericGaji = preg_replace('/[^0-9]/', '', $this->gaji);

            // 2. Periksa apakah hasilnya adalah string angka yang valid dan tidak kosong
            if (is_numeric($numericGaji) && $numericGaji !== '') {
                // 3. Konversi ke tipe float/int sebelum memformat
                $gajiValue = (float) $numericGaji;
                $gajiFormatted = "Rp " . number_format($gajiValue, 0, ",", ".");
            }
        }

        return [
            'id_lowongan' => $this->id,
            'judul' => $this->judul,
            'perusahaan' => $this->perusahaan,
            'lokasi' => $this->lokasi,
            'gaji' => $gajiFormatted, // Menggunakan variabel yang sudah diformat dengan aman
            'jenis_pekerjaan' => $this->jenis_pekerjaan,
            'status_lowongan' => $this->status,
            'deskripsi_pekerjaan' => $this->deskripsi,
            'kualifikasi' => $this->kualifikasi,
            'tanggal_posting' => $this->tanggal,
            'batas_akhir_pendaftaran' => $this->batas_pendaftaran,
            'link_pendaftaran' => $this->link_pendaftaran,
        ];
    }
}