<?php

// File: app/Http/Controllers/Api/V1/Disnaker/PengaduanController.php
// (DIPERBARUI) - Logika untuk user_id, kecamatan, dan kelurahan ditambahkan.
namespace App\Http\Controllers\Api\V1\Disnaker;

use App\Http\Controllers\Controller;
use App\Http\Resources\PengaduanApiResource;
use App\Models\Pengaduan;
use App\Models\User; // Import model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PengaduanController extends Controller
{
    /**
     * Membuat pengaduan baru.
     */
    public function store(Request $request)
    {
        // Validasi input dari request, termasuk kecamatan dan kelurahan
        $validator = Validator::make($request->all(), [
            'nama_pelapor' => 'required|string|max:255',
            'nik' => 'required|string|size:16|exists:users,nik', // Pastikan NIK terdaftar di tabel users
            'no_telepon' => 'required|string|max:20',
            'kecamatan' => 'required|string|max:255',
            'kelurahan' => 'required|string|max:255',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ], [
            'nik.exists' => 'NIK yang Anda masukkan tidak terdaftar sebagai pengguna di sistem kami.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data yang diberikan tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }
        
        // Cari user berdasarkan NIK untuk mendapatkan user_id
        $user = User::where('nik', $request->nik)->first();

        // Buat dan simpan data pengaduan baru dengan user_id
        $pengaduan = Pengaduan::create([
            'user_id' => $user->id, // Menggunakan ID dari user yang ditemukan
            'nama_pelapor' => $request->nama_pelapor,
            'nik' => $request->nik,
            'no_telepon' => $request->no_telepon,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status' => 'Menunggu',
        ]);

        // Kembalikan response sukses beserta data yang baru dibuat
        return response()->json([
            'status' => 'success',
            'message' => 'Pengaduan Anda berhasil dikirim.',
            'data' => new PengaduanApiResource($pengaduan),
        ], 201);
    }
}