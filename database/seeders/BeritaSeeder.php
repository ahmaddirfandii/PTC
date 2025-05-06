<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $beritas = [
            [
                'judul' => 'Job Fair 2024 Kota Parepare',
                'deskripsi' => 'Job Fair tahunan Kota Parepare akan diselenggarakan pada tanggal 15-16 Mei 2024 di Gedung Balai Kota. Acara ini akan dihadiri oleh lebih dari 50 perusahaan yang membuka lowongan pekerjaan.',
                'tanggal' => '2024-05-01',
                'penulis' => 'Admin Disnaker',
                'views' => 0
            ],
            [
                'judul' => 'Program Magang ke Jepang',
                'deskripsi' => 'Program magang ke Jepang kembali dibuka untuk pemuda-pemudi Kota Parepare. Program ini menawarkan kesempatan magang selama 3 tahun di berbagai perusahaan di Jepang.',
                'tanggal' => '2024-04-28',
                'penulis' => 'Admin Disnaker',
                'views' => 0
            ],
            [
                'judul' => 'Pelatihan Kewirausahaan Digital',
                'deskripsi' => 'Dinas Tenaga Kerja mengadakan pelatihan kewirausahaan digital bagi generasi muda. Pelatihan ini akan fokus pada pengembangan bisnis online dan digital marketing.',
                'tanggal' => '2024-04-25',
                'penulis' => 'Admin Disnaker',
                'views' => 0
            ],
            [
                'judul' => 'Pelatihan Jurnalistik dan Menjahit',
                'deskripsi' => 'Dinas Tenaga Kerja mengadakan pelatihan jurnalistik dan menjahit bagi generasi muda. Pelatihan ini akan fokus pada pengembangan keterampilan jurnalistik dan menjahit.',
                'tanggal' => '2024-04-28',
                'penulis' => 'Admin Disnaker',
                'views' => 0
            ],
        ];

        foreach ($beritas as $berita) {
            Berita::create($berita);
        }
    }
}