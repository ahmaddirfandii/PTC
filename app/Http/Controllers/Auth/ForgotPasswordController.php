<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ForgotPasswordRequest;
use App\Notifications\NewForgotPasswordRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ForgotPasswordController extends Controller
{
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request)
    {
        try {
            // Validate basic fields
            $validated = $request->validate([
                'nik' => 'required|string|max:16',
                'nama_lengkap' => 'required|string',
                'nomor_telepon' => 'required|string',
            ]);

            // Validate user credentials
            $user = \App\Models\User::where('nik', $validated['nik'])->first();

            if (!$user) {
                return back()->withErrors(['nik' => 'NIK tidak ditemukan.']);
            }

            // Handle file upload
            $ktpFile = $request->file('ktp_file');
            
            if (!$ktpFile) {
                return back()->withErrors(['ktp_file' => 'File KTP tidak ditemukan.']);
            }

            // Validate file type and size
            if (!in_array($ktpFile->getClientOriginalExtension(), ['jpg', 'jpeg', 'png', 'gif'])) {
                return back()->withErrors(['ktp_file' => 'File harus berformat JPG, JPEG, PNG, atau GIF.']);
            }

            if ($ktpFile->getSize() > 2048 * 1024) { // 2MB in bytes
                return back()->withErrors(['ktp_file' => 'Ukuran file maksimal 2MB.']);
            }

            // Store the file in public directory with consistent naming
            $ktpPath = $ktpFile->store('forgot-password', 'public');
            
            // Create forgot password request with user data
            $forgotPasswordRequest = ForgotPasswordRequest::create([
                'nik' => $request->nik,
                'nama_lengkap' => $request->nama_lengkap,
                'nomor_telepon' => $request->nomor_telepon,
                'ktp_file' => $ktpPath,  // Store the full path
                'status' => 'pending'
            ]);

            // Create forgot password request with user data
            $forgotPasswordRequest = ForgotPasswordRequest::create([
                'nik' => $validated['nik'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'nomor_telepon' => $validated['nomor_telepon'],
                'ktp_file' => $ktpPath,
                'status' => 'pending',
                'keterangan' => 'Permintaan reset password dengan verifikasi KTP',
                'user_id' => $user->id
            ]);

            // Notify admin/super admin
            $admins = \App\Models\User::whereHas('roles', function($query) {
                $query->where('name', 'super_admin');
            })->get();

            // Add user data to the request for notification
            $forgotPasswordRequest->user = $user;

            foreach ($admins as $admin) {
                $admin->notify(new NewForgotPasswordRequest($forgotPasswordRequest));
            }

            // Redirect to login page with success message
            return redirect()->route('login')->with('success', 'Permintaan reset password telah dikirim. Admin akan segera memproses permintaan Anda.');

        } catch (\Exception $e) {
            return back()->withErrors(['ktp_file' => 'Terjadi kesalahan saat mengunggah file: ' . $e->getMessage()]);
        }
    }
}
