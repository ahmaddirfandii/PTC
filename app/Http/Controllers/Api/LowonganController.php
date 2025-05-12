<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InformasiLowongan;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    public function show($id)
    {
        $lowongan = InformasiLowongan::findOrFail($id);
        
        // Ambil beberapa lowongan lainnya untuk rekomendasi
        $relatedJobs = InformasiLowongan::where('id', '!=', $id)
            ->where('status', 'aktif')
            ->latest('tanggal')
            ->take(3)
            ->get();
        
        return response()->json([
            'lowongan' => $lowongan,
            'relatedJobs' => $relatedJobs
        ]);
    }
}
