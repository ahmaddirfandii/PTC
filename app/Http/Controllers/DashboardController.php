<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InformasiLowongan;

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
            'UK' => 'dashboard.uk',
            default => 'dashboard.uk',
        };

        $kuesioner = $user->kuesioner; // Check if the user has filled the questionnaire
        $lowongans = InformasiLowongan::orderBy('tanggal', 'desc')->get();

        return view($view, [
            'user' => $user,
            'kuesioner' => $kuesioner,
            'lowongans' => $lowongans,
        ]);
    }
}