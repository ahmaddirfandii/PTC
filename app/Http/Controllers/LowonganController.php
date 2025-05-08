<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InformasiLowongan;

class LowonganController extends Controller
{
    public function index()
    {
        $lowongans = InformasiLowongan::orderBy('tanggal', 'desc')->get();
        
        return view('lowongan.index', [
            'lowongans' => $lowongans
        ]);
    }
    
    public function show($id)
    {
        $lowongan = InformasiLowongan::findOrFail($id);
        
        return view('lowongan.show', [
            'lowongan' => $lowongan
        ]);
    }
}
