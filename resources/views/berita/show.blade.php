@extends('layouts.app')

@php
    use App\Helpers\DateHelper;
@endphp

@section('content')
<div class="container mx-auto px-4 py-8">
    <article class="bg-white rounded-lg shadow-md overflow-hidden">
        @if($berita->gambar)
            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-96 object-cover">
        @endif
        
        <div class="p-6">
            <h1 class="text-3xl font-bold mb-2">{{ $berita->judul }}</h1>
            <div class="flex items-center text-gray-600 text-sm mb-4">
                <span>{{ DateHelper::indonesianDate($berita->tanggal, false) }}</span>
                <span class="mx-2">•</span>
                <span>Oleh: {{ $berita->penulis ?? 'Admin' }}</span>
            </div>
            
            <div class="prose max-w-none">
                {!! $berita->deskripsi !!}
            </div>
        </div>
    </article>
    
    <div class="mt-8">
        <a href="{{ route('home') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Beranda
        </a>
    </div>
</div>
@endsection