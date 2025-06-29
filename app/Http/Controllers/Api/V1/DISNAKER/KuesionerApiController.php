<?php

// File: app/Http/Controllers/Api/V1/Disnaker/KuesionerApiController.php
// (BARU) Buat controller baru ini untuk menangani API Kuesioner secara khusus.
namespace App\Http\Controllers\Api\V1\Disnaker;

use App\Http\Controllers\Controller;
use App\Models\Kuesioner;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\KuesionerApiResource;
use Illuminate\Support\Facades\Validator;

class KuesionerApiController extends Controller
{
    /**
     * Menyimpan atau memperbarui data kuesioner melalui API.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id',
            'kk' => 'required|string|size:16',
            'latar_belakang_pendidikan' => 'required|string',
            'pengalaman_kerja' => 'nullable|string',
            'keterampilan_saat_ini' => 'nullable|string',
            'keterampilan_diharapkan' => 'nullable|string',
            'minat_luar_negeri' => 'required|boolean',
        ], [
            'user_id.exists' => 'User dengan ID tersebut tidak ditemukan.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data yang diberikan tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = User::find($request->user_id);
        if ($user && in_array($user->role, ['admin', 'super_admin', 'kabid', 'kadis'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Admin tidak dapat mengisi kuesioner.',
            ], 403);
        }

        $kuesioner = Kuesioner::updateOrCreate(
            ['user_id' => $request->user_id],
            $validator->validated()
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Data kuesioner berhasil disimpan.',
            'data' => new KuesionerApiResource($kuesioner),
        ], 200);
    }
}