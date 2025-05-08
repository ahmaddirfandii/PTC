@extends('layouts.app')

@section('styles')
<style>
    /* Styling untuk spacing dan layout */
    html { scroll-padding-top: 5rem; }
    
    /* Breadcrumb fixed */
    .breadcrumb-container {
        background-color: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        position: fixed;
        top: 4rem;
        left: 0;
        right: 0;
        z-index: 20;
    }
    
    .breadcrumb-item {
        position: relative;
        display: flex;
        align-items: center;
    }
    
    .breadcrumb-separator {
        color: #9ca3af;
        margin: 0 0.5rem;
        font-size: 0.875rem;
    }
    
    /* Header style dengan gradien */
    .job-header {
        background: linear-gradient(135deg, #1e40af, #3b82f6);
        position: relative;
        overflow: hidden;
    }
    
    /* Badges styling */
    .status-badge {
        display: inline-flex;
        align-items: center;
        border-radius: 9999px;
        padding: 0.375rem 0.875rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    /* Animasi subtle untuk badge */
    .badge-dalam-negeri {
        background-color: #dcfce7;
        color: #166534;
    }
    
    .badge-luar-negeri {
        background-color: #dbeafe;
        color: #1e40af;
    }
</style>
@endsection

@section('content')
<!-- Fixed Breadcrumb Navigation -->
<div class="breadcrumb-container py-2 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb">
            <ol class="flex items-center text-sm">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 transition duration-150 ease-in-out flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="breadcrumb-separator">/</li>
                <li class="breadcrumb-item">
                    <a href="{{ route('lowongan.index') }}" class="text-blue-600 hover:text-blue-800 transition duration-150 ease-in-out">Lowongan</a>
                </li>
                <li class="breadcrumb-separator">/</li>
                <li class="breadcrumb-item truncate max-w-[12rem] text-gray-500" aria-current="page">
                    Detail
                </li>
            </ol>
        </nav>
    </div>
</div>

<!-- Main content with proper spacing -->
<div class="pt-28 pb-12 bg-gray-50 min-h-screen"> <!-- pt-28 memberikan ruang untuk navbar + breadcrumb -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Job Header Card -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 mb-6">
            <div class="job-header px-6 py-6 md:py-8 relative z-10">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-white leading-tight">{{ $lowongan->judul }}</h1>
                        <div class="mt-2 flex items-center text-blue-100 text-sm">
                            <svg class="w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                            Diposting pada {{ $lowongan->tanggal->format('d M Y') }}
                        </div>
                    </div>
                    <div class="status-badge {{ $lowongan->jenis_lowongan === 'dalam_negeri' ? 'badge-dalam-negeri' : 'badge-luar-negeri' }}">
                        {{ $lowongan->jenis_lowongan === 'dalam_negeri' ? 'Dalam Negeri' : 'Luar Negeri' }}
                    </div>
                </div>
                
                <!-- Info Lowongan -->
                <div class="mt-5 flex flex-wrap gap-x-6 gap-y-2 text-blue-100">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                        </svg>
                        <span>ID: LWG-{{ str_pad($lowongan->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </div>
            </div>
        </div>


        <!-- Job Description Card -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 mb-6">
            <!-- Job Info Header -->
            <div class="px-6 py-4 flex justify-between items-center border-b border-gray-100 bg-gray-50">
                <div>
                    <span class="inline-flex rounded-md px-2.5 py-0.5 text-xs font-medium bg-blue-50 text-blue-800">
                        ID: LWG-{{ str_pad($lowongan->id, 4, '0', STR_PAD_LEFT) }}
                    </span>
                </div>
                <div class="text-sm text-gray-500">
                    <time datetime="{{ $lowongan->tanggal->format('Y-m-d') }}">
                        Diposting: {{ $lowongan->tanggal->format('d M Y') }}
                    </time>
                </div>
            </div>
            
            <!-- Description Content -->
            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi Lowongan</h2>
                <div class="prose prose-blue max-w-none">
                    {!! $lowongan->deskripsi !!}
                </div>
            </div>
        </div>
        
        <!-- Action Button -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
            <div class="px-6 py-4">
                <a href="{{ route('lowongan.index') }}" class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="mr-2 -ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    Kembali ke Daftar Lowongan
                </a>
            </div>
        </div>
        </div>
        
        <!-- Contact Info Modal - Optional -->
        <div id="contactInfoModal" class="fixed inset-0 z-10 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 8V5z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    Informasi Kontak
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Untuk informasi lebih lanjut mengenai lowongan ini, silahkan hubungi:
                                    </p>
                                    <div class="mt-4 space-y-3">
                                        <p class="text-sm flex items-center">
                                            <svg class="mr-3 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                                            </svg>
                                            <span>(0541) 743283</span>
                                        </p>
                                        <p class="text-sm flex items-center">
                                            <svg class="mr-3 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                            </svg>
                                            <span>disnakerpare@kaltim.go.id</span>
                                        </p>
                                        <p class="text-sm flex items-center">
                                            <svg class="mr-3 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                            </svg>
                                            <span>Jl. Basuki Rahmat No. 54, Samarinda, Kalimantan Timur</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button" id="closeModalBtn" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Tab navigation functionality
        const tabLinks = document.querySelectorAll('nav[aria-label="Tabs"] a');
        const tabPanels = {
            'deskripsi': document.getElementById('deskripsi'),
            'kualifikasi': document.getElementById('kualifikasi'),
            'info': document.getElementById('info')
        };
        
        // Add click listeners to all tab links
        tabLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Get the tab id from the href attribute
                const tabId = this.getAttribute('href').substring(1);
                
                // Reset all tabs
                tabLinks.forEach(l => {
                    l.classList.remove('border-blue-500', 'text-blue-600');
                    l.classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
                    l.removeAttribute('aria-current');
                });
                
                // Hide all tab panels
                Object.values(tabPanels).forEach(panel => {
                    if (panel) panel.classList.add('hidden');
                });
                
                // Activate current tab
                this.classList.remove('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
                this.classList.add('border-blue-500', 'text-blue-600');
                this.setAttribute('aria-current', 'page');
                
                // Show current tab panel
                if (tabPanels[tabId]) {
                    tabPanels[tabId].classList.remove('hidden');
                }
            });
        });
        
        // Contact modal functionality
        const contactInfoBtn = document.getElementById('contactInfoBtn');
        const contactInfoModal = document.getElementById('contactInfoModal');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const shareButton = document.querySelector('button:has(svg path[d="M15 8a3 3 0 10-2.977-2.63l-4.94 2.47a3 3 0 100 4.319l4.94 2.47a3 3 0 10.895-1.789l-4.94-2.47a3.027 3.027 0 000-.74l4.94-2.47C13.456 7.68 14.19 8 15 8z"])');
        
        // Open contact modal
        if (contactInfoBtn && contactInfoModal) {
            contactInfoBtn.addEventListener('click', function() {
                contactInfoModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden'; // Prevent scrolling
            });
        }
        
        // Close contact modal
        if (closeModalBtn && contactInfoModal) {
            closeModalBtn.addEventListener('click', function() {
                contactInfoModal.classList.add('hidden');
                document.body.style.overflow = '';
            });
        }
        
        // Share button functionality
        if (shareButton) {
            shareButton.addEventListener('click', function() {
                // Check if Web Share API is supported
                if (navigator.share) {
                    navigator.share({
                        title: '{{ $lowongan->judul }}',
                        text: 'Lowongan pekerjaan {{ $lowongan->jenis_lowongan === "dalam_negeri" ? "Dalam Negeri" : "Luar Negeri" }}: {{ $lowongan->judul }}',
                        url: window.location.href
                    })
                    .then(() => console.log('Successful share'))
                    .catch((error) => console.log('Error sharing:', error));
                } else {
                    // Copy to clipboard fallback
                    const tempInput = document.createElement('input');
                    tempInput.value = window.location.href;
                    document.body.appendChild(tempInput);
                    tempInput.select();
                    document.execCommand('copy');
                    document.body.removeChild(tempInput);
                    
                    // Show notification
                    const notification = document.createElement('div');
                    notification.className = 'fixed bottom-4 right-4 bg-blue-600 text-white px-6 py-3 rounded-lg shadow-lg transition-opacity duration-300';
                    notification.textContent = 'Link telah disalin ke clipboard!';
                    document.body.appendChild(notification);
                    
                    setTimeout(() => {
                        notification.style.opacity = '0';
                        setTimeout(() => {
                            document.body.removeChild(notification);
                        }, 300);
                    }, 3000);
                }
            });
        }
        
        // Close modals when clicking outside
        if (contactInfoModal) {
            window.addEventListener('click', function(event) {
                if (event.target === contactInfoModal) {
                    contactInfoModal.classList.add('hidden');
                    document.body.style.overflow = '';
                }
            });
        }
        
        // Add escape key listener to close modals
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && contactInfoModal) {
                contactInfoModal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        });
    });
</script>
@endpush
@endsection
