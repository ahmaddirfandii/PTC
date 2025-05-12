@props(['id' => 'lowonganDetailModal'])

<div id="{{ $id }}" 
    x-data="{
        open: false,
        lowonganId: null,
        lowongan: null,
        isLoading: false,
        relatedJobs: [],
        
        init() {
            document.addEventListener('show-lowongan-detail', event => {
                console.log('Event received:', event.detail);
                if (event.detail && event.detail.id) {
                    this.showLowongan(event.detail.id);
                }
            });
        },
        
        showLowongan(id) {
            this.open = true;
            this.lowonganId = id;
            this.isLoading = true;
            
            fetch(`/api/lowongan/${id}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Lowongan data:', data);
                    this.lowongan = data.lowongan;
                    this.relatedJobs = data.relatedJobs || [];
                    this.isLoading = false;
                })
                .catch(error => {
                    console.error('Error fetching lowongan data:', error);
                    this.isLoading = false;
                    alert('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                });
        },
        
        formatDate(dateString) {
            if (!dateString) return '';
            try {
                const date = new Date(dateString);
                return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            } catch (e) {
                return dateString;
            }
        }
    }"
    x-show="open" 
    x-cloak 
    @keydown.escape.window="open = false" 
    style="display: none;"
    class="fixed inset-0 z-50 overflow-y-auto" 
    aria-modal="true" 
    role="dialog">
    
    <div class="min-h-screen px-4 flex items-center justify-center">
        <!-- Backdrop -->
        <div x-show="open" 
            x-transition:enter="transition ease-out duration-300" 
            x-transition:enter-start="opacity-0" 
            x-transition:enter-end="opacity-100" 
            x-transition:leave="transition ease-in duration-200" 
            x-transition:leave-start="opacity-100" 
            x-transition:leave-end="opacity-0" 
            class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-filter backdrop-blur-sm" 
            @click="open = false">
        </div>
        
        <!-- Modal Content -->
        <div x-show="open" 
            x-transition:enter="transition ease-out duration-300" 
            x-transition:enter-start="opacity-0 transform scale-95" 
            x-transition:enter-end="opacity-100 transform scale-100" 
            x-transition:leave="transition ease-in duration-200" 
            x-transition:leave-start="opacity-100 transform scale-100" 
            x-transition:leave-end="opacity-0 transform scale-95" 
            class="relative bg-white rounded-xl shadow-xl overflow-hidden w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            
            <!-- Loading State -->
            <div x-show="isLoading" class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-75 z-10">
                <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-indigo-500"></div>
            </div>
            
            <!-- Modal Header with Close Button -->
            <div class="px-6 py-6 bg-gradient-to-r from-indigo-600 to-purple-600 relative">
                <button @click="open = false" class="absolute top-4 right-4 text-white hover:text-gray-200 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
                
                <template x-if="lowongan">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" 
                                  :class="lowongan.jenis_lowongan === 'dalam_negeri' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'">
                                <span x-text="lowongan.jenis_lowongan === 'dalam_negeri' ? 'Dalam Negeri' : 'Luar Negeri'"></span>
                            </span>
                            
                            <template x-if="lowongan.jenis_pekerjaan">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" 
                                      :class="{
                                        'bg-indigo-100 text-indigo-800': lowongan.jenis_pekerjaan === 'penuh_waktu',
                                        'bg-orange-100 text-orange-800': lowongan.jenis_pekerjaan === 'paruh_waktu',
                                        'bg-teal-100 text-teal-800': lowongan.jenis_pekerjaan === 'magang',
                                        'bg-pink-100 text-pink-800': lowongan.jenis_pekerjaan === 'kontrak',
                                        'bg-purple-100 text-purple-800': lowongan.jenis_pekerjaan === 'freelance',
                                        'bg-gray-100 text-gray-800': !['penuh_waktu', 'paruh_waktu', 'magang', 'kontrak', 'freelance'].includes(lowongan.jenis_pekerjaan)
                                      }">
                                    <span x-text="{ 
                                        'penuh_waktu': 'Penuh Waktu',
                                        'paruh_waktu': 'Paruh Waktu', 
                                        'magang': 'Magang', 
                                        'kontrak': 'Kontrak', 
                                        'freelance': 'Freelance' 
                                    }[lowongan.jenis_pekerjaan] || lowongan.jenis_pekerjaan.replace('_', ' ')"></span>
                                </span>
                            </template>
                            
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                                  :class="lowongan.status === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800'">
                                <span x-text="lowongan.status === 'aktif' ? 'Aktif' : 'Tidak Aktif'"></span>
                            </span>
                        </div>
                        
                        <h1 class="text-2xl md:text-3xl font-bold text-white mb-2" x-text="lowongan.judul"></h1>
                        <template x-if="lowongan.posisi">
                            <h2 class="text-lg md:text-xl text-white text-opacity-90 mb-3" x-text="lowongan.posisi"></h2>
                        </template>
                        
                        <div class="flex flex-col sm:flex-row sm:flex-wrap gap-3 text-white text-opacity-90 text-sm">
                            <div class="flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-white text-opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Diposting: <span x-text="formatDate(lowongan.tanggal)"></span></span>
                            </div>
                            
                            <template x-if="lowongan.batas_pendaftaran">
                                <div class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-white text-opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Deadline: <span x-text="formatDate(lowongan.batas_pendaftaran)"></span></span>
                                </div>
                            </template>
                            
                            <template x-if="lowongan.perusahaan">
                                <div class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-white text-opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <span x-text="lowongan.perusahaan"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
            
            <!-- Modal Body -->
            <div class="p-6 bg-white overflow-y-auto">
                <template x-if="lowongan">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Left Column: Content -->
                        <div class="md:col-span-2 space-y-6">
                            <!-- Poster Image (if available) -->
                            <template x-if="lowongan.poster">
                                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200 mb-6">
                                    <img :src="'/storage/' + lowongan.poster" class="w-full h-auto object-cover rounded-t-xl" alt="Poster Lowongan">
                                </div>
                            </template>
                            
                            <!-- Description -->
                            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
                                <div class="px-5 py-3 bg-indigo-50 border-b border-indigo-100">
                                    <h2 class="text-lg font-medium text-gray-900">Deskripsi Pekerjaan</h2>
                                </div>
                                <div class="p-5">
                                    <div class="prose prose-indigo max-w-none" x-html="lowongan.deskripsi"></div>
                                </div>
                            </div>
                            
                            <!-- Qualifications -->
                            <template x-if="lowongan.kualifikasi">
                                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
                                    <div class="px-5 py-3 bg-indigo-50 border-b border-indigo-100">
                                        <h2 class="text-lg font-medium text-gray-900">Kualifikasi</h2>
                                    </div>
                                    <div class="p-5">
                                        <div class="prose prose-indigo max-w-none" x-html="lowongan.kualifikasi"></div>
                                    </div>
                                </div>
                            </template>
                        </div>
                        
                        <!-- Right Column: Sidebar -->
                        <div class="md:col-span-1 space-y-6">
                            <!-- Company Info -->
                            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
                                <div class="px-5 py-3 bg-indigo-50 border-b border-indigo-100">
                                    <h2 class="text-lg font-medium text-gray-900">Informasi Perusahaan</h2>
                                </div>
                                <div class="p-5 space-y-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                                            <svg class="h-6 w-6 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <h3 class="text-base font-medium text-gray-800" x-text="lowongan.perusahaan"></h3>
                                        </div>
                                    </div>
                                    
                                    <template x-if="lowongan.lokasi">
                                        <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                                            <svg class="h-5 w-5 text-indigo-600 mr-3 mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                            </svg>
                                            <div>
                                                <h3 class="text-sm font-medium text-gray-800">Lokasi</h3>
                                                <p class="text-sm text-gray-600 mt-1" x-text="lowongan.lokasi"></p>
                                            </div>
                                        </div>
                                    </template>
                                    
                                    <template x-if="lowongan.jenis_pekerjaan">
                                        <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                                            <svg class="h-5 w-5 text-indigo-600 mr-3 mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd" />
                                            </svg>
                                            <div>
                                                <h3 class="text-sm font-medium text-gray-800">Jenis Pekerjaan</h3>
                                                <p class="text-sm text-gray-600 mt-1" x-text="{ 
                                                    'penuh_waktu': 'Penuh Waktu',
                                                    'paruh_waktu': 'Paruh Waktu', 
                                                    'magang': 'Magang', 
                                                    'kontrak': 'Kontrak', 
                                                    'freelance': 'Freelance' 
                                                }[lowongan.jenis_pekerjaan] || lowongan.jenis_pekerjaan.replace('_', ' ')"></p>
                                            </div>
                                        </div>
                                    </template>
                                    
                                    <template x-if="lowongan.gaji">
                                        <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                                            <svg class="h-5 w-5 text-indigo-600 mr-3 mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z" />
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd" />
                                            </svg>
                                            <div>
                                                <h3 class="text-sm font-medium text-gray-800">Gaji</h3>
                                                <p class="text-sm text-gray-600 mt-1" x-text="lowongan.gaji"></p>
                                            </div>
                                        </div>
                                    </template>

                                    <template x-if="lowongan.link_pendaftaran">
                                        <div class="mt-6">
                                            <a :href="lowongan.link_pendaftaran" target="_blank" class="w-full flex justify-center items-center py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors">
                                                <span>Daftar Sekarang</span>
                                                <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            
                            <!-- Related Jobs -->
                            <template x-if="relatedJobs.length > 0">
                                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
                                    <div class="px-5 py-3 bg-indigo-50 border-b border-indigo-100">
                                        <h2 class="text-lg font-medium text-gray-900">Lowongan Terkait</h2>
                                    </div>
                                    <div class="p-4">
                                        <template x-for="(job, index) in relatedJobs" :key="job.id">
                                            <div :class="{'border-t border-gray-100 pt-4 mt-4': index > 0}">
                                                <div class="flex items-start">
                                                    <div class="flex-grow">
                                                        <h3 class="text-base font-medium text-gray-900" x-text="job.judul"></h3>
                                                        <p class="text-sm text-gray-500 mt-1" x-text="job.perusahaan"></p>
                                                        <div class="flex gap-2 mt-2">
                                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-100 text-indigo-800">
                                                                <span x-text="job.jenis_pekerjaan ? 
                                                                { 
                                                                    'penuh_waktu': 'Penuh Waktu',
                                                                    'paruh_waktu': 'Paruh Waktu', 
                                                                    'magang': 'Magang', 
                                                                    'kontrak': 'Kontrak', 
                                                                    'freelance': 'Freelance' 
                                                                }[job.jenis_pekerjaan] : 'Tidak ditentukan'"></span>
                                                            </span>
                                                        </div>
                                                        <button 
                                                            @click="showLowongan(job.id); $event.preventDefault();" 
                                                            class="inline-flex items-center mt-2 text-sm font-medium text-indigo-600 hover:text-indigo-500 transition-colors">
                                                            <span>Lihat Detail</span>
                                                            <svg class="ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                                <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
