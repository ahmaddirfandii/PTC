<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kuesioner;
use App\Models\ProfilAngkatanKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Carbon\Carbon;
use App\Models\ActivityLog;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'nik' => ['required', 'string', 'size:16'],
            'password' => ['required', 'string'],
        ], [
            'nik.required' => 'NIK harus diisi!',
            'nik.size' => 'NIK harus berjumlah 16 digit!',
            'password.required' => 'Password harus diisi!',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            // Log the login activity
            $user = Auth::user();
            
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
            
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'nik' => 'NIK atau password yang dimasukkan salah.',
        ])->onlyInput('nik');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // Add custom validation rule for age (15-64 years)
        $request->validate([
            'tanggal_lahir' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $birthDate = Carbon::parse($value);
                    $age = $birthDate->age;
                    
                    if ($age < 15 || $age > 64) {
                        $fail('Usia harus antara 15 sampai 64 tahun.');
                    }
                },
            ],
        ]);
        
        $validated = $request->validate([
            'nik' => ['required', 'string', 'size:16', 'unique:users'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users'],
            'no_telepon' => [
                'required', 
                'string', 
                'min:11', 
                'max:14',
                'regex:/^(\+62|62)?[\s-]?0?8[1-9]{1}\d{1}[\s-]?\d{4}[\s-]?\d{2,5}$/',
            ],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'],
            'domisili_kecamatan' => ['required', 'string', 'max:255'],
            'domisili_kelurahan' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'profesi' => ['required', 'string', 'in:IRT,Mahasiswa,Siswa,Lainnya'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'nik.required' => 'NIK harus diisi!',
            'nik.size' => 'NIK harus berjumlah 16 digit!',
            'nik.unique' => 'NIK sudah terdaftar!',
            'name.required' => 'Nama harus diisi!',
            'email.email' => 'Format email tidak valid!',
            'email.unique' => 'Email sudah terdaftar!',
            'no_telepon.required' => 'Nomor telepon harus diisi!',
            'no_telepon.min' => 'Nomor telepon minimal 11 digit!',
            'no_telepon.max' => 'Nomor telepon maksimal 14 digit!',
            'no_telepon.regex' => 'Format nomor telepon tidak valid! Gunakan format nomor Indonesia.',
            'tempat_lahir.required' => 'Tempat lahir harus diisi!',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi!',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid!',
            'domisili_kecamatan.required' => 'Kecamatan harus diisi!',
            'domisili_kelurahan.required' => 'Kelurahan harus diisi!',
            'alamat.required' => 'Alamat harus diisi!',
            'profesi.required' => 'Profesi harus diisi!',
            'password.required' => 'Password harus diisi!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
        ]);

        $userCreateData = [
            'nik' => $validated['nik'],
            'name' => $validated['name'],
            'no_telepon' => $validated['no_telepon'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'domisili_kecamatan' => $validated['domisili_kecamatan'],
            'domisili_kelurahan' => $validated['domisili_kelurahan'],
            'alamat' => $validated['alamat'],
            'profesi' => $validated['profesi'],
            'password' => Hash::make($validated['password']),
            'kategori_kerja' => 'BAK', // Default value
            'status_profesi_lain' => false, // Default value
            'role' => 'user', // Set default role to 'user'
        ];

        // Only add email if it's not null
        if (isset($validated['email']) && !empty($validated['email'])) {
            $userCreateData['email'] = $validated['email'];
        }

        $user = User::create($userCreateData);

        // Double check if role was set, if not, update it
        if (empty($user->role)) {
            $user->update(['role' => 'user']);
        }
        
        // Also assign role using Spatie permission if being used
        if (method_exists($user, 'assignRole')) {
            try {
                $user->assignRole('user');
            } catch (\Exception $e) {
                // Role might not exist yet, continue without error
            }
        }

        // Login user setelah registrasi
        Auth::login($user);

        // Arahkan ke halaman profesi lain untuk semua user
        return redirect()->route('profesi-lain');
    }

    public function statusPekerjaan()
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return view('auth.status-pekerjaan');
    }

    public function updateStatusPekerjaan(Request $request)
    {
        $user = Auth::user();
        $previousKategori = $user->kategori_kerja;
        
        if ($request->input('action') === 'no_job') {
            // Jika user tidak bekerja
            // Cek profesi untuk menentukan kategori_kerja
            if (in_array($user->profesi, ['IRT', 'Mahasiswa', 'Siswa'])) {
                // Jika profesi adalah IRT, Mahasiswa, atau Siswa, maka termasuk BAK
                $user->kategori_kerja = 'BAK';
            } else {
                // Jika profesi lainnya, maka termasuk AKTB
                $user->kategori_kerja = 'AKTB';
            }
            
            $user->status_profesi_lain = false;
            $user->profesi_lain = null;
            $user->save();

            // Hapus data kuesioner jika user berubah menjadi BAK
            if ($previousKategori !== 'BAK' && $user->kategori_kerja === 'BAK') {
                $this->deleteKuesionerData($user->id);
            }

            // Buat profil angkatan kerja jika AKTB
            if ($user->kategori_kerja === 'AKTB') {
                ProfilAngkatanKerja::create([
                    'user_id' => $user->id,
                    'status_pekerjaan' => 'Tidak Bekerja',
                    'profesi_lain' => null,
                ]);
            }
        } else {
            // Validasi jika user mengisi pekerjaan
            $validated = $request->validate([
                'pekerjaan' => ['required', 'string', 'max:255'],
            ], [
                'pekerjaan.required' => 'Pekerjaan harus diisi!',
                'pekerjaan.max' => 'Pekerjaan maksimal 255 karakter!',
            ]);

            // Update user - jika punya pekerjaan, selalu masuk kategori AKB
            $user->kategori_kerja = 'AKB';
            $user->status_profesi_lain = true;
            $user->profesi_lain = $validated['pekerjaan'];
            $user->save();

            // Buat profil angkatan kerja
            ProfilAngkatanKerja::create([
                'user_id' => $user->id,
                'status_pekerjaan' => 'Bekerja',
                'profesi_lain' => $validated['pekerjaan'],
            ]);
        }

        // Redirect ke dashboard
        return redirect()->route('dashboard');
    }

    public function profesiLain()
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return view('auth.profesi-lain');
    }

    public function updateProfesiLain(Request $request)
    {
        $user = Auth::user();
        $previousKategori = $user->kategori_kerja;
        
        if ($request->input('action') === 'no_profession') {
            // Jika user tidak memiliki profesi lain
            // Cek profesi untuk menentukan kategori_kerja
            if (in_array($user->profesi, ['IRT', 'Mahasiswa', 'Siswa'])) {
                // Jika profesi adalah IRT, Mahasiswa, atau Siswa, maka termasuk BAK
                $user->kategori_kerja = 'BAK';
            } else {
                // Jika profesi lainnya, maka termasuk AKTB
                $user->kategori_kerja = 'AKTB';
            }
            
            $user->status_profesi_lain = false;
            $user->profesi_lain = null;
            $user->save();
            
            // Hapus data kuesioner jika user berubah menjadi BAK
            if ($previousKategori !== 'BAK' && $user->kategori_kerja === 'BAK') {
                $this->deleteKuesionerData($user->id);
            }
        } else {
            // Validasi jika user mengisi profesi lain
            $validated = $request->validate([
                'profesi_lain' => ['required', 'string', 'max:255'],
            ], [
                'profesi_lain.required' => 'Profesi lain harus diisi!',
                'profesi_lain.max' => 'Profesi lain maksimal 255 karakter!',
            ]);

            // Update user - jika punya profesi lain, selalu masuk kategori AKB
            $user->kategori_kerja = 'AKB';
            $user->status_profesi_lain = true;
            $user->profesi_lain = $validated['profesi_lain'];
            $user->save();

            // Buat profil angkatan kerja
            ProfilAngkatanKerja::create([
                'user_id' => $user->id,
                'status_pekerjaan' => 'Bekerja',
                'profesi_lain' => $validated['profesi_lain'],
            ]);
        }

        // Redirect ke dashboard
        return redirect()->route('dashboard');
    }

    public function profesiUtama()
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return view('auth.profesi-utama');
    }

    public function updateProfesiUtama(Request $request)
    {
        $validated = $request->validate([
            'profesi' => ['required', 'string', 'in:Mahasiswa,Siswa,IRT,Lainnya'],
        ], [
            'profesi.required' => 'Profesi utama harus dipilih!',
            'profesi.in' => 'Profesi utama harus salah satu dari: Mahasiswa, Siswa, IRT, atau Lainnya',
        ]);
        
        $user = Auth::user();
        $previousKategori = $user->kategori_kerja;
        $user->profesi = $validated['profesi'];
        
        // Cek profesi untuk menentukan kategori_kerja jika tidak memiliki profesi lain
        if (!$user->status_profesi_lain) {
            if (in_array($user->profesi, ['IRT', 'Mahasiswa', 'Siswa'])) {
                // Jika profesi adalah IRT, Mahasiswa, atau Siswa, maka termasuk BAK
                $user->kategori_kerja = 'BAK';
            } else {
                // Jika profesi lainnya, maka termasuk AKTB
                $user->kategori_kerja = 'AKTB';
            }
        }
        
        $user->save();
        
        // Hapus data kuesioner jika user berubah menjadi BAK
        if ($previousKategori !== 'BAK' && $user->kategori_kerja === 'BAK') {
            $this->deleteKuesionerData($user->id);
        }
        
        return redirect()->route('dashboard')->with('success', 'Profesi utama berhasil diperbarui');
    }

    /**
     * Helper method to delete kuesioner data for a user
     */
    private function deleteKuesionerData($userId)
    {
        try {
            $kuesioner = Kuesioner::where('user_id', $userId)->first();
            if ($kuesioner) {
                $kuesioner->delete();
                Log::info('Kuesioner deleted due to user category change to BAK', ['user_id' => $userId]);
            }
        } catch (\Exception $e) {
            Log::error('Error deleting kuesioner data', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
