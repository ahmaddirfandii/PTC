<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;
use App\Models\InformasiLowongan;
use App\Models\Pengaduan;
use App\Models\User;
use App\Models\Kuesioner;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Check if user has any of the allowed roles
        $allowedRoles = ['user', 'akb'];
        $userRoles = $user->getRoleNames()->toArray();
        
        // If user doesn't have any of the allowed roles, deny access
        if (empty(array_intersect($allowedRoles, $userRoles))) {
            abort(403, 'Anda tidak berhak mengakses dashboard ini.');
        }
        
        // Redirect to the appropriate dashboard based on user role
        if ($user->hasRole('akb')) {
            return redirect()->route('dashboard.akb');
        }
        
        // Tentukan view berdasarkan kategori_kerja
        $view = match($user->kategori_kerja) {
            'AKB' => 'dashboard.akb',
            'AKTB' => 'dashboard.aktb',
            'BAK' => 'dashboard.bak',
            default => 'dashboard.bak',
        };

        $kuesioner = $user->kuesioner; // Check if the user has filled the questionnaire
        $lowongans = InformasiLowongan::where('status', 'aktif')
            ->where('keterangan', 'Diterima')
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
    
    /**
     * Dashboard Khusus AKB (Angkatan Kerja Baru)
     */
    public function akb()
    {
        $user = auth()->user();
        
        // Hanya user dengan role 'akb' yang boleh akses
        if (!$user->hasRole('akb')) {
            abort(403, 'Anda tidak berhak mengakses dashboard AKB.');
        }
        
        $kuesioner = $user->kuesioner;
        $lowongans = InformasiLowongan::where('status', 'aktif')
            ->where('keterangan', 'Diterima')
            ->orderBy('tanggal', 'desc')
            ->get();
            
        // Ambil data lowongan yang dibuat oleh user AKB ini
        $lowonganSaya = InformasiLowongan::where('admin_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(5);
            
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
        
        return view('dashboard.akb', [
            'user' => $user,
            'kuesioner' => $kuesioner,
            'lowongans' => $lowongans,
            'lowonganSaya' => $lowonganSaya,
            'pengaduan' => $pengaduan,
            'showKuesionerNotification' => $showKuesionerNotification,
        ]);
    }
    
    /**
     * Dashboard Khusus Kepala Dinas (Kadis)
     */
    public function kadis()
    {
        $user = auth()->user();
        
        // Hanya user dengan role 'kadis' yang boleh akses
        if (!$user->hasRole('kadis')) {
            abort(403, 'Anda tidak berhak mengakses dashboard Kepala Dinas.');
        }
        
        // Exclude admin/superadmin users from all visualizations
        $nonAdminQuery = function($query) {
            return $query->whereNotIn('role', ['admin', 'superadmin', 'kabid', 'kadis']);
        };
        
        // Data dasar untuk dashboard
        $totalUsers = User::where($nonAdminQuery)->count();
        $totalAKB = User::where('kategori_kerja', 'AKB')->where($nonAdminQuery)->count();
        $totalAKTB = User::where('kategori_kerja', 'AKTB')->where($nonAdminQuery)->count();
        $totalBAK = User::where('kategori_kerja', 'BAK')->where($nonAdminQuery)->count();
        $totalKuesioner = Kuesioner::count();
        $newUsers = User::where('created_at', '>=', now()->subDays(30))->where($nonAdminQuery)->count();
        $activeUsers = User::where('updated_at', '>=', now()->subDays(1))->where($nonAdminQuery)->whereNotIn('role', ['admin', 'superadmin', 'kadis', 'kabid'])->count();
        
        // Data untuk monthly stats chart
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $startOfMonth = $month->copy()->startOfMonth();
            $endOfMonth = $month->copy()->endOfMonth();
            
            $monthlyStats[] = [
                'month' => $month->format('M'),
                'new_users' => User::whereBetween('created_at', [$startOfMonth, $endOfMonth])
                    ->where($nonAdminQuery)
                    ->count(),
                'new_kuesioner' => Kuesioner::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            ];
        }
        
        // Data untuk education distribution chart
        $educationData = Kuesioner::select('latar_belakang_pendidikan', \DB::raw('count(*) as count'))
            ->whereNotNull('latar_belakang_pendidikan')
            ->groupBy('latar_belakang_pendidikan')
            ->orderBy('count', 'desc')
            ->get()
            ->take(7);
        
        // Data untuk age distribution chart (rentang 15-64 tahun dibagi menjadi beberapa kelompok)
        $ageGroups = [
            '15-19' => [\Carbon\Carbon::now()->subYears(19), \Carbon\Carbon::now()->subYears(15)],
            '20-24' => [\Carbon\Carbon::now()->subYears(24), \Carbon\Carbon::now()->subYears(20)],
            '25-29' => [\Carbon\Carbon::now()->subYears(29), \Carbon\Carbon::now()->subYears(25)],
            '30-34' => [\Carbon\Carbon::now()->subYears(34), \Carbon\Carbon::now()->subYears(30)],
            '35-39' => [\Carbon\Carbon::now()->subYears(39), \Carbon\Carbon::now()->subYears(35)],
            '40-44' => [\Carbon\Carbon::now()->subYears(44), \Carbon\Carbon::now()->subYears(40)],
            '45-49' => [\Carbon\Carbon::now()->subYears(49), \Carbon\Carbon::now()->subYears(45)],
            '50-54' => [\Carbon\Carbon::now()->subYears(54), \Carbon\Carbon::now()->subYears(50)],
            '55-59' => [\Carbon\Carbon::now()->subYears(59), \Carbon\Carbon::now()->subYears(55)],
            '60-64' => [\Carbon\Carbon::now()->subYears(64), \Carbon\Carbon::now()->subYears(60)],
        ];
        
        $ageData = [];
        foreach ($ageGroups as $label => $range) {
            $ageData[$label] = User::whereBetween('tanggal_lahir', $range)
                ->where($nonAdminQuery)
                ->count();
        }
        
        // Kelurahan mapping di setiap kecamatan untuk persebaran domisili
        $kelurahanData = [
            'Bacukiki' => [
                'Galung Maloang', 'Lemoe', 'Lompoe', 'Watang Bacukiki'
            ],
            'Bacukiki Barat' => [
                'Bumi Harapan', 'Cappa Galung', 'Kampung Baru', 'Lumpue', 'Sumpang Minangae', 'Tiro Sompe'
            ],
            'Soreang' => [
                'Bukit Harapan', 'Bukit Indah', 'Kampung Pisang', 'Lakessi', 'Ujung Baru', 'Ujung Lare', 'Watang Soreang'
            ],
            'Ujung' => [
                'Labukkang', 'Lapadde', 'Mallusetasi', 'Ujung Bulu', 'Ujung Sabbang'
            ],
        ];
        
        // Data untuk domicile distribution chart (Highcharts)
        $domicileSeries = [];
        $domicileDrilldown = [];
        
        // Ambil seluruh user dengan data domisili
        $users = User::select(['domisili_kecamatan', 'domisili_kelurahan', 'kategori_kerja'])
            ->whereNotNull('domisili_kecamatan')
            ->whereNotNull('domisili_kelurahan')
            ->whereNotIn('role', ['admin', 'superadmin', 'kadis', 'kabid'])            
            ->get();
            
        // Buat struktur penampung dengan default 0 untuk setiap kelurahan
        $counts = [];
        $stackByKategori = [];
        
        foreach ($kelurahanData as $kecamatan => $kelurahans) {
            $counts[$kecamatan] = [];
            $stackByKategori[$kecamatan] = [
                'AKB' => 0,
                'AKTB' => 0,
                'BAK' => 0
            ];
            
            foreach ($kelurahans as $kelurahan) {
                $counts[$kecamatan][$kelurahan] = [
                    'AKB' => 0,
                    'AKTB' => 0,
                    'BAK' => 0
                ];
            }
        }

        // Iterasi data pengguna & lakukan perhitungan
        foreach ($users as $user) {
            $kec = $user->domisili_kecamatan;
            $kel = $user->domisili_kelurahan;
            $kat = $user->kategori_kerja;

            // Abaikan data yang tidak terdaftar di mapping
            if (isset($counts[$kec][$kel][$kat])) {
                $counts[$kec][$kel][$kat]++;
                $stackByKategori[$kec][$kat]++;
            }
        }
        
        // Domicile data akan digunakan untuk bar chart biasa (tidak stacked)
        $domicileData = collect(array_map(function($kecamatan, $count) {
            return ['kecamatan' => $kecamatan, 'count' => array_sum($count)];
        }, array_keys($stackByKategori), array_values($stackByKategori)))
            ->sortByDesc('count')
            ->take(8);
            
        // Data untuk highcharts
        $domicileSeriesData = [];
        foreach ($stackByKategori as $kecamatan => $kategoriCounts) {
            $domicileSeriesData[] = [
                'name' => $kecamatan,
                'y' => array_sum($kategoriCounts),
                'drilldown' => $kecamatan, // Pastikan property drilldown selalu diisi dengan ID kecamatan
                'counts' => $kategoriCounts
            ];
        }
        
        // Buat variabel untuk debug
        $domicileKecamatanList = array_keys($stackByKategori);
        
        // Sort by total count descending
        usort($domicileSeriesData, function($a, $b) {
            return $b['y'] <=> $a['y'];
        });
        
        // Drilldown series data
        foreach ($counts as $kecamatan => $kelurahanCounts) {
            $drillData = [];
            foreach ($kelurahanCounts as $kelurahan => $kategoriCounts) {
                $total = array_sum($kategoriCounts);
                if ($total > 0) {
                    $drillData[] = [
                        'name' => $kelurahan,
                        'y' => $total,
                        'counts' => $kategoriCounts
                    ];
                }
            }
            
            // Sort by total count descending
            usort($drillData, function($a, $b) {
                return $b['y'] <=> $a['y'];
            });
            
            $domicileDrilldown[] = [
                'id' => $kecamatan,
                'name' => "Kelurahan di $kecamatan",
                'data' => $drillData,
            ];
        }
            
        // Data untuk top skills chart
        $skillsData = [];
        $kuesioners = Kuesioner::whereNotNull('keterampilan_diharapkan')->get();
        
        foreach ($kuesioners as $kuesioner) {
            $skills = preg_split('/[;,\-\n]+/', $kuesioner->keterampilan_diharapkan, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($skills as $skill) {
                $trimmedSkill = trim($skill);
                if (!empty($trimmedSkill)) {
                    $formattedSkill = ucwords(mb_strtolower($trimmedSkill));
                    if (!isset($skillsData[$formattedSkill])) {
                        $skillsData[$formattedSkill] = 0;
                    }
                    $skillsData[$formattedSkill]++;
                }
            }
        }
        
        arsort($skillsData);
        $topSkills = array_slice($skillsData, 0, 8, true);
        
        // Data untuk keterampilan saat ini (pengganti employment status chart)
        $currentSkillsData = [];
        $kuesioners = Kuesioner::whereNotNull('keterampilan_saat_ini')->get();
        
        foreach ($kuesioners as $kuesioner) {
            $skills = preg_split('/[;,\-\n]+/', $kuesioner->keterampilan_saat_ini, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($skills as $skill) {
                $trimmedSkill = trim($skill);
                if (!empty($trimmedSkill)) {
                    $formattedSkill = ucwords(mb_strtolower($trimmedSkill));
                    if (!isset($currentSkillsData[$formattedSkill])) {
                        $currentSkillsData[$formattedSkill] = 0;
                    }
                    $currentSkillsData[$formattedSkill]++;
                }
            }
        }
        
        arsort($currentSkillsData);
        $topCurrentSkills = array_slice($currentSkillsData, 0, 8, true);
        
        // Data untuk foreign work interest chart
        $foreignWorkData = [
            'Berminat' => Kuesioner::where('minat_luar_negeri', true)->count(),
            'Tidak Berminat' => Kuesioner::where('minat_luar_negeri', false)->count(),
            'Belum Menjawab' => $totalUsers - Kuesioner::whereNotNull('minat_luar_negeri')->count(),
        ];
        
        // Data untuk work experience chart (dengan penanganan input string yang lebih baik)
        $workExperienceData = [];
        $kuesioners = Kuesioner::whereNotNull('pengalaman_kerja')->get();
        
        $experienceGroups = [
            '<1 tahun' => 0,
            '1-3 tahun' => 0,
            '3-5 tahun' => 0,
            '5-10 tahun' => 0,
            '>10 tahun' => 0,
            'Lain-lain' => 0,
        ];
        
        // Pattern matching yang lebih baik untuk menangani berbagai format input
        $patterns = [
            '<1 tahun' => ['/kurang dari(?: satu| 1) tahun/i', '/0\s*tahun/i', '/<\s*1\s*tahun/i', '/belum ada/i', '/tidak ada/i', '/baru mulai/i', '/belum pernah/i', '/\b(0|zero)\b/i'],
            '1-3 tahun' => ['/\b1\s*[-sampai]\s*3\s*tahun/i', '/\b(1|satu)\s*tahun/i', '/\b(2|dua)\s*tahun/i', '/\b(3|tiga)\s*tahun/i'],
            '3-5 tahun' => ['/\b3\s*[-sampai]\s*5\s*tahun/i', '/\b(4|empat)\s*tahun/i', '/\b(5|lima)\s*tahun/i'],
            '5-10 tahun' => ['/\b5\s*[-sampai]\s*10\s*tahun/i', '/\b(6|enam)\s*tahun/i', '/\b(7|tujuh)\s*tahun/i', '/\b(8|delapan)\s*tahun/i', '/\b(9|sembilan)\s*tahun/i', '/\b(10|sepuluh)\s*tahun/i'],
            '>10 tahun' => ['/\b(>|lebih dari)\s*10\s*tahun/i', '/\b(11|1[1-9]|2[0-9]|[3-9][0-9])\s*tahun/i', '/puluhan tahun/i', '/belasan tahun/i']
        ];
        
        foreach ($kuesioners as $kuesioner) {
            $exp = trim($kuesioner->pengalaman_kerja);
            $matched = false;
            
            // Pengolahan numerik dan range
            if (is_numeric($exp) && (int)$exp >= 0) {
                $years = (int)$exp;
                if ($years < 1) $experienceGroups['<1 tahun']++;
                elseif ($years >= 1 && $years <= 3) $experienceGroups['1-3 tahun']++;
                elseif ($years > 3 && $years <= 5) $experienceGroups['3-5 tahun']++;
                elseif ($years > 5 && $years <= 10) $experienceGroups['5-10 tahun']++;
                else $experienceGroups['>10 tahun']++;
                $matched = true;
            } else {
                // Pattern matching untuk string
                foreach ($patterns as $group => $groupPatterns) {
                    foreach ($groupPatterns as $pattern) {
                        if (preg_match($pattern, $exp)) {
                            $experienceGroups[$group]++;
                            $matched = true;
                            break 2; // Keluar dari kedua loop jika ditemukan
                        }
                    }
                }
            }
            
            // Default untuk yang tidak terklasifikasi
            if (!$matched) {
                $experienceGroups['Lain-lain']++;
            }
        }
        
        // Hapus kategori 'Lain-lain' jika kosong
        if ($experienceGroups['Lain-lain'] == 0) {
            unset($experienceGroups['Lain-lain']);
        }
        
        // Data untuk user activity chart (multi metrik berdasarkan statistik 6 bulan terakhir)
        $multiMetricData = [];
        $multiMetricLabels = [];
        $loginCounts = [];
        $pengaduanCounts = [];
        $kuesionerCounts = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $startOfMonth = $month->copy()->startOfMonth();
            $endOfMonth = $month->copy()->endOfMonth();
            
            $multiMetricLabels[] = $month->format('M');
            
            // Track actual login activities (exclude admin/superadmin)
            $loginCounts[] = ActivityLog::where('event', 'login')
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->whereHas('causer', function($query) {
                    $query->whereNotIn('role', ['admin', 'superadmin', 'kabid', 'kadis']);
                })
                ->count();
            
            // Pengaduan yang disubmit - menggunakan metode yang sama dengan kuesioner untuk konsistensi
            $pengaduanCounts[] = \App\Models\Pengaduan::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
                
            // Debug: Log pengaduan counts untuk bulan ini
            \Log::info('Kadis - Pengaduan counts for ' . $month->format('M') . ': ' . $pengaduanCounts[count($pengaduanCounts) - 1]);
            
            // Pengisian kuesioner
            $kuesionerCounts[] = Kuesioner::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
        }
        
        // Data untuk user registration chart (12 bulan terakhir)
        $userRegistrationData = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $userRegistrationData[$month->format('M')] = User::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->where($nonAdminQuery)
                ->count();
        }
        
        // Persiapkan data untuk Chart.js
        $monthlyLabels = [];
        $monthlyRegistrations = [];
        $monthlyActivity = [];
        
        // Gunakan data 12 bulan terakhir (sesuai dengan userRegistrationData)
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $startOfMonth = $month->copy()->startOfMonth();
            $endOfMonth = $month->copy()->endOfMonth();
            
            $monthlyLabels[] = $month->format('M');
            
            // Registrasi User (Pendaftaran)
            $monthlyRegistrations[] = User::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->where($nonAdminQuery)
                ->count();
            
            // In the monthly activity calculation section (around line 410-435)
            $logins = ActivityLog::where('event', 'login')
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->whereHas('causer', function($query) {
                    $query->whereNotIn('role', ['admin', 'superadmin', 'kadis', 'kabid']);
                })
                ->count();
                
            // Remove user role filtering for pengaduan and kuesioner
            $pengaduan = \App\Models\Pengaduan::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
            $kuesioner = Kuesioner::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();

            // Total semua aktivitas
            $monthlyActivity[] = $logins + $pengaduan + $kuesioner;
        }
        
        // Data pendidikan
        $educationLabels = [];
        $educationValues = [];
        
        foreach ($educationData as $edu) {
            $educationLabels[] = $edu->latar_belakang_pendidikan;
            $educationValues[] = $edu->count;
        }
        
        // Data umur
        $ageLabels = array_keys($ageData);
        $ageValues = array_values($ageData);
        
        // Data keterampilan yang diharapkan
        $skillLabels = array_keys($topSkills);
        $skillValues = array_values($topSkills);
        
        // Data keterampilan saat ini
        $currentSkillLabels = array_keys($topCurrentSkills);
        $currentSkillValues = array_values($topCurrentSkills);
        
        // Data minat kerja luar negeri
        $foreignWorkLabels = array_keys($foreignWorkData);
        $foreignWorkValues = array_values($foreignWorkData);
        
        // Data pengalaman kerja
        $experienceLabels = array_keys($experienceGroups);
        $experienceValues = array_values($experienceGroups);
        
        // Data aktivitas pengguna multi-metrik
        $activityMultiMetricLabels = $multiMetricLabels;
        $activityLoginCounts = $loginCounts;
        $activityPengaduanCounts = $pengaduanCounts;
        $activityKuesionerCounts = $kuesionerCounts;
        
        // Data pendaftaran pengguna
        $registrationLabels = array_keys($userRegistrationData);
        $registrationValues = array_values($userRegistrationData);

        return view('dashboard.kadis', [
            'user' => $user,
            'totalUsers' => $totalUsers,
            'totalAKB' => $totalAKB,
            'totalAKTB' => $totalAKTB,
            'totalBAK' => $totalBAK,
            'totalKuesioner' => $totalKuesioner,
            'newUsers' => $newUsers,
            'activeUsers' => $activeUsers,
            
            // Data untuk chart-chart
            'domicileData' => $domicileSeriesData,
            'domicileDrilldownData' => $domicileDrilldown,
            
            // Data bulanan
            'monthlyLabels' => $monthlyLabels,
            'monthlyRegistrations' => $monthlyRegistrations,
            'monthlyActivity' => $monthlyActivity,
            
            // Data pendidikan
            'educationLabels' => $educationLabels,
            'educationValues' => $educationValues,
            
            // Data umur (15-64 tahun)
            'ageLabels' => $ageLabels,
            'ageValues' => $ageValues,
            
            // Data keterampilan yang diharapkan
            'skillLabels' => $skillLabels,
            'skillValues' => $skillValues,
            
            // Data keterampilan saat ini
            'currentSkillLabels' => $currentSkillLabels,
            'currentSkillValues' => $currentSkillValues,
            
            // Data minat kerja luar negeri
            'foreignWorkLabels' => $foreignWorkLabels,
            'foreignWorkValues' => $foreignWorkValues,
            
            // Data pengalaman kerja
            'experienceLabels' => $experienceLabels,
            'experienceValues' => $experienceValues,
            
            // Data aktivitas pengguna multi-metrik
            'activityMultiMetricLabels' => $activityMultiMetricLabels,
            'activityLoginCounts' => $activityLoginCounts,
            'activityPengaduanCounts' => $activityPengaduanCounts, 
            'activityKuesionerCounts' => $activityKuesionerCounts,
            
            // Data pendaftaran pengguna
            'registrationLabels' => $registrationLabels,
            'registrationValues' => $registrationValues,
        ]);
    }
    
    /**
     * Dashboard Khusus Kepala Bidang (Kabid)
     */
    public function kabid()
    {
        $user = auth()->user();
        
        // Hanya user dengan role 'kabid' yang boleh akses
        if (!$user->hasRole('kabid')) {
            abort(403, 'Anda tidak berhak mengakses dashboard Kepala Bidang.');
        }
        
        // Exclude admin/superadmin users from all visualizations
        $nonAdminQuery = function($query) {
            return $query->whereNotIn('role', ['admin', 'superadmin', 'kadis', 'kabid']);
        };
        
        // Data dasar untuk dashboard
        $totalUsers = User::where($nonAdminQuery)->count();
        $totalAKB = User::where('kategori_kerja', 'AKB')->where($nonAdminQuery)->count();
        $totalAKTB = User::where('kategori_kerja', 'AKTB')->where($nonAdminQuery)->count();
        $totalBAK = User::where('kategori_kerja', 'BAK')->where($nonAdminQuery)->count();
        $totalKuesioner = Kuesioner::count();
        $newUsers = User::where('created_at', '>=', now()->subDays(30))->where($nonAdminQuery)->count();
        $activeUsers = User::where('updated_at', '>=', now()->subDays(1))->where($nonAdminQuery)->whereNotIn('role', ['admin', 'superadmin', 'kadis', 'kabid'])->count();
        
        // Data untuk monthly stats chart
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $startOfMonth = $month->copy()->startOfMonth();
            $endOfMonth = $month->copy()->endOfMonth();
            
            $monthlyStats[] = [
                'month' => $month->format('M'),
                'new_users' => User::whereBetween('created_at', [$startOfMonth, $endOfMonth])
                    ->where($nonAdminQuery)
                    ->count(),
                'new_kuesioner' => Kuesioner::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            ];
        }
        
        // Kelurahan mapping di setiap kecamatan untuk persebaran domisili
        $kelurahanData = [
            'Bacukiki' => [
                'Galung Maloang', 'Lemoe', 'Lompoe', 'Watang Bacukiki'
            ],
            'Bacukiki Barat' => [
                'Bumi Harapan', 'Cappa Galung', 'Kampung Baru', 'Lumpue', 'Sumpang Minangae', 'Tiro Sompe'
            ],
            'Soreang' => [
                'Bukit Harapan', 'Bukit Indah', 'Kampung Pisang', 'Lakessi', 'Ujung Baru', 'Ujung Lare', 'Watang Soreang'
            ],
            'Ujung' => [
                'Labukkang', 'Lapadde', 'Mallusetasi', 'Ujung Bulu', 'Ujung Sabbang'
            ],
        ];
        
        // Data untuk domicile distribution chart (Highcharts)
        $domicileSeries = [];
        $domicileDrilldown = [];
        
        // Ambil seluruh user dengan data domisili
        $users = User::select(['domisili_kecamatan', 'domisili_kelurahan', 'kategori_kerja'])
            ->whereNotNull('domisili_kecamatan')
            ->whereNotNull('domisili_kelurahan')
            ->whereNotIn('role', ['admin', 'superadmin', 'kadis', 'kabid'])
            ->get();
            
        // Buat struktur penampung dengan default 0 untuk setiap kelurahan
        $counts = [];
        $stackByKategori = [];
        
        foreach ($kelurahanData as $kecamatan => $kelurahans) {
            $counts[$kecamatan] = [];
            $stackByKategori[$kecamatan] = [
                'AKB' => 0,
                'AKTB' => 0,
                'BAK' => 0
            ];
            
            foreach ($kelurahans as $kelurahan) {
                $counts[$kecamatan][$kelurahan] = [
                    'AKB' => 0,
                    'AKTB' => 0,
                    'BAK' => 0
                ];
            }
        }

        // Iterasi data pengguna & lakukan perhitungan
        foreach ($users as $user) {
            $kec = $user->domisili_kecamatan;
            $kel = $user->domisili_kelurahan;
            $kat = $user->kategori_kerja;

            // Abaikan data yang tidak terdaftar di mapping
            if (isset($counts[$kec][$kel][$kat])) {
                $counts[$kec][$kel][$kat]++;
                $stackByKategori[$kec][$kat]++;
            }
        }
        
        // Domicile data akan digunakan untuk bar chart biasa (tidak stacked)
        $domicileData = collect(array_map(function($kecamatan, $count) {
            return ['kecamatan' => $kecamatan, 'count' => array_sum($count)];
        }, array_keys($stackByKategori), array_values($stackByKategori)))
            ->sortByDesc('count')
            ->take(8);
            
        // Data untuk highcharts
        $domicileSeriesData = [];
        foreach ($stackByKategori as $kecamatan => $kategoriCounts) {
            $domicileSeriesData[] = [
                'name' => $kecamatan,
                'y' => array_sum($kategoriCounts),
                'drilldown' => $kecamatan, // Pastikan property drilldown selalu diisi dengan ID kecamatan
                'counts' => $kategoriCounts
            ];
        }
        
        // Sort by total count descending
        usort($domicileSeriesData, function($a, $b) {
            return $b['y'] <=> $a['y'];
        });
        
        // Drilldown series data
        foreach ($counts as $kecamatan => $kelurahanCounts) {
            $drillData = [];
            foreach ($kelurahanCounts as $kelurahan => $kategoriCounts) {
                $total = array_sum($kategoriCounts);
                if ($total > 0) {
                    $drillData[] = [
                        'name' => $kelurahan,
                        'y' => $total,
                        'counts' => $kategoriCounts
                    ];
                }
            }
            
            // Sort by total count descending
            usort($drillData, function($a, $b) {
                return $b['y'] <=> $a['y'];
            });
            
            $domicileDrilldown[] = [
                'id' => $kecamatan,
                'name' => "Kelurahan di $kecamatan",
                'data' => $drillData,
            ];
        }
        
        // Data untuk education distribution chart
        $educationData = Kuesioner::select('latar_belakang_pendidikan', \DB::raw('count(*) as count'))
            ->whereNotNull('latar_belakang_pendidikan')
            ->groupBy('latar_belakang_pendidikan')
            ->orderBy('count', 'desc')
            ->get()
            ->take(7);
        
        // Data untuk age distribution chart (rentang 15-64 tahun dibagi menjadi beberapa kelompok)
        $ageGroups = [
            '15-19' => [\Carbon\Carbon::now()->subYears(19), \Carbon\Carbon::now()->subYears(15)],
            '20-24' => [\Carbon\Carbon::now()->subYears(24), \Carbon\Carbon::now()->subYears(20)],
            '25-29' => [\Carbon\Carbon::now()->subYears(29), \Carbon\Carbon::now()->subYears(25)],
            '30-34' => [\Carbon\Carbon::now()->subYears(34), \Carbon\Carbon::now()->subYears(30)],
            '35-39' => [\Carbon\Carbon::now()->subYears(39), \Carbon\Carbon::now()->subYears(35)],
            '40-44' => [\Carbon\Carbon::now()->subYears(44), \Carbon\Carbon::now()->subYears(40)],
            '45-49' => [\Carbon\Carbon::now()->subYears(49), \Carbon\Carbon::now()->subYears(45)],
            '50-54' => [\Carbon\Carbon::now()->subYears(54), \Carbon\Carbon::now()->subYears(50)],
            '55-59' => [\Carbon\Carbon::now()->subYears(59), \Carbon\Carbon::now()->subYears(55)],
            '60-64' => [\Carbon\Carbon::now()->subYears(64), \Carbon\Carbon::now()->subYears(60)],
        ];
        
        $ageData = [];
        foreach ($ageGroups as $label => $range) {
            $ageData[$label] = User::whereBetween('tanggal_lahir', $range)
                ->where($nonAdminQuery)
                ->count();
        }
        
        // Data untuk top skills chart
        $skillsData = [];
        $kuesioners = Kuesioner::whereNotNull('keterampilan_diharapkan')->get();
        
        foreach ($kuesioners as $kuesioner) {
            $skills = preg_split('/[;,\-\n]+/', $kuesioner->keterampilan_diharapkan, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($skills as $skill) {
                $trimmedSkill = trim($skill);
                if (!empty($trimmedSkill)) {
                    $formattedSkill = ucwords(mb_strtolower($trimmedSkill));
                    if (!isset($skillsData[$formattedSkill])) {
                        $skillsData[$formattedSkill] = 0;
                    }
                    $skillsData[$formattedSkill]++;
                }
            }
        }
        
        arsort($skillsData);
        $topSkills = array_slice($skillsData, 0, 8, true);
        
        // Data untuk keterampilan saat ini (pengganti employment status chart)
        $currentSkillsData = [];
        $kuesioners = Kuesioner::whereNotNull('keterampilan_saat_ini')->get();
        
        foreach ($kuesioners as $kuesioner) {
            $skills = preg_split('/[;,\-\n]+/', $kuesioner->keterampilan_saat_ini, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($skills as $skill) {
                $trimmedSkill = trim($skill);
                if (!empty($trimmedSkill)) {
                    $formattedSkill = ucwords(mb_strtolower($trimmedSkill));
                    if (!isset($currentSkillsData[$formattedSkill])) {
                        $currentSkillsData[$formattedSkill] = 0;
                    }
                    $currentSkillsData[$formattedSkill]++;
                }
            }
        }
        
        arsort($currentSkillsData);
        $topCurrentSkills = array_slice($currentSkillsData, 0, 8, true);
        
        // Data untuk foreign work interest chart
        $foreignWorkData = [
            'Berminat' => Kuesioner::where('minat_luar_negeri', true)->count(),
            'Tidak Berminat' => Kuesioner::where('minat_luar_negeri', false)->count(),
            'Belum Menjawab' => $totalUsers - Kuesioner::whereNotNull('minat_luar_negeri')->count(),
        ];
        
        // Data untuk work experience chart (dengan penanganan input string yang lebih baik)
        $workExperienceData = [];
        $kuesioners = Kuesioner::whereNotNull('pengalaman_kerja')->get();
        
        $experienceGroups = [
            '<1 tahun' => 0,
            '1-3 tahun' => 0,
            '3-5 tahun' => 0,
            '5-10 tahun' => 0,
            '>10 tahun' => 0,
            'Lain-lain' => 0,
        ];
        
        // Pattern matching yang lebih baik untuk menangani berbagai format input
        $patterns = [
            '<1 tahun' => ['/kurang dari(?: satu| 1) tahun/i', '/0\s*tahun/i', '/<\s*1\s*tahun/i', '/belum ada/i', '/tidak ada/i', '/baru mulai/i', '/belum pernah/i', '/\b(0|zero)\b/i'],
            '1-3 tahun' => ['/\b1\s*[-sampai]\s*3\s*tahun/i', '/\b(1|satu)\s*tahun/i', '/\b(2|dua)\s*tahun/i', '/\b(3|tiga)\s*tahun/i'],
            '3-5 tahun' => ['/\b3\s*[-sampai]\s*5\s*tahun/i', '/\b(4|empat)\s*tahun/i', '/\b(5|lima)\s*tahun/i'],
            '5-10 tahun' => ['/\b5\s*[-sampai]\s*10\s*tahun/i', '/\b(6|enam)\s*tahun/i', '/\b(7|tujuh)\s*tahun/i', '/\b(8|delapan)\s*tahun/i', '/\b(9|sembilan)\s*tahun/i', '/\b(10|sepuluh)\s*tahun/i'],
            '>10 tahun' => ['/\b(>|lebih dari)\s*10\s*tahun/i', '/\b(11|1[1-9]|2[0-9]|[3-9][0-9])\s*tahun/i', '/puluhan tahun/i', '/belasan tahun/i']
        ];
        
        foreach ($kuesioners as $kuesioner) {
            $exp = trim($kuesioner->pengalaman_kerja);
            $matched = false;
            
            // Pengolahan numerik dan range
            if (is_numeric($exp) && (int)$exp >= 0) {
                $years = (int)$exp;
                if ($years < 1) $experienceGroups['<1 tahun']++;
                elseif ($years >= 1 && $years <= 3) $experienceGroups['1-3 tahun']++;
                elseif ($years > 3 && $years <= 5) $experienceGroups['3-5 tahun']++;
                elseif ($years > 5 && $years <= 10) $experienceGroups['5-10 tahun']++;
                else $experienceGroups['>10 tahun']++;
                $matched = true;
            } else {
                // Pattern matching untuk string
                foreach ($patterns as $group => $groupPatterns) {
                    foreach ($groupPatterns as $pattern) {
                        if (preg_match($pattern, $exp)) {
                            $experienceGroups[$group]++;
                            $matched = true;
                            break 2; // Keluar dari kedua loop jika ditemukan
                        }
                    }
                }
            }
            
            // Default untuk yang tidak terklasifikasi
            if (!$matched) {
                $experienceGroups['Lain-lain']++;
            }
        }
        
        // Hapus kategori 'Lain-lain' jika kosong
        if ($experienceGroups['Lain-lain'] == 0) {
            unset($experienceGroups['Lain-lain']);
        }
        
        // Data untuk user activity chart (multi metrik berdasarkan statistik 6 bulan terakhir)
        $multiMetricData = [];
        $multiMetricLabels = [];
        $loginCounts = [];
        $pengaduanCounts = [];
        $kuesionerCounts = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $startOfMonth = $month->copy()->startOfMonth();
            $endOfMonth = $month->copy()->endOfMonth();
            
            $multiMetricLabels[] = $month->format('M');
            
            // Track actual login activities (exclude admin/superadmin)
            $loginCounts[] = ActivityLog::where('event', 'login')
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->whereHas('causer', function($query) {
                    $query->whereNotIn('role', ['admin', 'superadmin', 'kadis', 'kabid']);
                })
                ->count();
            
            // Pengaduan yang disubmit - menggunakan metode yang sama dengan kuesioner untuk konsistensi
            $pengaduanCounts[] = \App\Models\Pengaduan::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
                
            // Debug: Log pengaduan counts untuk bulan ini
            \Log::info('Kabid - Pengaduan counts for ' . $month->format('M') . ': ' . $pengaduanCounts[count($pengaduanCounts) - 1]);
            
            // Pengisian kuesioner
            $kuesionerCounts[] = Kuesioner::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
        }
        
        // Data untuk user registration chart (12 bulan terakhir)
        $userRegistrationData = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $userRegistrationData[$month->format('M')] = User::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->where($nonAdminQuery)
                ->count();
        }
        
        // Persiapkan data untuk Chart.js
        $monthlyLabels = [];
        $monthlyRegistrations = [];
        $monthlyActivity = [];
        
        // Gunakan data 12 bulan terakhir (sesuai dengan userRegistrationData)
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $startOfMonth = $month->copy()->startOfMonth();
            $endOfMonth = $month->copy()->endOfMonth();
            
            $monthlyLabels[] = $month->format('M');
            
            // Registrasi User (Pendaftaran)
            $monthlyRegistrations[] = User::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->where($nonAdminQuery)
                ->count();
            
            // Aktivitas (Kombinasi Login + Pengaduan + Kuesioner)
            // In the monthly activity calculation section (around line 880-905)
            $logins = ActivityLog::where('event', 'login')
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->whereHas('causer', function($query) {
                    $query->whereNotIn('role', ['admin', 'superadmin', 'kadis', 'kabid']);
                })
                ->count();
                
            // Remove user role filtering for pengaduan and kuesioner
            $pengaduan = \App\Models\Pengaduan::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
            $kuesioner = Kuesioner::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();

            // Total semua aktivitas
            $monthlyActivity[] = $logins + $pengaduan + $kuesioner;
        }
        
        // Just match the basic user counts directly from database
        $newUsers = User::where('created_at', '>=', now()->subDays(30))->where($nonAdminQuery)->count();
        
        // Data preparation for chart visualizations
        $educationLabels = [];
        $educationValues = [];
        foreach ($educationData as $edu) {
            $educationLabels[] = $edu->latar_belakang_pendidikan;
            $educationValues[] = $edu->count;
        }
        
        // Data for age charts
        $ageLabels = array_keys($ageData);
        $ageValues = array_values($ageData);
        
        // Data for skills charts
        $skillLabels = array_keys($topSkills);
        $skillValues = array_values($topSkills);
        
        // Data for current skills chart
        $currentSkillLabels = array_keys($topCurrentSkills);
        $currentSkillValues = array_values($topCurrentSkills);
        
        // Data for foreign work interest chart
        $foreignWorkLabels = array_keys($foreignWorkData);
        $foreignWorkValues = array_values($foreignWorkData);
        
        // Data for work experience chart
        $experienceLabels = array_keys($experienceGroups);
        $experienceValues = array_values($experienceGroups);
        
        // Data for user activity multi-metric chart
        $activityMultiMetricLabels = $multiMetricLabels;
        $activityLoginCounts = $loginCounts;
        $activityPengaduanCounts = $pengaduanCounts;
        $activityKuesionerCounts = $kuesionerCounts;
        
        // Data for user registration chart
        $registrationLabels = array_keys($userRegistrationData);
        $registrationValues = array_values($userRegistrationData);
        
        return view('dashboard.kabid', [
            'user' => $user,
            'totalUsers' => $totalUsers,
            'totalAKB' => $totalAKB,
            'totalAKTB' => $totalAKTB,
            'totalBAK' => $totalBAK,
            'totalKuesioner' => $totalKuesioner,
            'newUsers' => $newUsers,
            'activeUsers' => $activeUsers,
            
            // Data untuk chart-chart
            'domicileData' => $domicileSeriesData,
            'domicileDrilldownData' => $domicileDrilldown,
            
            // Data bulanan
            'monthlyLabels' => $monthlyLabels,
            'monthlyRegistrations' => $monthlyRegistrations,
            'monthlyActivity' => $monthlyActivity,
            
            // Data pendidikan
            'educationLabels' => $educationLabels,
            'educationValues' => $educationValues,
            
            // Data umur (15-64 tahun)
            'ageLabels' => $ageLabels,
            'ageValues' => $ageValues,
            
            // Data keterampilan yang diharapkan
            'skillLabels' => $skillLabels,
            'skillValues' => $skillValues,
            
            // Data keterampilan saat ini
            'currentSkillLabels' => $currentSkillLabels,
            'currentSkillValues' => $currentSkillValues,
            
            // Data minat kerja luar negeri
            'foreignWorkLabels' => $foreignWorkLabels,
            'foreignWorkValues' => $foreignWorkValues,
            
            // Data pengalaman kerja
            'experienceLabels' => $experienceLabels,
            'experienceValues' => $experienceValues,
            
            // Data aktivitas pengguna multi-metrik
            'activityMultiMetricLabels' => $activityMultiMetricLabels,
            'activityLoginCounts' => $activityLoginCounts,
            'activityPengaduanCounts' => $activityPengaduanCounts, 
            'activityKuesionerCounts' => $activityKuesionerCounts,
            
            // Data pendaftaran pengguna
            'registrationLabels' => $registrationLabels,
            'registrationValues' => $registrationValues,
        ]);
    }
}