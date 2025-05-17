<?php

namespace App\Http\Controllers;

use App\Models\Kuesioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class KuesionerController extends Controller
{
    public function store(Request $request)
    {
        // Check if user is BAK, if so, they cannot access this feature
        $user = Auth::user();
        if ($user->kategori_kerja === 'BAK') {
            return redirect()->route('dashboard')->with('error', 'Maaf, fitur kuesioner hanya tersedia untuk Angkatan Kerja (AKB dan AKTB)');
        }
        
        // Log the request data for debugging
        Log::info('Kuesioner form submitted', ['request_data' => $request->all()]);
        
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

        try {
            // Try to find an existing kuesioner for this user
            $kuesioner = Kuesioner::where('user_id', $userId)->first();

            if ($kuesioner) {
                // Update existing record
                $kuesioner->update($validatedData);
                Log::info('Kuesioner updated', ['user_id' => $userId, 'kuesioner_id' => $kuesioner->id]);
            } else {
                // Create new record
                $kuesioner = Kuesioner::create($validatedData);
                Log::info('Kuesioner created', ['user_id' => $userId, 'kuesioner_id' => $kuesioner->id]);
            }

            session(['kuesioner_terisi' => true]);
            return redirect()->route('dashboard')->with('success', 'Kuesioner berhasil disimpan.');
        } catch (\Exception $e) {
            Log::error('Error saving kuesioner', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan kuesioner. Silakan coba lagi.');
        }
    }
}