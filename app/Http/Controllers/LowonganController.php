<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InformasiLowongan;

class LowonganController extends Controller
{
    public function index()
    {
        $lowongans = InformasiLowongan::where('status', 'aktif')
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
        $relatedJobs = InformasiLowongan::where('id', '!=', $id)
            ->where('status', 'aktif')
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
