<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        // Ambil 1 berita terbaru untuk ditampilkan di bagian utama (kiri)
        $beritaUtama = Berita::orderBy('tanggal', 'desc')->take(1)->get();
        
        // Ambil 5 berita terbaru berikutnya untuk ditampilkan di samping (kanan)
        $beritaTerbaru = Berita::orderBy('tanggal', 'desc')
            ->skip(1) // Lewati berita utama yang sudah diambil
            ->take(5)
            ->get();

        return view('welcome', [
            'beritaUtama' => $beritaUtama,
            'beritaTerbaru' => $beritaTerbaru
        ]);
    }
}