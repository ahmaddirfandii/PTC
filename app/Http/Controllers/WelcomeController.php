<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        $beritaUtama = Berita::orderBy('tanggal', 'desc')->take(5)->get();
        $beritaPopuler = Berita::orderBy('views', 'desc')->get();

        return view('welcome', compact('beritaUtama', 'beritaPopuler'));
    }
}