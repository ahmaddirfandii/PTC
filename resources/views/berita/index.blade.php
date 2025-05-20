@extends('layouts.app')

@php
    use App\Helpers\DateHelper;
@endphp

@section('content')
<div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl sm:tracking-tight lg:text-6xl">
                Berita Terbaru
            </h1>
            <p class="mt-3 max-w-2xl mx-auto text-xl text-gray-500 sm:mt-4">
                Informasi terkini seputar ketenagakerjaan dan pengumuman dari Dinas Ketenagakerjaan Kota Parepare
            </p>
        </div>

        <div class="mt-12 max-w-4xl mx-auto">
            @forelse($berita as $item)
                <div class="mb-12 bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <a href="{{ route('berita.show', $item->id) }}" class="block group">
                        @if($item->gambar)
                            <div class="h-64 overflow-hidden">
                                <img src="{{ asset('storage/' . $item->gambar) }}" 
                                     alt="{{ $item->judul }}" 
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </div>
                        @endif
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span>{{ DateHelper::indonesianDate($item->tanggal, false) }}</span>
                                <span class="mx-2">•</span>
                                <span>{{ $item->penulis ?? 'Admin' }}</span>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                                {{ $item->judul }}
                            </h2>
                            <p class="mt-3 text-gray-600 line-clamp-3">
                                {{ strip_tags($item->deskripsi) }}
                            </p>
                            <div class="mt-4">
                                <span class="inline-flex items-center text-blue-600 group-hover:text-blue-800 transition-colors font-medium">
                                    Baca selengkapnya
                                    <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    <h3 class="mt-2 text-lg font-medium text-gray-900">Belum ada berita</h3>
                    <p class="mt-1 text-gray-500">Tidak ada berita yang tersedia saat ini.</p>
                </div>
            @endforelse

            @if($berita->hasPages())
                <div class="mt-8">
                    {{ $berita->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
