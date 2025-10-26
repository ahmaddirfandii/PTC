@props([
    'lowongan' => null,
    'title' => null,
    'company' => null,
    'position' => null,
    'tags' => [],
    'tagColors' => [],
    'isPremium' => false,
    'salary' => null,
    'experience' => null,
    'location' => null,
    'date' => null,
    'deadline' => null,
    'jobType' => null
])

<div class="bg-white rounded-xl overflow-hidden hover:shadow-lg transition-all duration-300 hover:-translate-y-1 border border-gray-100 flex flex-col h-full">
    <!-- Job Header -->
    <div class="p-5 border-b border-gray-100">
        <div class="flex justify-between items-start">
            <div>
                <h3 class="text-lg font-bold text-gray-800 hover:text-blue-600 transition-colors">
                    @if($lowongan)
                        {{ $lowongan->judul }}
                    @else
                        {{ $title }}
                    @endif
                </h3>
                
                <div class="mt-1 text-sm text-gray-600">
                    @if($lowongan && isset($lowongan->posisi))
                        {{ $lowongan->posisi }}
                    @elseif($position)
                        {{ $position }}
                    @endif
                </div>
            </div>
            
            <div class="flex flex-wrap gap-1 justify-end">
                @if($lowongan)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $lowongan->jenis_lowongan === 'dalam_negeri' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                        {{ $lowongan->jenis_lowongan === 'dalam_negeri' ? 'Dalam Negeri' : 'Luar Negeri' }}
                    </span>
                    
                    @if(isset($lowongan->status))
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $lowongan->status === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                        {{ ucfirst($lowongan->status) }}
                    </span>
                    @endif
                    
                    @if(isset($lowongan->jenis_pekerjaan))
                        @php
                            $colors = [
                                'penuh_waktu' => ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-800', 'label' => 'Penuh Waktu'],
                                'paruh_waktu' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-800', 'label' => 'Paruh Waktu'],
                                'magang' => ['bg' => 'bg-teal-100', 'text' => 'text-teal-800', 'label' => 'Magang'],
                                'kontrak' => ['bg' => 'bg-pink-100', 'text' => 'text-pink-800', 'label' => 'Kontrak'],
                                'freelance' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-800', 'label' => 'Freelance']
                            ];
                            $jobType = $lowongan->jenis_pekerjaan;
                            $colorConfig = isset($colors[$jobType]) ? $colors[$jobType] : ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'label' => 'Lainnya'];
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colorConfig['bg'] }} {{ $colorConfig['text'] }}">
                            {{ $colorConfig['label'] }}
                        </span>
                    @endif
                @elseif(count($tags) > 0)
                    <div class="flex flex-col items-end space-y-1">
                        @foreach($tags as $index => $tag)
                            @php
                                $color = isset($tagColors[$index]) ? $tagColors[$index] : 'gray';
                                $bgClass = "bg-{$color}-100";
                                $textClass = "text-{$color}-800";
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $bgClass }} {{ $textClass }}">
                                {{ $tag }}
                            </span>
                        @endforeach
                    </div>
                @endif
                
                @if($jobType && !$lowongan)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-1 bg-indigo-100 text-indigo-800">
                        {{ $jobType }}
                    </span>
                @endif
            </div>
        </div>
        <div class="mt-3 flex flex-col space-y-2">
            @if($lowongan && isset($lowongan->perusahaan) || $company)
            <div class="flex items-center text-sm text-gray-500">
                <svg class="h-4 w-4 mr-1 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <span class="truncate">
                    @if($lowongan && isset($lowongan->perusahaan))
                        {{ $lowongan->perusahaan }}
                    @elseif($company)
                        {{ $company }}
                    @endif
                </span>
            </div>
            @endif
            
            @if($lowongan && isset($lowongan->lokasi) || $location)
            <div class="flex items-center text-sm text-gray-500">
                <svg class="h-4 w-4 mr-1 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="truncate">
                    @if($lowongan && isset($lowongan->lokasi))
                        {{ $lowongan->lokasi }}
                    @elseif($location)
                        {{ $location }}
                    @endif
                </span>
            </div>
            @endif
            
            <div class="flex items-start">
                <svg class="h-4 w-4 mr-1 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <div class="flex flex-col">
                    <span class="text-sm text-gray-500">
                        Diposting: 
                        @if($lowongan)
                            {{ $lowongan->tanggal->format('d M Y') }}
                        @elseif($date)
                            {{ $date }}
                        @else
                            {{ now()->format('d M Y') }}
                        @endif
                    </span>
                    
                    @if($lowongan && isset($lowongan->batas_pendaftaran) || $deadline)
                        <span class="text-sm {{ $lowongan && $lowongan->batas_pendaftaran < now() ? 'text-red-500 font-medium' : 'text-gray-500' }}">
                            Deadline: 
                            @if($lowongan && isset($lowongan->batas_pendaftaran))
                                {{ $lowongan->batas_pendaftaran->format('d M Y') }}
                                @if($lowongan->batas_pendaftaran < now())
                                    (Berakhir)
                                @endif
                            @elseif($deadline)
                                {{ $deadline }}
                            @endif
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Job Description -->
    <div class="p-5 flex-grow">
        <div class="text-gray-700 text-sm mb-4 line-clamp-3">
            @if($lowongan && isset($lowongan->deskripsi))
                {!! \Illuminate\Support\Str::limit(strip_tags($lowongan->deskripsi), 120) !!}
            @elseif(isset($description))
                {!! $description !!}
            @else
                <p>Perusahaan ini sedang mencari kandidat berkualitas untuk bergabung dengan tim mereka.</p>
            @endif
        </div>

        <div class="flex flex-wrap gap-2">
            @if($lowongan && isset($lowongan->gaji))
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-blue-50 text-blue-700">
                    {{ $lowongan->gaji }}
                </span>
            @elseif($salary)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-blue-50 text-blue-700">
                    {{ $salary }}
                </span>
            @endif

            @if($lowongan && isset($lowongan->lokasi) && !$location) {{-- Mencegah duplikasi dengan property location --}}
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-indigo-50 text-indigo-700">
                    <svg class="h-3 w-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ $lowongan->lokasi }}
                </span>
            @elseif($location)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-indigo-50 text-indigo-700">
                    <svg class="h-3 w-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ $location }}
                </span>
            @endif

            @if($experience)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-blue-50 text-blue-700">
                    <svg class="h-3 w-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ $experience }}
                </span>
            @endif

            @if($isPremium)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-yellow-50 text-yellow-700">
                    <svg class="h-3 w-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                    </svg>
                    Premium
                </span>
            @endif
        </div>
    </div>
    
    <!-- Job Footer -->
    <div class="border-t border-gray-100 p-4 bg-gray-50">
        @if($lowongan)
            <div class="space-y-2">
                <button 
                    type="button"
                    onclick="showLowonganDetail({{ $lowongan->id }})" 
                    class="w-full flex justify-center items-center py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium rounded-lg transition-colors">
                    <span>Lihat Detail</span>
                    <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
                
                @if($lowongan->link_pendaftaran && (!auth()->check() || auth()->user()->role !== 'hrd'))
                    <button 
                        type="button"
                        onclick="event.preventDefault(); window.applyForJob({{ $lowongan->id }}, this);" 
                        class="w-full flex justify-center items-center py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors"
                        data-apply-url="{{ route('job.apply', $lowongan->id) }}"
                        data-status-url="{{ route('job.status', $lowongan->id) }}">
                        <span id="apply-text-{{ $lowongan->id }}">Lamar Sekarang</span>
                        <svg id="apply-spinner-{{ $lowongan->id }}" class="hidden ml-2 h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                @endif
            </div>
        @else
            <a href="{{ route('lowongan.index') }}" class="w-full flex justify-center items-center py-2.5 bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium rounded-lg transition-colors">
                <span>Lihat Detail</span>
                <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </a>
        @endif
    </div>
</div>
