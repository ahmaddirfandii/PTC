@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-8">Dashboard Lowongan Pekerjaan</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Rejected Job Listings Alert -->
    @php
        $rejectedLowongans = $lowongans->where('keterangan', 'Ditolak');
    @endphp
    @if($rejectedLowongans->count() > 0)
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg shadow-sm">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="ml-3 w-full">
                    <h3 class="text-sm font-medium text-red-800">Anda memiliki {{ $rejectedLowongans->count() }} lowongan yang ditolak</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($rejectedLowongans as $rejectedLowongan)
                                <li class="mb-2">
                                    <div class="font-medium">{{ $rejectedLowongan->judul }}</div>
                                    <div class="mt-1 text-sm">
                                        <span class="font-semibold">Alasan Penolakan:</span> 
                                        <span>{{ $rejectedLowongan->rejection_reason ?: 'Tidak ada alasan yang diberikan' }}</span>
                                    </div>
                                    <div class="mt-1">
                                        <a href="{{ route('lowongan.edit', $rejectedLowongan->id) }}" class="text-red-800 hover:text-red-900 underline text-sm font-medium">
                                            Edit lowongan ini
                                        </a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Action Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Create New Job Card -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100 hover:shadow-lg transition-shadow duration-300">
            <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                <h2 class="text-white text-lg font-semibold">Buat Lowongan Baru</h2>
            </div>
            <div class="p-6">
                <p class="text-gray-600 mb-4">Buat lowongan pekerjaan baru untuk dipublikasikan. Lowongan akan ditinjau oleh admin sebelum dipublikasikan.</p>
                <a href="{{ route('lowongan.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>Buat Lowongan
                </a>
            </div>
        </div>

        <!-- View All Jobs Card -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100 hover:shadow-lg transition-shadow duration-300">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                <h2 class="text-white text-lg font-semibold">Lihat Semua Lowongan</h2>
            </div>
            <div class="p-6">
                <p class="text-gray-600 mb-4">Lihat semua lowongan pekerjaan yang tersedia saat ini di platform SIMNAKERPARE.</p>
                <a href="{{ route('lowongan.public') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    <i class="fas fa-search mr-2"></i>Lihat Semua Lowongan
                </a>
            </div>
        </div>
    </div>

    <!-- My Job Listings Section -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-100">
        <div class="bg-gradient-to-r from-gray-700 to-gray-800 px-6 py-4 flex justify-between items-center">
            <h2 class="text-white text-lg font-semibold">Lowongan Saya</h2>
            <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-1 rounded-full">{{ $lowongans->count() }} Lowongan</span>
        </div>
        @if($lowongans->count() > 0)
            <div class="p-6">
                <div class="flex flex-col md:flex-row justify-between items-center mb-4">
                    <div class="mb-4 md:mb-0">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="text" id="searchLowongan" placeholder="Cari lowongan..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full">
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <select id="filterStatus" class="bg-white border border-gray-300 text-gray-700 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Status</option>
                            <option value="aktif">Aktif</option>
                            <option value="ditutup">Ditutup</option>
                        </select>
                        <select id="filterPersetujuan" class="bg-white border border-gray-300 text-gray-700 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Persetujuan</option>
                            <option value="Diterima">Diterima</option>
                            <option value="Ditolak">Ditolak</option>
                            <option value="Diproses">Diproses</option>
                        </select>
                    </div>
                </div>
                
                <div class="overflow-x-auto bg-white rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Perusahaan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Persetujuan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Batas Pendaftaran</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="lowonganTableBody">
                            @foreach($lowongans as $lowongan)
                                <tr class="hover:bg-gray-50 transition-colors duration-150 ease-in-out" data-status="{{ $lowongan->status }}" data-persetujuan="{{ $lowongan->keterangan }}">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $lowongan->judul }}</div>
                                        <div class="text-sm text-gray-500">{{ $lowongan->posisi }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">{{ $lowongan->perusahaan }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">{{ $lowongan->lokasi }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($lowongan->status == 'aktif')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                <svg class="h-3.5 w-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                <svg class="h-3.5 w-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                                </svg>
                                                Ditutup
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($lowongan->keterangan == 'Diterima')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                <svg class="h-3.5 w-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                Diterima
                                            </span>
                                        @elseif($lowongan->keterangan == 'Ditolak')
                                            <div>
                                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 cursor-pointer" 
                                                      onclick="document.getElementById('rejection-reason-{{ $lowongan->id }}').classList.toggle('hidden')">
                                                    <svg class="h-3.5 w-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Ditolak <i class="fas fa-info-circle ml-1"></i>
                                                </span>
                                                @if($lowongan->rejection_reason)
                                                    <div id="rejection-reason-{{ $lowongan->id }}" class="hidden mt-2 p-2 bg-red-50 border border-red-200 rounded text-xs text-red-700">
                                                        <p class="font-semibold">Alasan Penolakan:</p>
                                                        <p>{{ $lowongan->rejection_reason }}</p>
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                <svg class="h-3.5 w-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                                </svg>
                                                Diproses
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">{{ $lowongan->batas_pendaftaran->format('d M Y') }}</div>
                                        @php
                                            $daysLeft = now()->diffInDays($lowongan->batas_pendaftaran, false);
                                        @endphp
                                        @if($daysLeft > 0)
                                            <div class="text-xs text-green-600">{{ (int)$daysLeft }} hari lagi</div>
                                        @elseif($daysLeft == 0)
                                            <div class="text-xs text-orange-600">Hari terakhir</div>
                                        @else
                                            <div class="text-xs text-red-600">Sudah berakhir</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('lowongan.edit', $lowongan->id) }}" class="text-indigo-600 hover:text-indigo-900 flex items-center">
                                                <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                                </svg>
                                                Edit
                                            </a>
                                            <form action="{{ route('lowongan.destroy', $lowongan->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 flex items-center">
                                                    <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $lowongans->links() }}
                </div>
            </div>
        @else
            <div class="p-6 py-12 text-center">
                <div class="flex flex-col items-center justify-center py-8">
                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <p class="text-gray-500 mb-4">Anda belum memiliki lowongan pekerjaan.</p>
                    <a href="{{ route('lowongan.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path>
                        </svg>
                        Buat Lowongan Pertama Anda
                    </a>
                </div>
            </div>
        @endif
    </div>
    
    <!-- JavaScript for filtering -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchLowongan');
        const filterStatus = document.getElementById('filterStatus');
        const filterPersetujuan = document.getElementById('filterPersetujuan');
        const rows = document.querySelectorAll('#lowonganTableBody tr');
        
        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusFilter = filterStatus.value.toLowerCase();
            const persetujuanFilter = filterPersetujuan.value;
            
            rows.forEach(row => {
                const textContent = row.textContent.toLowerCase();
                const rowStatus = row.getAttribute('data-status').toLowerCase();
                const rowPersetujuan = row.getAttribute('data-persetujuan');
                
                const matchesSearch = searchTerm === '' || textContent.includes(searchTerm);
                const matchesStatus = statusFilter === '' || rowStatus === statusFilter;
                const matchesPersetujuan = persetujuanFilter === '' || rowPersetujuan === persetujuanFilter;
                
                if (matchesSearch && matchesStatus && matchesPersetujuan) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
        
        searchInput.addEventListener('input', filterTable);
        filterStatus.addEventListener('change', filterTable);
        filterPersetujuan.addEventListener('change', filterTable);
    });
    </script>
</div>
@endsection
