<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ProfilAngkatanKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Carbon\Carbon;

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
            
            // Redirect ke dashboard sesuai kategori_kerja
            $user = Auth::user();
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
        $validated = $request->validate([
            'nik' => ['required', 'string', 'size:16', 'unique:users'],
            'name' => ['required', 'string', 'max:255'],
            'no_telepon' => ['required', 'string', 'max:15', 'regex:/^[0-9]+$/'],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:' . Carbon::now()->subYears(15)->format('Y-m-d')],
            'domisili_kecamatan' => ['required', 'string', 'max:255'],
            'domisili_kelurahan' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'profesi' => ['required', 'in:IRT,Mahasiswa,Siswa,Lainnya'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'nik.required' => 'NIK harus diisi!',
            'nik.size' => 'NIK harus berjumlah 16 digit!',
            'nik.unique' => 'NIK sudah digunakan/terdaftar!',
            'name.required' => 'Nama lengkap harus diisi!',
            'name.max' => 'Nama lengkap maksimal 255 karakter!',
            'no_telepon.required' => 'Nomor telepon harus diisi!',
            'no_telepon.max' => 'Nomor telepon maksimal 15 digit!',
            'no_telepon.regex' => 'Nomor telepon hanya boleh berisi angka!',
            'tempat_lahir.required' => 'Tempat lahir harus diisi!',
            'tempat_lahir.max' => 'Tempat lahir maksimal 255 karakter!',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi!',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid!',
            'tanggal_lahir.before_or_equal' => 'Usia minimal 15 tahun!',
            'domisili_kecamatan.required' => 'Kecamatan domisili harus diisi!',
            'domisili_kelurahan.required' => 'Kelurahan domisili harus diisi!',
            'alamat.required' => 'Alamat harus diisi!',
            'profesi.required' => 'Profesi harus dipilih!',
            'profesi.in' => 'Profesi yang dipilih tidak valid!',
            'password.required' => 'Password harus diisi!',
            'password.confirmed' => 'Konfirmasi password tidak sesuai!',
            'password.min' => 'Password minimal 8 karakter!',
        ]);

        $user = User::create([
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
            'kategori_kerja' => 'UK', // Default value
            'status_profesi_lain' => false, // Default value
        ]);

        // Assign role 'user' ke user baru
        $user->assignRole('user');

        // Login user setelah registrasi
        Auth::login($user);

        // Redirect berdasarkan profesi yang dipilih
        if ($validated['profesi'] === 'Lainnya') {
            return redirect()->route('status-pekerjaan');
        } else {
            return redirect()->route('profesi-lain');
        }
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
        
        if ($request->input('action') === 'no_job') {
            // Jika user tidak memiliki pekerjaan
            $user->kategori_kerja = 'AKTB';
            $user->status_profesi_lain = false;
            $user->save();

            // Buat profil angkatan kerja
            ProfilAngkatanKerja::create([
                'user_id' => $user->id,
                'status_pekerjaan' => 'Tidak Bekerja',
                'profesi_lain' => null,
            ]);
        } else {
            // Validasi jika user mengisi pekerjaan
            $validated = $request->validate([
                'pekerjaan' => ['required', 'string', 'max:255'],
            ], [
                'pekerjaan.required' => 'Pekerjaan harus diisi!',
                'pekerjaan.max' => 'Pekerjaan maksimal 255 karakter!',
            ]);

            // Update user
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
        
        if ($request->input('action') === 'no_profession') {
            // Jika user tidak memiliki profesi lain
            $user->kategori_kerja = 'UK';
            $user->status_profesi_lain = false;
            $user->profesi_lain = null;
            $user->save();
        } else {
            // Validasi jika user mengisi profesi lain
            $validated = $request->validate([
                'profesi_lain' => ['required', 'string', 'max:255'],
            ], [
                'profesi_lain.required' => 'Profesi lain harus diisi!',
                'profesi_lain.max' => 'Profesi lain maksimal 255 karakter!',
            ]);

            // Update user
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

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
} 