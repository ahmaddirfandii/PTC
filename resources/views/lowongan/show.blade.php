@extends('layouts.app')

@section('styles')
<style>
    /* Global styles */
    :root {
        --job-header-gradient-from: #4338ca;
        --job-header-gradient-to: #6366f1;
        --apply-shadow-color: rgba(79, 70, 229, 0.2);
    }
    
    .dark {
        --job-header-gradient-from: #312e81;
        --job-header-gradient-to: #4f46e5;
        --apply-shadow-color: rgba(79, 70, 229, 0.5);
    }
    
    /* Styling untuk spacing dan layout */
    html { scroll-padding-top: 5rem; }
    
    /* Breadcrumb fixed */
    .breadcrumb-container {
        background-color: var(--bg-breadcrumb, #f9fafb);
        border-bottom: 1px solid var(--border-breadcrumb, #e5e7eb);
        position: fixed;
        top: 4rem;
        left: 0;
        right: 0;
        z-index: 20;
        transition: all 0.3s ease;
    }
    
    .dark .breadcrumb-container {
        --bg-breadcrumb: #111827;
        --border-breadcrumb: #1f2937;
    }
    
    /* Header style dengan gradien */
    .job-header {
        background: linear-gradient(135deg, var(--job-header-gradient-from), var(--job-header-gradient-to));
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .job-header::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3z' fill='%23ffffff' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
        opacity: 0.3;
    }
    
    /* Card styling */
    .card-highlight {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .card-highlight:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    
    .dark .card-highlight:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.4), 0 4px 6px -2px rgba(0, 0, 0, 0.3);
    }
    
    /* Section styling */
    .section-title {
        position: relative;
        padding-left: 1rem;
    }
    
    .section-title::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0.25rem;
        bottom: 0.25rem;
        width: 4px;
        background: linear-gradient(to bottom, var(--job-header-gradient-from), var(--job-header-gradient-to));
        border-radius: 9999px;
    }
    
    /* Apply button animation */
    .apply-btn {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .apply-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px var(--apply-shadow-color);
    }
    
    /* Styling untuk animasi */
    @keyframes fade-in {
        0% { opacity: 0; transform: translateY(10px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slide-in-left {
        0% { opacity: 0; transform: translateX(-10px); }
        100% { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes slide-in-right {
        0% { opacity: 0; transform: translateX(10px); }
        100% { opacity: 1; transform: translateX(0); }
    }
    
    .animate-fade-in {
        animation: fade-in 0.5s ease-out forwards;
    }
    
    .animate-slide-in-left {
        animation: slide-in-left 0.5s ease-out forwards;
    }
    
    .animate-slide-in-right {
        animation: slide-in-right 0.5s ease-out forwards;
    }
</style>
@endsection

@section('content')
<!-- Fixed Breadcrumb Navigation -->
<div class="breadcrumb-container py-2 shadow-sm dark:shadow-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb">
            <ol class="flex items-center text-sm">
                <li class="flex items-center">
                    <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                        <svg class="flex-shrink-0 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                    </a>
                    <span class="mx-2 text-gray-400 dark:text-gray-600">/</span>
                </li>
                <li class="flex items-center">
                    <a href="{{ route('lowongan.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">Lowongan</a>
                    <span class="mx-2 text-gray-400 dark:text-gray-600">/</span>
                </li>
                <li class="text-gray-900 dark:text-gray-200 font-medium truncate max-w-xs">
                    {{ $lowongan->judul }}
                </li>
            </ol>
        </nav>
    </div>
</div>

<!-- Main content with proper spacing -->
<div class="pt-28 pb-12 bg-gray-50 dark:bg-gray-900 min-h-screen animate-fade-in"> <!-- pt-28 memberikan ruang untuk navbar + breadcrumb -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Job Header Card -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden border border-gray-200 dark:border-gray-700 mb-6 card-highlight animate-fade-in">
            <div class="job-header px-6 py-8 md:py-10 relative z-10">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200">
                                {{ $lowongan->jenis_lowongan === 'dalam_negeri' ? 'Dalam Negeri' : 'Luar Negeri' }}
                            </span>
                            
                            @if(isset($lowongan->jenis_pekerjaan))
                                @php
                                    $colors = [
                                        'penuh_waktu' => [
                                            'bg' => 'bg-indigo-100 dark:bg-indigo-900', 
                                            'text' => 'text-indigo-800 dark:text-indigo-200', 
                                            'label' => 'Penuh Waktu'
                                        ],
                                        'paruh_waktu' => [
                                            'bg' => 'bg-orange-100 dark:bg-orange-900', 
                                            'text' => 'text-orange-800 dark:text-orange-200', 
                                            'label' => 'Paruh Waktu'
                                        ],
                                        'magang' => [
                                            'bg' => 'bg-teal-100 dark:bg-teal-900', 
                                            'text' => 'text-teal-800 dark:text-teal-200', 
                                            'label' => 'Magang'
                                        ],
                                        'kontrak' => [
                                            'bg' => 'bg-pink-100 dark:bg-pink-900', 
                                            'text' => 'text-pink-800 dark:text-pink-200', 
                                            'label' => 'Kontrak'
                                        ],
                                        'freelance' => [
                                            'bg' => 'bg-purple-100 dark:bg-purple-900', 
                                            'text' => 'text-purple-800 dark:text-purple-200', 
                                            'label' => 'Freelance'
                                        ]
                                    ];
                                    $jobType = $lowongan->jenis_pekerjaan;
                                    $colorConfig = isset($colors[$jobType]) 
                                        ? $colors[$jobType] 
                                        : ['bg' => 'bg-gray-100 dark:bg-gray-700', 'text' => 'text-gray-800 dark:text-gray-200', 'label' => ucfirst(str_replace('_', ' ', $jobType))];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $colorConfig['bg'] }} {{ $colorConfig['text'] }}">
                                    {{ $colorConfig['label'] }}
                                </span>
                            @endif
                            
                            @if($lowongan->status == 'aktif')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 dark:bg-emerald-900 text-emerald-800 dark:text-emerald-200">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200">
                                    Tidak Aktif
                                </span>
                            @endif
                        </div>
                        
                        <h1 class="text-2xl md:text-3xl font-bold text-white mb-2">{{ $lowongan->judul }}</h1>
                        @if(isset($lowongan->posisi))
                            <h2 class="text-lg md:text-xl text-white text-opacity-90 dark:text-opacity-95 mb-3">{{ $lowongan->posisi }}</h2>
                        @endif
                        
                        <div class="flex flex-col sm:flex-row sm:items-center sm:flex-wrap gap-3 text-white text-opacity-90 dark:text-opacity-95 text-sm">
                            <div class="flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-white text-opacity-80 dark:text-opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Diposting: {{ $lowongan->tanggal->format('d M Y') }}</span>
                            </div>
                            
                            @if(isset($lowongan->batas_pendaftaran))
                                <div class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-white text-opacity-80 dark:text-opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="{{ $lowongan->batas_pendaftaran < now() ? 'font-medium text-red-200 dark:text-red-300' : '' }}">
                                        Deadline: {{ $lowongan->batas_pendaftaran->format('d M Y') }}
                                        @if($lowongan->batas_pendaftaran < now())
                                            <span class="ml-1 text-xs bg-red-500 bg-opacity-30 px-1.5 py-0.5 rounded">Berakhir</span>
                                        @endif
                                    </span>
                                </div>
                            @endif

                            @if(isset($lowongan->perusahaan))
                                <div class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-white text-opacity-80 dark:text-opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <span>{{ $lowongan->perusahaan }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    @if(isset($lowongan->link_pendaftaran) && $lowongan->link_pendaftaran)
                        <a href="{{ $lowongan->link_pendaftaran }}" target="_blank" class="mt-4 md:mt-0 inline-flex justify-center items-center px-5 py-2.5 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-700 dark:hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800 apply-btn transition-all duration-300">
                            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
                            </svg>
                            Lamar Sekarang
                        </a>
                    @elseif($lowongan->status == 'aktif')
                        <a href="#apply-section" class="mt-4 md:mt-0 inline-flex justify-center items-center px-5 py-2.5 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-700 dark:hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800 apply-btn transition-all duration-300">
                            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
                            </svg>
                            Lihat Cara Melamar
                        </a>
                    @endif
                </div>
            </div>
            
            @if(isset($lowongan->poster) && $lowongan->poster)
                <div class="px-6 py-4 bg-indigo-50 dark:bg-indigo-900 bg-opacity-40 dark:bg-opacity-20 border-t border-indigo-100 dark:border-indigo-900 text-center">
                    <div class="flex justify-center items-center gap-2">
                        <svg class="h-5 w-5 text-indigo-500 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <a href="{{ asset('storage/' . $lowongan->poster) }}" target="_blank" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors">
                            Lihat Poster Lowongan
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Job Details Content -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Main Content: Description (2/3 width on medium screens) -->
            <div class="md:col-span-2 space-y-6">
                <!-- Job Description Card -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden border border-gray-200 dark:border-gray-700 card-highlight animate-slide-in-left">
                    <div class="px-6 py-4 bg-indigo-50 dark:bg-indigo-900/20 border-b border-indigo-100 dark:border-indigo-900/50">
                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 section-title">Deskripsi Pekerjaan</h2>
                    </div>
                    <div class="p-6">
                        <div class="prose prose-indigo dark:prose-invert prose-headings:text-gray-900 dark:prose-headings:text-gray-100 prose-p:text-gray-700 dark:prose-p:text-gray-300 prose-a:text-indigo-600 dark:prose-a:text-indigo-400 prose-li:text-gray-700 dark:prose-li:text-gray-300 max-w-none">
                            {!! $lowongan->deskripsi !!}
                        </div>
                    </div>
                </div>

                <!-- Kualifikasi Card -->
                @if(isset($lowongan->kualifikasi) && trim(strip_tags($lowongan->kualifikasi)) != "")
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden border border-gray-200 dark:border-gray-700 card-highlight animate-slide-in-left" style="animation-delay: 0.1s">
                    <div class="px-6 py-4 bg-indigo-50 dark:bg-indigo-900/20 border-b border-indigo-100 dark:border-indigo-900/50">
                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 section-title">Kualifikasi</h2>
                    </div>
                    <div class="p-6">
                        <div class="prose prose-indigo dark:prose-invert prose-headings:text-gray-900 dark:prose-headings:text-gray-100 prose-p:text-gray-700 dark:prose-p:text-gray-300 prose-a:text-indigo-600 dark:prose-a:text-indigo-400 prose-li:text-gray-700 dark:prose-li:text-gray-300 max-w-none">
                            {!! $lowongan->kualifikasi !!}
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar (1/3 width on medium screens) -->
            <div class="md:col-span-1 space-y-6">
                <!-- Company Card -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden border border-gray-200 dark:border-gray-700 card-highlight animate-slide-in-right">
                    <div class="px-6 py-4 bg-indigo-50 dark:bg-indigo-900/20 border-b border-indigo-100 dark:border-indigo-900/50">
                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 section-title">Informasi Perusahaan</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-12 h-12 bg-indigo-100 dark:bg-indigo-900/50 rounded-full flex items-center justify-center shadow-sm">
                                <svg class="h-6 w-6 text-indigo-600 dark:text-indigo-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-base font-medium text-gray-800 dark:text-gray-200">{{ $lowongan->perusahaan }}</h3>
                            </div>
                        </div>
                        
                        @if(isset($lowongan->lokasi))
                        <div class="flex items-start p-3 bg-gray-50 dark:bg-gray-800/80 rounded-lg">
                            <svg class="h-5 w-5 text-indigo-500 dark:text-indigo-400 mr-3 mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                            </svg>
                            <div>
                                <h3 class="text-sm font-medium text-gray-800 dark:text-gray-200">Lokasi</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $lowongan->lokasi }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if(isset($lowongan->kontak))
                        <div class="flex items-start p-3 bg-gray-50 dark:bg-gray-800/80 rounded-lg">
                            <svg class="h-5 w-5 text-indigo-500 dark:text-indigo-400 mr-3 mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                            </svg>
                            <div>
                                <h3 class="text-sm font-medium text-gray-800 dark:text-gray-200">Kontak</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $lowongan->kontak }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Job Details Card -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden border border-gray-200 dark:border-gray-700 card-highlight animate-slide-in-right" style="animation-delay: 0.1s" id="apply-section">
                    <div class="px-6 py-4 bg-indigo-50 dark:bg-indigo-900/20 border-b border-indigo-100 dark:border-indigo-900/50">
                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 section-title">Detail Pekerjaan</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        @if(isset($lowongan->posisi))
                        <div class="flex items-start p-3 bg-gray-50 dark:bg-gray-800/80 rounded-lg">
                            <svg class="h-5 w-5 text-indigo-500 dark:text-indigo-400 mr-3 mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd" />
                                <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z" />
                            </svg>
                            <div>
                                <h3 class="text-sm font-medium text-gray-800 dark:text-gray-200">Posisi</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $lowongan->posisi }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if(isset($lowongan->jenis_pekerjaan))
                        <div class="flex items-start p-3 bg-gray-50 dark:bg-gray-800/80 rounded-lg">
                            <svg class="h-5 w-5 text-indigo-500 dark:text-indigo-400 mr-3 mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd" />
                            </svg>
                            <div>
                                <h3 class="text-sm font-medium text-gray-800 dark:text-gray-200">Jenis Pekerjaan</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ ucwords(str_replace('_', ' ', $lowongan->jenis_pekerjaan)) }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if(isset($lowongan->gaji) && $lowongan->gaji)
                        <div class="flex items-start p-3 bg-gray-50 dark:bg-gray-800/80 rounded-lg">
                            <svg class="h-5 w-5 text-indigo-500 dark:text-indigo-400 mr-3 mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z" />
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd" />
                            </svg>
                            <div>
                                <h3 class="text-sm font-medium text-gray-800 dark:text-gray-200">Gaji</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $lowongan->gaji }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if(isset($lowongan->jenis_lowongan))
                        <div class="flex items-start p-3 bg-gray-50 dark:bg-gray-800/80 rounded-lg">
                            <svg class="h-5 w-5 text-indigo-500 dark:text-indigo-400 mr-3 mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                            </svg>
                            <div>
                                <h3 class="text-sm font-medium text-gray-800 dark:text-gray-200">Lokasi Kerja</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $lowongan->jenis_lowongan === 'dalam_negeri' ? 'Dalam Negeri' : 'Luar Negeri' }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if(isset($lowongan->batas_pendaftaran))
                        <div class="flex items-start">
                            <svg class="h-5 w-5 text-indigo-500 mr-2 mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                            </svg>
                            <div>
                                <h3 class="text-sm font-medium text-gray-800">Batas Pendaftaran:</h3>
                                <p class="text-sm {{ $lowongan->batas_pendaftaran < now() ? 'text-red-500 font-medium' : 'text-gray-500' }}">
                                    {{ $lowongan->batas_pendaftaran->format('d M Y') }}
                                    @if($lowongan->batas_pendaftaran < now())
                                        (Berakhir)
                                    @endif
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Apply Section -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 card-highlight">
                    <div class="px-6 py-4 bg-indigo-50 border-b border-indigo-100">
                        <h2 class="text-lg font-medium text-gray-900 section-title">Lamar Lowongan</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        @if(isset($lowongan->poster) && $lowongan->poster)
                        <div class="mb-4">
                            <h3 class="text-sm font-medium text-gray-800 mb-2">Poster Lowongan:</h3>
                            <div class="rounded-lg overflow-hidden border border-gray-200 bg-white">
                                <img src="{{ asset('storage/' . $lowongan->poster) }}" alt="Poster {{ $lowongan->judul }}" class="w-full object-contain max-h-96">
                            </div>
                            <div class="mt-2 text-center">
                                <a href="{{ asset('storage/' . $lowongan->poster) }}" target="_blank" class="text-sm text-indigo-600 hover:text-indigo-800 inline-flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                    Lihat Ukuran Penuh
                                </a>
                            </div>
                        </div>
                        @endif
                        
                        <div class="bg-indigo-50 p-4 rounded-lg text-sm text-indigo-800 border border-indigo-100">
                            <p>Untuk melamar lowongan ini, harap siapkan dokumen berikut:</p>
                            <ul class="list-disc pl-5 mt-2 space-y-1">
                                <li>Surat lamaran kerja</li>
                                <li>CV atau Daftar Riwayat Hidup</li>
                                <li>Fotokopi Ijazah</li>
                                <li>Fotokopi KTP</li>
                            </ul>
                        </div>
                        
                        @if(isset($lowongan->link_pendaftaran) && $lowongan->link_pendaftaran)
                            <a href="{{ $lowongan->link_pendaftaran }}" target="_blank" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 apply-btn">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                                Lamar via Website
                            </a>
                        @else
                            <div class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 apply-btn">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Saya Tertarik dan Ingin Melamar
                            </div>
                        @endif
                        
                        <div class="text-center mt-2 text-gray-500 text-xs">
                            <p>Atau datang langsung ke kantor kami</p>
                        </div>
                </div>
                
                <!-- Related Jobs Section -->
                @if(isset($relatedJobs) && $relatedJobs->count() > 0)
                <!-- Related Jobs Card -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden border border-gray-200 dark:border-gray-700 mt-6 card-highlight animate-slide-in-right" style="animation-delay: 0.2s">
                    <div class="px-6 py-4 bg-indigo-50 dark:bg-indigo-900/20 border-b border-indigo-100 dark:border-indigo-900/50">
                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 section-title">Lowongan Terkait</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach($relatedJobs as $related)
                                <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    <h3 class="text-base font-medium text-gray-900 dark:text-gray-100">
                                        <a href="{{ route('lowongan.show', $related->id) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">{{ $related->judul }}</a>
                                    </h3>
                                    <div class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                        <span class="font-medium">{{ $related->perusahaan }}</span>
                                        @if(isset($related->lokasi)) · {{ $related->lokasi }} @endif
                                    </div>
                                    
                                    <div class="flex flex-wrap gap-2 my-2">
                                        @if(isset($related->jenis_pekerjaan))
                                            @php
                                                $colors = [
                                                    'penuh_waktu' => ['bg' => 'bg-indigo-100 dark:bg-indigo-900/70', 'text' => 'text-indigo-800 dark:text-indigo-200', 'label' => 'Penuh Waktu'],
                                                    'paruh_waktu' => ['bg' => 'bg-orange-100 dark:bg-orange-900/70', 'text' => 'text-orange-800 dark:text-orange-200', 'label' => 'Paruh Waktu'],
                                                    'magang' => ['bg' => 'bg-teal-100 dark:bg-teal-900/70', 'text' => 'text-teal-800 dark:text-teal-200', 'label' => 'Magang'],
                                                    'kontrak' => ['bg' => 'bg-pink-100 dark:bg-pink-900/70', 'text' => 'text-pink-800 dark:text-pink-200', 'label' => 'Kontrak'],
                                                    'freelance' => ['bg' => 'bg-purple-100 dark:bg-purple-900/70', 'text' => 'text-purple-800 dark:text-purple-200', 'label' => 'Freelance']
                                                ];
                                                $jobType = $related->jenis_pekerjaan;
                                                $colorConfig = isset($colors[$jobType]) ? $colors[$jobType] : ['bg' => 'bg-gray-100 dark:bg-gray-700', 'text' => 'text-gray-800 dark:text-gray-200', 'label' => ucfirst(str_replace('_', ' ', $jobType))];
                                            @endphp
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $colorConfig['bg'] }} {{ $colorConfig['text'] }}">
                                                {{ $colorConfig['label'] }}
                                            </span>
                                        @endif
                                        
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900/70 text-blue-800 dark:text-blue-200">
                                            {{ $related->jenis_lowongan === 'dalam_negeri' ? 'Dalam Negeri' : 'Luar Negeri' }}
                                        </span>
                                    </div>
                                    
                                    <div class="flex flex-wrap items-center justify-between mt-2 gap-2">
                                        <div class="flex items-center text-xs text-gray-500 dark:text-gray-400">
                                            <svg class="w-3 h-3 mr-1 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span>{{ $related->tanggal->format('d M Y') }}</span>
                                        </div>
                                        
                                        <a href="{{ route('lowongan.show', $related->id) }}" class="text-xs inline-flex items-center text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors">
                                            <span>Lihat Detail</span>
                                            <svg class="ml-1 w-3 h-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
                
                <!-- Back Button -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden p-5 text-center mt-6 card-highlight animate-slide-in-right" style="animation-delay: 0.3s">
                    <a href="{{ route('lowongan.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors">
                        <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        Kembali ke Daftar Lowongan
                    </a>
                </div>
                
                @push('scripts')
            </div>
        </div>
        </div>
        
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth scroll untuk #apply-section
        const applyButtons = document.querySelectorAll('a[href="#apply-section"]');
        
        applyButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 120, // Offset for fixed header
                        behavior: 'smooth'
                    });
                    
                    // Add highlight effect
                    targetElement.classList.add('ring-4', 'ring-indigo-200', 'ring-opacity-50', 'dark:ring-indigo-900', 'dark:ring-opacity-50');
                    setTimeout(() => {
                        targetElement.classList.remove('ring-4', 'ring-indigo-200', 'ring-opacity-50', 'dark:ring-indigo-900', 'dark:ring-opacity-50');
                    }, 1500);
                }
            });
        });
        
        // Check system dark mode preference
        const darkModeMediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
        const handleDarkModeChange = (e) => {
            if (e.matches) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        };
        
        // Initial check
        handleDarkModeChange(darkModeMediaQuery);
        
        // Listen for changes
        darkModeMediaQuery.addEventListener('change', handleDarkModeChange);
    });
</script>
@endpush
</div>
</div>
@endsection
