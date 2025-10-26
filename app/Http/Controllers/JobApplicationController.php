<?php

namespace App\Http\Controllers;

use App\Models\LamaranLowongan;
use App\Models\InformasiLowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class JobApplicationController extends Controller
{
    /**
     * Apply for a job
     */
    public function apply($lowonganId)
    {
        $user = Auth::user();
        $lowongan = InformasiLowongan::findOrFail($lowonganId);
        
        // Check if user has already applied
        $existingApplication = LamaranLowongan::where('user_id', $user->id)
            ->where('lowongan_id', $lowonganId)
            ->first();
            
        if ($existingApplication) {
            // If already applied, just return the existing application
            return response()->json([
                'success' => true,
                'application' => $existingApplication,
                'is_new' => false
            ]);
        }
        
        // Get user's kuesioner data
        $kuesioner = $user->kuesioner;
        
        // Get user's profile data from profil_angkatan_kerja table
        $profile = $user->profilAngkatanKerja;
        
        // Get user's latest education
        $pendidikanTerakhir = null;
        $pendidikanInfo = '';
        
        // Try to get education information from kuesioner first
        if ($kuesioner && !empty($kuesioner->latar_belakang_pendidikan)) {
            $pendidikanInfo = $kuesioner->latar_belakang_pendidikan;
        } 
        // If not available in kuesioner, try to get from user's profile
        elseif ($profile && !empty($profile->pendidikan_terakhir)) {
            $pendidikanInfo = $profile->pendidikan_terakhir;
        } 
        // As a last resort, use a default value
        else {
            $pendidikanInfo = 'Pendidikan terakhir tidak tersedia';
        }
        
        // Prepare application data with fallback values
        $userData = [
            'user_id' => $user->id,
            'lowongan_id' => $lowongan->id,
            'nik' => $user->nik ?? '',
            'nama_lengkap' => $user->name,
            'email' => $user->email,
            'telepon' => $user->no_telepon ?? '',
            'alamat' => $user->alamat ?? ($profile->alamat ?? ''),
            'jenis_kelamin' => $user->jenis_kelamin ?? ($profile->jenis_kelamin ?? 'L'),
            'tanggal_lahir' => $user->tanggal_lahir ?? ($profile->tanggal_lahir ?? now()->subYears(20)),
            'pendidikan_terakhir' => $pendidikanInfo,
            'pengalaman_kerja' => $kuesioner->pengalaman_kerja ?? 'Tidak ada pengalaman kerja',
            'cv_path' => $user->cv_path ?? 'default_cv.pdf',
            'keterangan' => $kuesioner ? 
                'Keterampilan: ' . ($kuesioner->keterampilan_saat_ini ?? 'Tidak ada data') . 
                '\nMinat Luar Negeri: ' . ($kuesioner->minat_luar_negeri ? 'Ya' : 'Tidak') : 
                'Tidak ada data kuesioner',
            'status' => 'applied',
            'external_url' => $lowongan->link_pendaftaran,
            'applied_at' => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ];
        
        // Create new application
        $application = new LamaranLowongan($userData);
        
        $application->save();
        
        return response()->json([
            'success' => true,
            'application' => $application,
            'is_new' => true
        ]);
    }
    
    /**
     * Track when a user clicks on the external application link
     */
    public function trackClick($applicationId)
    {
        $application = LamaranLowongan::where('id', $applicationId)
            ->where('user_id', Auth::id())
            ->firstOrFail();
            
        $application->trackClick();
        
        // Redirect to the external URL
        return redirect()->away($application->external_url);
    }
    
    /**
     * Get application status
     */
    public function status($lowonganId)
    {
        $application = LamaranLowongan::where('user_id', Auth::id())
            ->where('lowongan_id', $lowonganId)
            ->first();
            
        if (!$application) {
            return response()->json(['applied' => false]);
        }
        
        return response()->json([
            'applied' => true,
            'status' => $application->status,
            'applied_at' => $application->applied_at,
            'clicked_at' => $application->clicked_at,
            'external_url' => $application->external_url,
            'application_id' => $application->id
        ]);
    }
}
