<?php

namespace App\Http\Controllers;

use App\Models\Kuesioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KuesionerController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kk' => 'required|string|size:16',
            'latar_belakang_pendidikan' => 'required|in:Tidak Tamat SD/Sederajat,Tamat SD/Sederajat,Tamat SMP/Sederajat,Tamat SMA/Sederajat,Sarjana/Diploma (S1/D4),Magister (S2),Doktor (S3)',
            'pengalaman_kerja' => 'nullable|string|max:255',
            'keterampilan_saat_ini' => 'nullable|string|max:255',
            'keterampilan_diharapkan' => 'nullable|string|max:255',
            'minat_luar_negeri' => 'nullable|boolean',
        ]);

        // Handle the boolean field
        if (isset($validatedData['minat_luar_negeri'])) {
            $validatedData['minat_luar_negeri'] = (bool)$validatedData['minat_luar_negeri'];
        } else {
            $validatedData['minat_luar_negeri'] = false;
        }

        $userId = Auth::id();
        $validatedData['user_id'] = $userId;

        // Try to find an existing kuesioner for this user
        $kuesioner = Kuesioner::where('user_id', $userId)->first();

        if ($kuesioner) {
            // Update existing record
            $kuesioner->update($validatedData);
        } else {
            // Create new record
            $kuesioner = Kuesioner::create($validatedData);
        }

        session(['kuesioner_terisi' => true]);

        return redirect()->route('dashboard')->with('success', 'Kuesioner berhasil disimpan.');
    }
}