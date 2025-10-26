<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\InformasiLowongan;
use App\Models\User;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        // Ambil semua berita untuk carousel (maksimal 5 berita terbaru)
        $beritaUtama = Berita::orderBy('tanggal', 'desc')
            ->take(5)
            ->get();
        
        // Ambil semua berita untuk daftar berita (kecuali yang sudah ada di carousel)
        $skipCount = $beritaUtama->count();
        $beritaTerbaru = Berita::orderBy('tanggal', 'desc')
            ->skip($skipCount)
            ->take(100) // Ambil maksimal 100 berita berikutnya
            ->get();
            
        // Hitung jumlah lowongan yang aktif (asumsikan semua lowongan aktif)
        $jumlahLowongan = InformasiLowongan::where('status', 'aktif')
        ->where('keterangan', 'Diterima')
        ->orderBy('tanggal', 'desc')
        ->count();
            
        // Hitung jumlah penduduk usia kerja (AKB, AKTB, BAK)
        $kategoriKerja = ['AKB', 'AKTB', 'BAK'];
        $jumlahPendudukUsiaKerja = User::whereIn('kategori_kerja', $kategoriKerja)
            ->whereNotIn('role', ['admin', 'super_admin', 'kadis', 'kabid', 'hrd'])
            ->whereNotNull('kategori_kerja')
            ->count();

        return view('welcome', [
            'beritaUtama' => $beritaUtama,
            'beritaTerbaru' => $beritaTerbaru,
            'jumlahLowongan' => $jumlahLowongan,
            'jumlahPendudukUsiaKerja' => $jumlahPendudukUsiaKerja
        ]);
    }
}