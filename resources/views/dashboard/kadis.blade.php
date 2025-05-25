@extends('layouts.app')

@push('styles')
<!-- Highcharts CSS -->
<style>
    .highcharts-figure, .highcharts-data-table table {
        min-width: 310px; 
        max-width: 800px;
        margin: 1em auto;
    }
    .highcharts-data-table table {
        font-family: Verdana, sans-serif;
        border-collapse: collapse;
        border: 1px solid #EBEBEB;
        margin: 10px auto;
        text-align: center;
        width: 100%;
        max-width: 500px;
    }
    
    /* Custom styles for kadis dashboard */
    .status-nav-item {
        transition: all 0.2s ease-in-out;
    }
    
    .status-nav-item:hover {
        background-color: #fef2f2; /* red-50 */
        color: #dc2626; /* red-600 */
    }
    
    .status-nav-item:hover .nav-indicator {
        background-color: #dc2626; /* red-600 */
    }
    
    .status-nav-item:hover svg {
        color: #dc2626; /* red-500 */
    }
    
    .bg-red-50 {
        background-color: #fef2f2; /* red-50 */
    }
    
    .text-red-600 {
        color: #dc2626; /* red-600 */
    }
    
    .border-red-200 {
        border-color: #fecaca; /* red-200 */
    }
</style>
@endpush

@push('scripts')
<!-- Chart.js Core -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>

<!-- Highcharts Core -->
<script src="https://code.highcharts.com/highcharts.js"></script>
<!-- Highcharts Drilldown -->
<script src="https://code.highcharts.com/modules/drilldown.js"></script>
<!-- Highcharts Data -->
<script src="https://code.highcharts.com/modules/data.js"></script>
<!-- Highcharts Exporting -->
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<!-- Highcharts Export Data -->
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<!-- Highcharts Accessibility -->
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<!-- Custom Dashboard Charts -->
<script src="{{ asset('js/kadis-charts.js') }}"></script>

<!-- Dashboard.js untuk responsivitas sidebar -->
<script src="{{ asset('js/dashboard.js') }}"></script>

<!-- Script untuk visualisasi sudah dipindahkan ke file terpisah kadis-charts.js -->
@endpush

@section('content')
<div class="flex flex-col min-h-screen bg-gray-100" data-theme-color="red">
    <x-dashboard.mobile-menu-button themeColor="red" />
    
    <!-- Main Content with Sidebar -->
    <div class="flex flex-1">
        <x-dashboard.sidebar title="Kadis Dashboard" subtitle="Kepala Dinas" themeColor="red">
            <x-slot name="navItems">
                <x-dashboard.sidebar-item target="ringkasan" text="Ringkasan" themeColor="red" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' />" />
                <x-dashboard.sidebar-item target="statistik-pengguna" text="Statistik Pengguna" themeColor="red" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z' />" />
                <x-dashboard.sidebar-item target="statistik-ketenagakerjaan" text="Statistik Ketenagakerjaan" themeColor="red" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z' />" />
                <x-dashboard.sidebar-item target="kinerja-sistem" text="Kinerja Sistem" themeColor="red" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' />" />
                
                <!-- Logout Button -->
                <div class="mt-6 pt-4 border-t border-red-200">
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full flex items-center px-3 py-2.5 sm:px-4 sm:py-3 text-gray-700 hover:bg-red-50 rounded-xl hover:text-red-600 transition-all duration-200 ease-in-out group">
                            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-red-500 transition-colors duration-200 ease-in-out flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span class="font-medium">Keluar</span>
                        </button>
                    </form>
                </div>
            </x-slot>
        </x-dashboard.sidebar>

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-10">
                <x-dashboard.header :userName="auth()->user()->name" />

                <!-- Ringkasan Card -->
                <x-dashboard.section id="ringkasan">
                    <x-dashboard.section-header title="Ringkasan SIMNAKERPARE" accentColor="red" />
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <x-dashboard.info-card title="Total Pengguna" iconColor="red" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z' />">
                            <p class="text-3xl font-bold text-gray-800">{{ $totalUsers }}</p>
                            <p class="text-sm text-gray-500 mt-2">Total pengguna dalam sistem</p>
                        </x-dashboard.info-card>
                        
                        <x-dashboard.info-card title="Angkatan Kerja" iconColor="blue" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z' />">
                            <p class="text-3xl font-bold text-gray-800">{{ $totalAKB }}</p>
                            <p class="text-sm text-gray-500 mt-2">Angkatan Kerja Bekerja</p>
                        </x-dashboard.info-card>
                        
                        <x-dashboard.info-card title="Pencari Kerja" iconColor="green" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z' />">
                            <p class="text-3xl font-bold text-gray-800">{{ $totalAKTB }}</p>
                            <p class="text-sm text-gray-500 mt-2">Angkatan Kerja Tidak Bekerja</p>
                        </x-dashboard.info-card>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <div class="bg-white rounded-xl shadow-sm p-6 h-full">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Distribusi Pengguna</h3>
                            <div class="h-64">
                                <canvas id="userDistributionChart"></canvas>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl shadow-sm p-6 h-full">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Statistik Bulanan</h3>
                            <div class="h-64">
                                <canvas id="monthlyStatsChart"></canvas>
                            </div>
                        </div>
                    </div>
                </x-dashboard.section>

                <!-- Statistik Pengguna Section -->
                <x-dashboard.section id="statistik-pengguna">
                    <x-dashboard.section-header title="Statistik Pengguna" accentColor="red" />
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <div class="bg-white rounded-xl shadow-sm p-6 h-full">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Sebaran Pendidikan</h3>
                            <div class="h-64">
                                <canvas id="educationDistributionChart"></canvas>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl shadow-sm p-6 h-full">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Sebaran Umur</h3>
                            <div class="h-64">
                                <canvas id="ageDistributionChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 gap-6 mb-8">
                        <div class="bg-white rounded-xl shadow-sm p-6 h-full">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Lokasi Domisili</h3>
                            <div class="h-80">
                                <figure class="highcharts-figure">
                                    <div id="domicileDistributionChart" class="w-full h-full"></div>
                                </figure>
                            </div>
                        </div>
                    </div>
                </x-dashboard.section>

                <!-- Statistik Ketenagakerjaan Section -->
                <x-dashboard.section id="statistik-ketenagakerjaan">
                    <x-dashboard.section-header title="Statistik Ketenagakerjaan" accentColor="red" />
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <div class="bg-white rounded-xl shadow-sm p-6 h-full">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Keterampilan Paling Diharapkan</h3>
                            <div class="h-80">
                                <canvas id="topSkillsChart"></canvas>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl shadow-sm p-6 h-full">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Keterampilan Paling Banyak Saat Ini</h3>
                            <div class="h-80">
                                <canvas id="currentSkillsChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <div class="bg-white rounded-xl shadow-sm p-6 h-full">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Minat Bekerja di Luar Negeri</h3>
                            <div class="h-64">
                                <canvas id="foreignWorkInterestChart"></canvas>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl shadow-sm p-6 h-full">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Distribusi Pengalaman Kerja</h3>
                            <div class="h-64">
                                <canvas id="workExperienceChart"></canvas>
                            </div>
                        </div>
                    </div>
                </x-dashboard.section>

                <!-- Kinerja Sistem Section -->
                <x-dashboard.section id="kinerja-sistem">
                    <x-dashboard.section-header title="Kinerja Sistem" accentColor="red" />
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <x-dashboard.info-card title="Pendaftaran Baru" iconColor="green" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z' />">
                            <p class="text-3xl font-bold text-gray-800">{{ \App\Models\User::where('created_at', '>=', now()->subDays(30))->whereNotIn('role', ['admin', 'super_admin', 'kabid', 'kadis'])->count() }}</p>
                            <p class="text-sm text-gray-500 mt-2">Pengguna baru dalam 30 hari terakhir</p>
                        </x-dashboard.info-card>
                        
                        <x-dashboard.info-card title="Total Kuesioner" iconColor="blue" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' />">
                            <p class="text-3xl font-bold text-gray-800">{{ \App\Models\Kuesioner::count() }}</p>
                            <p class="text-sm text-gray-500 mt-2">Kuesioner yang telah diisi</p>
                        </x-dashboard.info-card>
                        
                        <x-dashboard.info-card title="Aktivitas Harian" iconColor="purple" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z' />">
                            <p class="text-3xl font-bold text-gray-800">{{ \App\Models\ActivityLog::where('event', 'login')->where('created_at', '>=', now()->subHours(24))->whereHas('causer', function($query) { $query->whereNotIn('role', ['admin', 'super_admin', 'kadis', 'kabid']); })->distinct('causer_id')->count('causer_id') }}</p>
                            <p class="text-sm text-gray-500 mt-2">Pengguna login dalam 24 jam terakhir</p>
                        </x-dashboard.info-card>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <div class="bg-white rounded-xl shadow-sm p-6 h-full">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Aktivitas Pengguna (Multi-Metrik)</h3>
                            <div class="h-64">
                                <canvas id="userActivityChart"></canvas>
                            </div>
                            <div class="text-sm text-gray-500 mt-2 text-center">
                                <p>Menampilkan aktivitas login, pengisian kuesioner, dan update profil</p>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl shadow-sm p-6 h-full">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Pendaftaran Pengguna</h3>
                            <div class="h-64">
                                <canvas id="userRegistrationChart"></canvas>
                            </div>
                        </div>
                    </div>
                </x-dashboard.section>
            </div>
        </main>
    </div>
</div> <!-- End of flex-col min-h-screen -->

@push('scripts')
<!-- Chart.js sudah diimport di atas -->
<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
<script>
// Fungsi untuk inisialisasi semua chart Chart.js
function initializeChartJS() {
    console.log('Initializing Chart.js charts...');
    
    // --- User Distribution Chart ---
    new Chart(document.getElementById('userDistributionChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Angkatan Kerja Bekerja', 'Angkatan Kerja Tidak Bekerja', 'Bukan Angkatan Kerja'],
            datasets: [{
                data: [
                    {{ $totalAKB }}, 
                    {{ $totalAKTB }}, 
                    {{ $totalBAK }}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('js/kadis-charts.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded - Inisialisasi chart...');
    const domisiliData = {!! json_encode($domicileData) !!};
    const drilldownData = {!! json_encode($domicileDrilldownData) !!};
    
    console.log('Data domisili:', domisiliData);
    console.log('Data drilldown:', drilldownData);
    
    // Periksa kesesuaian ID drilldown
    if (domisiliData && drilldownData) {
        const kecamatanIDs = domisiliData.map(item => item.name);
        console.log('Kecamatan IDs:', kecamatanIDs);
        
        const drilldownIDs = drilldownData.map(item => item.id);
        console.log('Drilldown IDs:', drilldownIDs);
        
        // Periksa kecamatan mana yang tidak memiliki data drilldown
        kecamatanIDs.forEach(kecID => {
            if (!drilldownIDs.includes(kecID)) {
                console.warn(`Kecamatan ${kecID} tidak memiliki data drilldown!`);
            }
        });
    }

    // Inisialisasi chart domisili dengan Highcharts
    initDomicileChart(domisiliData, drilldownData);
    
    // Menyiapkan semua data untuk Chart.js
    const chartJSData = {
        // User Distribution
        totalAKB: {{ $totalAKB }},
        totalAKTB: {{ $totalAKTB }},
        totalBAK: {{ $totalBAK }},
        
        // Monthly Stats
        monthlyLabels: {!! json_encode($monthlyLabels) !!},
        monthlyRegistrations: {!! json_encode($monthlyRegistrations) !!},
        monthlyActivity: {!! json_encode($monthlyActivity) !!},
        
        // Education
        educationLabels: {!! json_encode($educationLabels) !!},
        educationValues: {!! json_encode($educationValues) !!},
        
        // Age
        ageLabels: {!! json_encode($ageLabels) !!},
        ageValues: {!! json_encode($ageValues) !!},
        
        // Skills
        skillLabels: {!! json_encode($skillLabels) !!},
        skillValues: {!! json_encode($skillValues) !!},
        
        // Keterampilan Saat Ini
        currentSkillLabels: {!! json_encode($currentSkillLabels) !!},
        currentSkillValues: {!! json_encode($currentSkillValues) !!},
        
        // Foreign Work Interest
        foreignWorkLabels: {!! json_encode($foreignWorkLabels) !!},
        foreignWorkValues: {!! json_encode($foreignWorkValues) !!},
        
        // Work Experience
        experienceLabels: {!! json_encode($experienceLabels) !!},
        experienceValues: {!! json_encode($experienceValues) !!},
        
        // User Activity Multi-Metric
        activityMultiMetricLabels: {!! json_encode($activityMultiMetricLabels) !!},
        activityLoginCounts: {!! json_encode($activityLoginCounts) !!},
        activityPengaduanCounts: {!! json_encode($activityPengaduanCounts) !!},
        activityKuesionerCounts: {!! json_encode($activityKuesionerCounts) !!},
        
        // User Registration
        registrationLabels: {!! json_encode($registrationLabels) !!},
        registrationValues: {!! json_encode($registrationValues) !!}
    };
    
    // Inisialisasi semua chart lainnya dengan Chart.js
    initChartJS(chartJSData);
});
</script>
@endpush
@endsection
