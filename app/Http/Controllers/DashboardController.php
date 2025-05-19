<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InformasiLowongan;
use App\Models\Pengaduan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        // Hanya user yang memiliki satu role yaitu 'user' saja yang boleh akses
        if ($user->getRoleNames()->count() !== 1 || !$user->hasRole('user')) {
            abort(403, 'Anda tidak berhak mengakses dashboard user.');
        }
        
        $user = auth()->user();
        
        // Tentukan view berdasarkan kategori_kerja
        $view = match($user->kategori_kerja) {
            'AKB' => 'dashboard.akb',
            'AKTB' => 'dashboard.aktb',
            'BAK' => 'dashboard.bak',
            default => 'dashboard.bak',
        };

        $kuesioner = $user->kuesioner; // Check if the user has filled the questionnaire
        $lowongans = InformasiLowongan::where('status', 'aktif')
            ->orderBy('tanggal', 'desc')
            ->get();

        // Cek apakah ada sesi notifikasi kuesioner
        $showKuesionerNotification = session('kuesioner_terisi', false);
        
        // Hapus session kuesioner_terisi agar tidak muncul lagi pada refresh berikutnya
        if ($showKuesionerNotification) {
            session()->forget('kuesioner_terisi');
        }
        
        // Ambil data pengaduan user
        $pengaduan = Pengaduan::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view($view, [
            'user' => $user,
            'kuesioner' => $kuesioner,
            'lowongans' => $lowongans,
            'pengaduan' => $pengaduan,
            'showKuesionerNotification' => $showKuesionerNotification,
        ]);
    }
}