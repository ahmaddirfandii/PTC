<?php

// File: app/Http/Controllers/Api/V1/Disnaker/StatistikController.php
// (DIPERBARUI) - Penyesuaian API Keterampilan dan Minat Luar Negeri.
namespace App\Http\Controllers\Api\V1\Disnaker;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kuesioner;
use Illuminate\Http\Request; // Ditambahkan untuk Request
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class StatistikController extends Controller
{
    // ... (Fungsi persebaranAngkatanKerja, sebaranPendidikan, persebaranDomisili tetap sama) ...

    /**
     * Menyediakan data agregat persebaran angkatan kerja.
     */
    public function persebaranAngkatanKerja()
    {
        $data = User::select('kategori_kerja', DB::raw('COUNT(*) as count'))
            ->whereNotIn('role', ['admin', 'super_admin', 'kabid', 'kadis'])
            ->groupBy('kategori_kerja')
            ->pluck('count', 'kategori_kerja')
            ->toArray();
        
        $formattedData = [
            'angkatan_kerja_bekerja' => $data['AKB'] ?? 0,
            'angkatan_kerja_tidak_bekerja' => $data['AKTB'] ?? 0,
            'bukan_angkatan_kerja' => $data['BAK'] ?? 0,
            'total' => array_sum($data),
        ];
        
        return response()->json([
            'status' => 'success',
            'message' => 'Data statistik persebaran angkatan kerja berhasil diambil.',
            'data' => $formattedData,
        ]);
    }

    /**
     * Menyediakan data sebaran pendidikan pengguna.
     */
    public function sebaranPendidikan()
    {
        $data = Kuesioner::join('users', 'kuesioners.user_id', '=', 'users.id')
             ->whereNotIn('users.role', ['admin', 'super_admin', 'kabid', 'kadis'])
             ->select('kuesioners.latar_belakang_pendidikan', DB::raw('COUNT(users.id) as count'))
             ->groupBy('kuesioners.latar_belakang_pendidikan')
             ->pluck('count', 'latar_belakang_pendidikan');

        return response()->json([
            'status' => 'success',
            'message' => 'Data statistik sebaran pendidikan berhasil diambil.',
            'data' => $data,
        ]);
    }

    /**
     * Menyediakan data persebaran domisili pengguna per kecamatan dan kelurahan.
     */
    public function persebaranDomisili()
    {
        $users = User::select('domisili_kecamatan', 'domisili_kelurahan', DB::raw('count(*) as total'))
                ->whereNotIn('role', ['admin', 'super_admin', 'kabid', 'kadis'])
                ->groupBy('domisili_kecamatan', 'domisili_kelurahan')
                ->orderBy('domisili_kecamatan')
                ->get();

        $formattedData = [];
        foreach ($users as $user) {
            $kecamatan = $user->domisili_kecamatan;
            $kelurahan = $user->domisili_kelurahan;
            $total = $user->total;

            if (!isset($formattedData[$kecamatan])) {
                $formattedData[$kecamatan] = [
                    'total_kecamatan' => 0,
                    'kelurahan' => [],
                ];
            }

            $formattedData[$kecamatan]['kelurahan'][] = [
                'nama' => $kelurahan,
                'jumlah_pengguna' => $total,
            ];
            $formattedData[$kecamatan]['total_kecamatan'] += $total;
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data persebaran domisili berhasil diambil.',
            'data' => $formattedData,
        ]);
    }

    /**
     * Menyediakan data persebaran umur pengguna.
     * Logika ini konsisten karena mengambil langsung dari sumber data (database)
     * seperti yang seharusnya dilakukan juga oleh DashboardController.
     */
    public function persebaranUmur()
    {
        $data = User::whereNotIn('role', ['admin', 'super_admin', 'kabid', 'kadis'])
            ->select(DB::raw("
                CASE
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 15 AND 19 THEN '15-19'
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 20 AND 24 THEN '20-24'
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 25 AND 29 THEN '25-29'
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 30 AND 34 THEN '30-34'
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 35 AND 39 THEN '35-39'
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 40 AND 44 THEN '40-44'
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 45 AND 49 THEN '45-49'
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 50 AND 54 THEN '50-54'
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 55 AND 59 THEN '55-59'
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 60 AND 64 THEN '60-64'
                    ELSE '65+'
                END as rentang_umur,
                COUNT(*) as jumlah
            "))
            ->groupBy('rentang_umur')
            ->orderBy('rentang_umur')
            ->get()
            ->pluck('jumlah', 'rentang_umur');

        return response()->json([
            'status' => 'success',
            'message' => 'Data persebaran umur berhasil diambil.',
            'data' => $data,
        ]);
    }

    /**
     * (BARU) Menyediakan data keterampilan yang diharapkan.
     */
    public function keterampilanDiharapkan()
    {
        $keterampilan = Kuesioner::whereNotNull('keterampilan_diharapkan')->pluck('keterampilan_diharapkan');
        $skillCounts = $this->countSkills($keterampilan);

        return response()->json([
            'status' => 'success',
            'message' => 'Data keterampilan yang diharapkan berhasil diambil.',
            'data' => $skillCounts,
        ]);
    }

    /**
     * (BARU) Menyediakan data keterampilan saat ini.
     */
    public function keterampilanSaatIni()
    {
        $keterampilan = Kuesioner::whereNotNull('keterampilan_saat_ini')->pluck('keterampilan_saat_ini');
        $skillCounts = $this->countSkills($keterampilan);

        return response()->json([
            'status' => 'success',
            'message' => 'Data keterampilan saat ini berhasil diambil.',
            'data' => $skillCounts,
        ]);
    }

    /**
     * (DIPERBARUI) Menyediakan data minat kerja di luar negeri, termasuk yang belum mengisi.
     */
    public function minatLuarNegeri()
    {
        // Hitung total pengguna non-admin
        $totalUsers = User::whereNotIn('role', ['admin', 'super_admin', 'kabid', 'kadis'])->count();

        // Hitung pengguna yang sudah menjawab
        $answered = Kuesioner::select('minat_luar_negeri', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('minat_luar_negeri')
            ->get()
            ->mapWithKeys(function ($item) {
                $key = $item->minat_luar_negeri ? 'Berminat' : 'Tidak Berminat';
                return [$key => $item->jumlah];
            });
        
        $totalAnswered = $answered->sum();
        
        // Gabungkan semua data
        $data = [
            'Berminat' => $answered['Berminat'] ?? 0,
            'Tidak Berminat' => $answered['Tidak Berminat'] ?? 0,
            'Belum Menentukan' => $totalUsers - $totalAnswered,
        ];

        return response()->json([
            'status' => 'success',
            'message' => 'Data minat kerja di luar negeri berhasil diambil.',
            'data' => $data,
        ]);
    }

    /**
     * Helper function untuk memproses string keterampilan.
     */
    private function countSkills(Collection $skillsCollection): array
    {
        $allSkills = [];
        $skillsCollection->each(function ($item) use (&$allSkills) {
            if ($item) {
                $skills = array_map('trim', explode(',', $item));
                $allSkills = array_merge($allSkills, $skills);
            }
        });

        $counts = array_count_values($allSkills);
        arsort($counts);

        return $counts;
    }
}