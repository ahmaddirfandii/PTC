@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 pt-20 pb-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                Lowongan Pekerjaan
            </h1>
            <p class="mt-3 max-w-2xl mx-auto text-xl text-gray-500 sm:mt-4">
                Temukan peluang karir terbaru yang sesuai dengan keahlian dan minat Anda
            </p>
        </div>

        <!-- Filter & Search Section -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8 border border-gray-100">
            <div class="space-y-4">
                <h3 class="text-lg font-medium text-gray-700">Filter Lowongan</h3>
                <div class="flex flex-col md:flex-row gap-4 flex-wrap">
                    <!-- Search Input -->
                    <div class="w-full md:flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input 
                            type="text" 
                            id="searchJudul" 
                            placeholder="Cari berdasarkan judul atau posisi..." 
                            class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg text-sm text-gray-800 bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 ease-in-out"
                        >
                    </div>
                    
                    <!-- Filter Jenis Lowongan -->
                    <div class="w-full md:w-48">
                        <div class="relative">
                            <select 
                                id="filterJenisLowongan" 
                                class="appearance-none block w-full bg-white border border-gray-300 rounded-lg pl-4 pr-10 py-3 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 ease-in-out"
                            >
                                <option value="">Semua Jenis</option>
                                <option value="dalam_negeri">Dalam Negeri</option>
                                <option value="luar_negeri">Luar Negeri</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Filter Jenis Pekerjaan -->
                    <div class="w-full md:w-48">
                        <div class="relative">
                            <select 
                                id="filterJenisPekerjaan" 
                                class="appearance-none block w-full bg-white border border-gray-300 rounded-lg pl-4 pr-10 py-3 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 ease-in-out"
                            >
                                <option value="">Jenis Pekerjaan</option>
                                <option value="penuh_waktu">Penuh Waktu</option>
                                <option value="paruh_waktu">Paruh Waktu</option>
                                <option value="magang">Magang</option>
                                <option value="kontrak">Kontrak</option>
                                <option value="freelance">Freelance</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Filter Status -->
                    <div class="w-full md:w-48">
                        <div class="relative">
                            <select 
                                id="filterStatus" 
                                class="appearance-none block w-full bg-white border border-gray-300 rounded-lg pl-4 pr-10 py-3 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 ease-in-out"
                            >
                                <option value="">Semua Status</option>
                                <option value="aktif">Aktif</option>
                                <option value="tidak_aktif">Tidak Aktif</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Reset Button -->
                    <div class="w-full md:w-auto">
                        <button id="resetFilter" class="w-full md:w-auto px-4 py-3 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-150 ease-in-out">
                            <div class="flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
                                </svg>
                                Reset
                            </div>
                        </button>
                    </div>
                </div>
                
                <!-- Current Filters Tags (only shows when filters are active) -->
                <div id="activeFilters" class="hidden pt-2">
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-500">Filter Aktif:</span>
                        <div id="filterTags" class="flex flex-wrap gap-2"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($lowongans as $lowongan)
                <x-dashboard.lowongan-card :lowongan="$lowongan" />
            @empty
                <div class="col-span-full py-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    <h2 class="mt-2 text-lg font-medium text-gray-900">Tidak ada lowongan</h2>
                    <p class="mt-1 text-sm text-gray-500">Belum ada lowongan pekerjaan yang tersedia saat ini.</p>
                </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        @if($lowongans->hasPages())
        <div class="mt-8 flex justify-center">
            {{ $lowongans->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Lowongan Detail Modal -->
<x-modal.lowongan-detail id="lowonganDetailModal" />

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterJenisLowongan = document.getElementById('filterJenisLowongan');
        const filterJenisPekerjaan = document.getElementById('filterJenisPekerjaan');
        const filterStatus = document.getElementById('filterStatus');
        const searchJudul = document.getElementById('searchJudul');
        const resetFilterBtn = document.getElementById('resetFilter');
        const cards = document.querySelectorAll('.grid > div');
        const activeFilters = document.getElementById('activeFilters');
        const filterTags = document.getElementById('filterTags');
        
        function filterCards() {
            const jenisFilter = filterJenisLowongan.value.toLowerCase();
            const jenisPekerjaanFilter = filterJenisPekerjaan ? filterJenisPekerjaan.value.toLowerCase() : '';
            const statusFilter = filterStatus ? filterStatus.value.toLowerCase() : '';
            const searchTerm = searchJudul.value.toLowerCase();
            
            // Apply filtering
            let visibleCount = 0;
            cards.forEach(card => {
                // Cari semua elemen yang diperlukan untuk filter (dengan pemeriksaan null)
                const jenisElements = card.querySelectorAll('.rounded-full');
                const judulEl = card.querySelector('h3');
                const posisiEl = card.querySelector('h3 + div'); // Elemen posisi biasanya berada setelah judul
                
                // Default nilai jika elemen tidak ditemukan
                let jenisLowonganText = '';
                let jenisPekerjaanText = '';
                let statusText = '';
                const judulText = judulEl ? judulEl.textContent.trim().toLowerCase() : '';
                const posisiText = posisiEl ? posisiEl.textContent.trim().toLowerCase() : '';
                
                // Dapatkan teks dari semua label badge
                jenisElements.forEach(el => {
                    const text = el.textContent.trim().toLowerCase();
                    if (text.includes('dalam negeri') || text.includes('luar negeri')) {
                        jenisLowonganText = text;
                    } else if (text.includes('aktif') || text.includes('tidak aktif')) {
                        statusText = text;
                    } else if (text.includes('penuh waktu') || text.includes('paruh waktu') || 
                              text.includes('magang') || text.includes('kontrak') || 
                              text.includes('freelance')) {
                        jenisPekerjaanText = text;
                    }
                });
                
                // Cek kecocokan filter
                const jenisMatch = jenisFilter === '' || 
                                   (jenisLowonganText.includes(jenisFilter === 'dalam_negeri' ? 'dalam negeri' : 'luar negeri'));
                                   
                const jenisPekerjaanMatch = jenisPekerjaanFilter === '' || 
                                           (jenisPekerjaanText.includes(jenisPekerjaanFilter.replace('_', ' ')));
                                           
                const statusMatch = statusFilter === '' || 
                                    (statusText.includes(statusFilter === 'aktif' ? 'aktif' : 'tidak aktif'));
                                    
                const searchMatch = searchTerm === '' || 
                                    judulText.includes(searchTerm) || 
                                    posisiText.includes(searchTerm);
                
                const shouldShow = jenisMatch && jenisPekerjaanMatch && statusMatch && searchMatch;
                card.style.display = shouldShow ? '' : 'none';
                if (shouldShow) visibleCount++;
            });
            
            // Update active filters display
            updateActiveFilters(jenisFilter, jenisPekerjaanFilter, statusFilter, searchTerm);
            
            // Show no results message if needed
            const noResultsMessage = document.getElementById('noResultsMessage');
            if (noResultsMessage) {
                if (visibleCount === 0 && (jenisFilter !== '' || jenisPekerjaanFilter !== '' || statusFilter !== '' || searchTerm !== '')) {
                    noResultsMessage.classList.remove('hidden');
                } else {
                    noResultsMessage.classList.add('hidden');
                }
            }
        }
        
        function updateActiveFilters(jenisFilter, jenisPekerjaanFilter, statusFilter, searchTerm) {
            // Clear existing filter tags
            filterTags.innerHTML = '';
            
            let hasActiveFilters = false;
            
            // Add jenis lowongan filter tag if active
            if (jenisFilter !== '') {
                hasActiveFilters = true;
                const jenisLabel = jenisFilter === 'dalam_negeri' ? 'Dalam Negeri' : 'Luar Negeri';
                addFilterTag('Jenis: ' + jenisLabel, () => {
                    filterJenisLowongan.value = '';
                    filterCards();
                });
            }
            
            // Add jenis pekerjaan filter tag if active
            if (jenisPekerjaanFilter !== '') {
                hasActiveFilters = true;
                const jenisPekerjaanLabels = {
                    'penuh_waktu': 'Penuh Waktu',
                    'paruh_waktu': 'Paruh Waktu',
                    'magang': 'Magang',
                    'kontrak': 'Kontrak',
                    'freelance': 'Freelance'
                };
                const jenisPekerjaanLabel = jenisPekerjaanLabels[jenisPekerjaanFilter] || jenisPekerjaanFilter;
                addFilterTag('Pekerjaan: ' + jenisPekerjaanLabel, () => {
                    filterJenisPekerjaan.value = '';
                    filterCards();
                });
            }
            
            // Add status filter tag if active
            if (statusFilter !== '') {
                hasActiveFilters = true;
                const statusLabel = statusFilter === 'aktif' ? 'Aktif' : 'Tidak Aktif';
                addFilterTag('Status: ' + statusLabel, () => {
                    filterStatus.value = '';
                    filterCards();
                });
            }
            
            // Add search term filter tag if active
            if (searchTerm !== '') {
                hasActiveFilters = true;
                addFilterTag('Cari: ' + searchTerm, () => {
                    searchJudul.value = '';
                    filterCards();
                });
            }
            
            // Show/hide active filters section
            if (hasActiveFilters) {
                activeFilters.classList.remove('hidden');
            } else {
                activeFilters.classList.add('hidden');
            }
        }
        
        function addFilterTag(text, removeCallback) {
            const tag = document.createElement('span');
            tag.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800';
            tag.innerHTML = `
                ${text}
                <button type="button" class="ml-1.5 inline-flex items-center justify-center h-4 w-4 rounded-full text-blue-400 hover:text-blue-500 focus:outline-none focus:text-blue-500">
                    <span class="sr-only">Remove filter</span>
                    <svg class="h-3 w-3" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                        <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                    </svg>
                </button>
            `;
            
            // Add click event for removal
            tag.querySelector('button').addEventListener('click', removeCallback);
            filterTags.appendChild(tag);
        }
        
        // Reset all filters
        function resetFilters() {
            filterJenisLowongan.value = '';
            if (filterJenisPekerjaan) filterJenisPekerjaan.value = '';
            if (filterStatus) filterStatus.value = '';
            searchJudul.value = '';
            filterCards();
            activeFilters.classList.add('hidden');
            
            // Add subtle animation to the button
            resetFilterBtn.classList.add('animate-pulse');
            setTimeout(() => {
                resetFilterBtn.classList.remove('animate-pulse');
            }, 500);
        }
        
        // Add event listeners
        filterJenisLowongan.addEventListener('change', filterCards);
        if (filterJenisPekerjaan) filterJenisPekerjaan.addEventListener('change', filterCards);
        if (filterStatus) filterStatus.addEventListener('change', filterCards);
        searchJudul.addEventListener('input', filterCards);
        resetFilterBtn.addEventListener('click', resetFilters);
        
        // Initialize
        filterCards();
    });
</script>
<script>
    // Alpine.js - Modal handling
    document.addEventListener('alpine:init', () => {
        // Set up a global lowongan detail modal
        const modal = document.getElementById('lowonganDetailModal');
        if (modal) {
            window.lowonganModal = Alpine.store('lowonganModal', {
                open: false,
                lowonganId: null,
                lowongan: null,
                isLoading: false,
                relatedJobs: [],
            });
        }
    });
    
    // Listen for the show-lowongan-detail event
    document.addEventListener('show-lowongan-detail', (event) => {
        const lowonganId = event.detail.id;
        if (lowonganId && typeof Alpine !== 'undefined') {
            // Get the Alpine.js component instance
            const modalComponent = Alpine.$data(document.getElementById('lowonganDetailModal'));
            if (modalComponent && typeof modalComponent.showLowongan === 'function') {
                modalComponent.showLowongan(lowonganId);
            }
        }
    });
</script>
@endpush
@endsection
