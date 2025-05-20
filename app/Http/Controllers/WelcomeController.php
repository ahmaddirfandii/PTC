<?php

namespace App\Http\Controllers;

use App\Models\Berita;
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

        return view('welcome', [
            'beritaUtama' => $beritaUtama,
            'beritaTerbaru' => $beritaTerbaru
        ]);
    }
}