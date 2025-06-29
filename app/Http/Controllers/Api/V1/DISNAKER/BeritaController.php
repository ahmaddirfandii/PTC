<?php

// File: app/Http/Controllers/Api/V1/Disnaker/BeritaController.php
// (DIPERBARUI) - Menghapus pencarian berdasarkan 'slug' yang tidak ada.
namespace App\Http\Controllers\Api\V1\Disnaker;

use App\Http\Controllers\Controller;
use App\Http\Resources\BeritaApiResource;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    /**
     * Menampilkan daftar semua berita.
     * Mendukung paginasi.
     */
    public function index(Request $request)
    {
        $limit = $request->query('limit', 10);
        $berita = Berita::orderBy('created_at', 'desc')->paginate($limit);
        
        return BeritaApiResource::collection($berita);
    }

    /**
     * Menampilkan detail satu berita berdasarkan ID.
     */
    public function show($id)
    {
        // Kueri diperbaiki, hanya mencari berdasarkan 'id'
        $berita = Berita::find($id);

        if (!$berita) {
            return response()->json(['status' => 'error', 'message' => 'Data berita tidak ditemukan.'], 404);
        }

        return new BeritaApiResource($berita);
    }
}