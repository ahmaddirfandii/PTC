@extends('layouts.app')

@php
    use App\Helpers\DateHelper;
@endphp

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Selamat Datang di SIMNAKERPARE
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Sistem Informasi Manajemen Angkatan Kerja Pare
            </p>
        </div>
        <div class="mt-8 space-y-6">
            <div>
                <a href="{{ route('login') }}" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Masuk
                </a>
            </div>
            <div>
                <a href="{{ route('register') }}" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Daftar
                </a>
            </div>
        </div>
    </div>
</div>

<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Berita Utama -->
        <div class="col-span-1 lg:col-span-2">
            <h2 class="text-2xl font-bold mb-4">Berita Utama</h2>
            <div class="overflow-x-auto whitespace-nowrap space-x-4">
                @foreach($beritaUtama as $berita)
                    <div class="inline-block w-80 bg-white shadow-md rounded-md p-4">
                        <img src="{{ $berita->gambar }}" alt="{{ $berita->judul }}" class="w-full h-40 object-cover rounded-md mb-4">
                        <h3 class="text-lg font-bold">{{ $berita->judul }}</h3>
                        <p class="text-sm text-gray-600">{{ DateHelper::indonesianDate($berita->tanggal, false) }}</p>
                        <p class="text-sm mt-2">{{ Str::limit($berita->deskripsi, 100) }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Berita Populer -->
        <div class="col-span-1">
            <h2 class="text-2xl font-bold mb-4">Berita Populer</h2>
            <div class="overflow-y-auto max-h-96 space-y-4">
                @foreach($beritaPopuler as $berita)
                    <div class="bg-white shadow-md rounded-md p-4">
                        <h3 class="text-lg font-bold">{{ $berita->judul }}</h3>
                        <p class="text-sm text-gray-600">{{ DateHelper::indonesianDate($berita->tanggal, false) }}</p>
                        <p class="text-sm mt-2">{{ Str::limit($berita->deskripsi, 100) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="mt-12 flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-extrabold text-gray-900">Sistem Informasi Ketenagakerjaan Kota Parepare</h1>
            <p class="mt-4 text-lg text-gray-600">Selamat datang di portal informasi ketenagakerjaan.</p>
        </div>
        <div class="bg-white shadow-md rounded-md p-6 w-80">
            <img src="/images/walikota.jpg" alt="Walikota" class="w-full h-40 object-cover rounded-md mb-4">
            <h3 class="text-lg font-bold">Walikota Parepare</h3>
            <p class="text-sm text-gray-600">Biografi singkat Walikota Parepare.</p>
            <img src="/images/wakil-walikota.jpg" alt="Wakil Walikota" class="w-full h-40 object-cover rounded-md mt-6 mb-4">
            <h3 class="text-lg font-bold">Wakil Walikota Parepare</h3>
            <p class="text-sm text-gray-600">Biografi singkat Wakil Walikota Parepare.</p>
        </div>
    </div>
</div>
@endsection