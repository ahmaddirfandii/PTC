<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Hrd;
use App\Models\InformasiLowongan;
use App\Models\LamaranLowongan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class HrdController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login-hrd');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nib' => ['required', 'string', 'size:13'],
            'password' => ['required', 'string'],
        ], [
            'nib.required' => 'NIB harus diisi!',
            'nib.size' => 'NIB harus berjumlah 13 digit!',
            'password.required' => 'Password harus diisi!',
        ]);

        // Find HRD by NIB
        $hrd = Hrd::where('nib', $credentials['nib'])->first();

        if (!$hrd) {
            return back()->withErrors([
                'nib' => 'NIB tidak ditemukan.',
            ])->onlyInput('nib');
        }

        // Get the associated user
        $user = $hrd->user;

        // Attempt to authenticate
        if (Hash::check($credentials['password'], $user->password)) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            // Log the login activity
            ActivityLog::create([
                'causer_id' => $user->id,
                'causer_role' => $user->role,
                'event' => 'login',
                'subject_type' => 'user',
                'subject_id' => $user->id,
                'properties' => [
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]
            ]);

            return redirect()->route('hrd.dashboard');
        }

        return back()->withErrors([
            'nib' => 'NIB atau password yang dimasukkan salah.',
        ])->onlyInput('nib');
    }

    public function showRegisterForm()
    {
        return view('auth.register-hrd');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nib' => ['required', 'string', 'size:13', 'unique:hrd,nib'],
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users'],
            'no_kontak_hrd' => [
                'required',
                'string',
                'min:11',
                'max:14',
                'regex:/^(\+62|62)?[\s-]?0?8[1-9]{1}\d{1}[\s-]?\d{4}[\s-]?\d{2,5}$/',
            ],
            'domisili_kecamatan' => ['required', 'string', 'max:255'],
            'domisili_kelurahan' => ['required', 'string', 'max:255'],
            'alamat_domisili' => ['required', 'string'],
            'bidang_usaha' => ['required', 'string'],
            'bentuk_badan_usaha' => ['required', 'string', 'in:PT,CV,Koperasi,UMKM,Yayasan,BUMN,Usaha Dagang,Firma,Lainnya'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'nib.required' => 'NIB harus diisi!',
            'nib.size' => 'NIB harus berjumlah 13 digit!',
            'nib.unique' => 'NIB sudah terdaftar!',
            'nama_perusahaan.required' => 'Nama perusahaan harus diisi!',
            'email.email' => 'Format email tidak valid!',
            'email.unique' => 'Email sudah terdaftar!',
            'no_kontak_hrd.required' => 'Nomor kontak HRD harus diisi!',
            'no_kontak_hrd.min' => 'Nomor kontak minimal 11 digit!',
            'no_kontak_hrd.max' => 'Nomor kontak maksimal 14 digit!',
            'no_kontak_hrd.regex' => 'Format nomor kontak tidak valid! Gunakan format nomor Indonesia.',
            'domisili_kecamatan.required' => 'Kecamatan harus diisi!',
            'domisili_kelurahan.required' => 'Kelurahan harus diisi!',
            'alamat_domisili.required' => 'Alamat domisili harus diisi!',
            'bidang_usaha.required' => 'Bidang usaha harus diisi!',
            'bentuk_badan_usaha.required' => 'Bentuk badan usaha harus diisi!',
            'password.required' => 'Password harus diisi!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
        ]);

        DB::beginTransaction();

        try {
            // Create user account
            $userCreateData = [
                'nik' => $validated['nib'], // Use NIB as NIK for HRD users
                'name' => $validated['nama_perusahaan'],
                'no_telepon' => $validated['no_kontak_hrd'],
                'tempat_lahir' => '-', // Not applicable for HRD
                'tanggal_lahir' => now()->subYears(25), // Dummy date for HRD
                'domisili_kecamatan' => $validated['domisili_kecamatan'],
                'domisili_kelurahan' => $validated['domisili_kelurahan'],
                'alamat' => $validated['alamat_domisili'],
                'profesi' => 'Lainnya', // HRD is categorized as 'Lainnya'
                'password' => Hash::make($validated['password']),
                'role' => 'hrd',
                'kategori_kerja' => 'AKB', // HRD is part of workforce
                'status_profesi_lain' => false,
            ];

            // Only add email if it's not null
            if (isset($validated['email']) && !empty($validated['email'])) {
                $userCreateData['email'] = $validated['email'];
            }

            $user = User::create($userCreateData);

            // Create HRD profile
            Hrd::create([
                'user_id' => $user->id,
                'nib' => $validated['nib'],
                'nama_perusahaan' => $validated['nama_perusahaan'],
                'no_kontak_hrd' => $validated['no_kontak_hrd'],
                'alamat_domisili' => $validated['alamat_domisili'],
                'bidang_usaha' => $validated['bidang_usaha'],
                'bentuk_badan_usaha' => $validated['bentuk_badan_usaha'],
            ]);

            // Assign HRD role using Spatie permission if available
            if (method_exists($user, 'assignRole')) {
                try {
                    $user->assignRole('hrd');
                } catch (\Exception $e) {
                    // Role might not exist yet, continue without error
                }
            }

            DB::commit();

            // Login user after registration
            Auth::login($user);

            return redirect()->route('hrd.dashboard')->with('success', 'Akun HRD berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('HRD Registration Error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return back()->withErrors([
                'error' => 'Terjadi kesalahan saat membuat akun: ' . $e->getMessage()
            ])->withInput();
        }
    }

    public function dashboard()
    {
        $user = Auth::user();
        $hrdData = $user->hrdData;

        // Get lowongan statistics for this HRD using hrd_id
        if ($hrdData) {
            $totalLowongan = InformasiLowongan::where('hrd_id', $hrdData->id)->count();
            $lowonganAktif = InformasiLowongan::where('hrd_id', $hrdData->id)->where('status', 'aktif')->count();
            $lowonganDitutup = InformasiLowongan::where('hrd_id', $hrdData->id)->where('status', 'ditutup')->count();
            $lowonganMenunggu = InformasiLowongan::where('hrd_id', $hrdData->id)->where('keterangan', 'Diproses')->count();
        } else {
            $totalLowongan = 0;
            $lowonganAktif = 0;
            $lowonganDitutup = 0;
            $lowonganMenunggu = 0;
        }

        return view('hrd.dashboard', compact('user', 'hrdData', 'totalLowongan', 'lowonganAktif', 'lowonganDitutup', 'lowonganMenunggu'));
    }

    public function applicants()
    {
        $user = Auth::user();
        $hrdData = $user->hrdData;

        if (!$hrdData) {
            return redirect()->route('hrd.dashboard')->with('error', 'Data HRD tidak ditemukan.');
        }

        // Get all job postings created by this HRD
        $lowonganIds = InformasiLowongan::where('hrd_id', $hrdData->id)->pluck('id');

        // Get all applications for these job postings with user data
        $applicants = LamaranLowongan::whereIn('lowongan_id', $lowonganIds)
            ->with(['user', 'lowongan'])
            ->orderBy('applied_at', 'desc')
            ->paginate(20);

        // Get statistics
        $totalApplicants = LamaranLowongan::whereIn('lowongan_id', $lowonganIds)->count();
        $newApplicants = LamaranLowongan::whereIn('lowongan_id', $lowonganIds)
            ->where('viewed_at', null)
            ->count();

        return view('hrd.applicants', compact('applicants', 'totalApplicants', 'newApplicants', 'hrdData'));
    }

    public function viewApplicant($id)
    {
        $user = Auth::user();
        $hrdData = $user->hrdData;

        if (!$hrdData) {
            return redirect()->route('hrd.dashboard')->with('error', 'Data HRD tidak ditemukan.');
        }

        // Get the application with user and lowongan data
        $application = LamaranLowongan::with(['user', 'lowongan'])
            ->whereHas('lowongan', function($query) use ($hrdData) {
                $query->where('hrd_id', $hrdData->id);
            })
            ->findOrFail($id);

        // Mark as viewed if not already
        if (!$application->viewed_at) {
            $application->update(['viewed_at' => now()]);
        }

        return view('hrd.applicant-detail', compact('application', 'hrdData'));
    }

    public function approveApplicant($id)
    {
        $user = Auth::user();
        $hrdData = $user->hrdData;

        if (!$hrdData) {
            return redirect()->route('hrd.dashboard')->with('error', 'Data HRD tidak ditemukan.');
        }

        // Get the application and verify it belongs to this HRD's job posting
        $application = LamaranLowongan::whereHas('lowongan', function($query) use ($hrdData) {
            $query->where('hrd_id', $hrdData->id);
        })->findOrFail($id);

        // Update approval status
        $application->update([
            'approval_status' => 'accepted',
            'approved_at' => now(),
            'rejected_at' => null,
            'rejection_reason' => null
        ]);

        return redirect()->back()->with('success', 'Pelamar berhasil diterima!');
    }

    public function rejectApplicant(Request $request, $id)
    {
        $user = Auth::user();
        $hrdData = $user->hrdData;

        if (!$hrdData) {
            return redirect()->route('hrd.dashboard')->with('error', 'Data HRD tidak ditemukan.');
        }

        // Validate rejection reason
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ], [
            'rejection_reason.required' => 'Alasan penolakan harus diisi!',
            'rejection_reason.max' => 'Alasan penolakan maksimal 500 karakter!'
        ]);

        // Get the application and verify it belongs to this HRD's job posting
        $application = LamaranLowongan::whereHas('lowongan', function($query) use ($hrdData) {
            $query->where('hrd_id', $hrdData->id);
        })->findOrFail($id);

        // Update approval status
        $application->update([
            'approval_status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'rejected_at' => now(),
            'approved_at' => null
        ]);

        return redirect()->back()->with('success', 'Pelamar berhasil ditolak!');
    }
}
