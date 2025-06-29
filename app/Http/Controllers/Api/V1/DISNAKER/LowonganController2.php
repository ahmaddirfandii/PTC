<?php

// File: app/Http/Controllers/Api/V1/Disnaker/LowonganController.php
// (DIPERBARUI) - Kolom untuk orderBy diperbaiki.
namespace App\Http\Controllers\Api\V1\Disnaker;

use App\Http\Controllers\Controller;
use App\Models\InformasiLowongan;
use App\Http\Resources\LowonganApiResource;
use Illuminate\Http\Request;

class LowonganController2 extends Controller
{
    /**
     * Menampilkan daftar semua lowongan pekerjaan yang aktif.
     * Mendukung paginasi.
     */
    public function index(Request $request)
    {
        $limit = $request->query('limit', 10);

        // Menggunakan kolom `tanggal` yang benar untuk pengurutan, bukan `tanggal_posting`
        $lowongan = InformasiLowongan::where('status', 'Aktif')
            ->orderBy('tanggal', 'desc') 
            ->paginate($limit);
        
        return LowonganApiResource::collection($lowongan);
    }

    /**
     * Menampilkan detail satu lowongan pekerjaan berdasarkan ID.
     */
    public function show($id)
    {
        $lowongan = InformasiLowongan::find($id);

        if (!$lowongan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data lowongan tidak ditemukan.',
            ], 404);
        }

        return new LowonganApiResource($lowongan);
    }
}