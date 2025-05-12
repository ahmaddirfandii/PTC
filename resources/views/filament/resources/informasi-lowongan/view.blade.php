<div class="space-y-6 py-3">
    <!-- Header dengan judul dan posisi -->
    <div class="space-y-2">
        <h1 class="text-xl font-bold tracking-tight dark:text-white">{{ $record->judul }}</h1>
        <div class="text-base text-primary-600 dark:text-primary-300 font-medium">{{ $record->posisi }}</div>
    </div>
    
    <!-- Badges dan Info Utama -->
    <div class="flex flex-wrap gap-2">
        <!-- Status badge -->
        <span @class([
            'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium',
            'bg-success-100 text-success-800 dark:bg-success-800 dark:text-white' => $record->status === 'aktif',
            'bg-danger-100 text-danger-800 dark:bg-danger-800 dark:text-white' => $record->status === 'ditutup',
        ])>
            {{ ucfirst($record->status) }}
        </span>

        <!-- Jenis Lowongan badge -->
        <span @class([
            'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium',
            'bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-white' => $record->jenis_lowongan === 'dalam_negeri',
            'bg-purple-100 text-purple-800 dark:bg-purple-700 dark:text-white' => $record->jenis_lowongan === 'luar_negeri',
        ])>
            {{ $record->jenis_lowongan === 'dalam_negeri' ? 'Dalam Negeri' : 'Luar Negeri' }}
        </span>

        <!-- Jenis Pekerjaan badge -->
        <span @class([
            'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium',
            'bg-primary-100 text-primary-800 dark:bg-primary-700 dark:text-white' => $record->jenis_pekerjaan === 'penuh_waktu',
            'bg-warning-100 text-warning-800 dark:bg-warning-700 dark:text-white' => $record->jenis_pekerjaan === 'paruh_waktu',
            'bg-success-100 text-success-800 dark:bg-success-700 dark:text-white' => $record->jenis_pekerjaan === 'magang',
            'bg-danger-100 text-danger-800 dark:bg-danger-700 dark:text-white' => $record->jenis_pekerjaan === 'kontrak',
            'bg-info-100 text-info-800 dark:bg-info-700 dark:text-white' => $record->jenis_pekerjaan === 'freelance',
        ])>
            @switch($record->jenis_pekerjaan)
                @case('penuh_waktu') Penuh Waktu @break
                @case('paruh_waktu') Paruh Waktu @break
                @case('magang') Magang @break
                @case('kontrak') Kontrak @break
                @case('freelance') Freelance @break
                @default {{ ucfirst($record->jenis_pekerjaan) }}
            @endswitch
        </span>
    </div>

    <!-- Informasi Perusahaan & Lokasi -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
        <div class="flex items-center">
            <x-heroicon-s-building-office class="w-5 h-5 text-gray-500 dark:text-gray-300 mr-2" />
            <span class="text-gray-700 dark:text-gray-200">{{ $record->perusahaan }}</span>
        </div>
        
        <div class="flex items-center">
            <x-heroicon-s-map-pin class="w-5 h-5 text-gray-500 dark:text-gray-300 mr-2" />
            <span class="text-gray-700 dark:text-gray-200">{{ $record->lokasi }}</span>
        </div>
    </div>

    <!-- Poster jika ada -->
    @if($record->poster)
    <div class="flex justify-center my-4">
        <img src="{{ asset('storage/' . $record->poster) }}" alt="Poster Lowongan" 
             class="rounded-lg object-contain max-h-60 shadow-sm border border-gray-200 dark:border-gray-600" />
    </div>
    @endif

    <!-- Informasi Lowongan Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Gaji -->
        @if($record->gaji)
        <div class="rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 overflow-hidden">
            <div class="px-4 py-3 flex items-center bg-gray-50 dark:bg-gray-700">
                <x-heroicon-s-currency-dollar class="w-5 h-5 text-gray-500 dark:text-gray-200 mr-2" />
                <h3 class="text-sm font-medium text-gray-900 dark:text-white">Gaji</h3>
            </div>
            <div class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ $record->gaji }}</div>
        </div>
        @endif

        <!-- Batas Pendaftaran -->
        <div class="rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 overflow-hidden">
            <div class="px-4 py-3 flex items-center bg-gray-50 dark:bg-gray-700">
                <x-heroicon-s-calendar class="w-5 h-5 text-gray-500 dark:text-gray-200 mr-2" />
                <h3 class="text-sm font-medium text-gray-900 dark:text-white">Batas Pendaftaran</h3>
            </div>
            <div class="px-4 py-3">
                <p @class([
                    'text-red-600 dark:text-red-300 font-medium' => $record->batas_pendaftaran && $record->batas_pendaftaran < now(),
                    'text-gray-700 dark:text-gray-200' => !$record->batas_pendaftaran || $record->batas_pendaftaran >= now(),
                ])>
                    {{ $record->batas_pendaftaran ? $record->batas_pendaftaran->format('d M Y') : 'Tidak ditentukan' }}
                    @if($record->batas_pendaftaran && $record->batas_pendaftaran < now())
                        <span class="text-red-500 dark:text-red-300 ml-1">(Telah berakhir)</span>
                    @endif
                </p>
            </div>
        </div>

        <!-- Link Pendaftaran -->
        <div class="rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 overflow-hidden">
            <div class="px-4 py-3 flex items-center bg-gray-50 dark:bg-gray-700">
                <x-heroicon-s-link class="w-5 h-5 text-gray-500 dark:text-gray-200 mr-2" />
                <h3 class="text-sm font-medium text-gray-900 dark:text-white">Link Pendaftaran</h3>
            </div>
            <div class="px-4 py-3">
                <a href="{{ $record->link_pendaftaran }}" target="_blank" 
                  class="text-primary-600 dark:text-primary-300 hover:underline truncate block">
                    {{ $record->link_pendaftaran }}
                </a>
            </div>
        </div>

        <!-- Kontak -->
        @if($record->kontak)
        <div class="rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 overflow-hidden">
            <div class="px-4 py-3 flex items-center bg-gray-50 dark:bg-gray-700">
                <x-heroicon-s-phone class="w-5 h-5 text-gray-500 dark:text-gray-200 mr-2" />
                <h3 class="text-sm font-medium text-gray-900 dark:text-white">Kontak</h3>
            </div>
            <div class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ $record->kontak }}</div>
        </div>
        @endif
    </div>

    <!-- Deskripsi Lowongan -->
    <div class="rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 overflow-hidden">
        <div class="px-4 py-3 flex items-center bg-gray-50 dark:bg-gray-700">
            <x-heroicon-s-information-circle class="w-5 h-5 text-gray-500 dark:text-gray-200 mr-2" />
            <h3 class="text-sm font-medium text-gray-900 dark:text-white">Deskripsi Lowongan</h3>
        </div>
        <div class="px-4 py-3">
            <div class="prose dark:prose-invert prose-sm max-w-none text-gray-700 dark:text-gray-200">
                {!! $record->deskripsi !!}
            </div>
        </div>
    </div>

    <!-- Kualifikasi -->
    <div class="rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 overflow-hidden">
        <div class="px-4 py-3 flex items-center bg-gray-50 dark:bg-gray-700">
            <x-heroicon-s-user-group class="w-5 h-5 text-gray-500 dark:text-gray-200 mr-2" />
            <h3 class="text-sm font-medium text-gray-900 dark:text-white">Kualifikasi & Persyaratan</h3>
        </div>
        <div class="px-4 py-3">
            <div class="prose dark:prose-invert prose-sm max-w-none text-gray-700 dark:text-gray-200">
                {!! $record->kualifikasi !!}
            </div>
        </div>
    </div>

    <!-- Footer Info -->
    <div class="text-xs text-gray-500 dark:text-gray-300 mt-2 pt-2 border-t border-gray-200 dark:border-gray-600">
        <span class="font-medium dark:text-white">Tanggal Posting:</span> {{ $record->tanggal ? $record->tanggal->format('d M Y') : '-' }}
    </div>
</div>
