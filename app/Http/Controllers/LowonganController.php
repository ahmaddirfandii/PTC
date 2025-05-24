<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InformasiLowongan;

class LowonganController extends Controller
{
    public function index()
    {
        // Only show job listings with both 'aktif' status and 'Diterima' keterangan
        $lowongans = InformasiLowongan::where('status', 'aktif')
            ->where('keterangan', 'Diterima')
            ->orderBy('tanggal', 'desc')
            ->paginate(9);
        
        return view('lowongan.index', [
            'lowongans' => $lowongans
        ]);
    }
    
    public function show($id)
    {
        $lowongan = InformasiLowongan::findOrFail($id);
        
        // Ambil beberapa lowongan lainnya untuk rekomendasi
        // Only show job listings with both 'aktif' status and 'Diterima' keterangan
        $relatedJobs = InformasiLowongan::where('id', '!=', $id)
            ->where('status', 'aktif')
            ->where('keterangan', 'Diterima')
            ->latest('tanggal')
            ->take(3)
            ->get();
        
        // Jika request dari AJAX melalui API
        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json([
                'lowongan' => $lowongan,
                'relatedJobs' => $relatedJobs
            ]);
        }
        
        // Jika akses langsung dari browser
        return view('lowongan.show', [
            'lowongan' => $lowongan,
            'relatedJobs' => $relatedJobs
        ]);
    }
}
