@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <a href="{{ route('pengaduan.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-4">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Pengaduan
        </a>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">{{ $pengaduan->judul }}</h2>
                        <div class="mt-1 flex items-center text-sm text-gray-500">
                            <span>Dikirim pada {{ $pengaduan->created_at->format('d M Y H:i') }}</span>
                            <span class="mx-2">•</span>
                            @php
                                $statusClasses = [
                                    'menunggu' => 'text-yellow-800 bg-yellow-100',
                                    'diproses' => 'text-blue-800 bg-blue-100',
                                    'selesai' => 'text-green-800 bg-green-100',
                                ][$pengaduan->status] ?? 'text-gray-800 bg-gray-100';
                            @endphp
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClasses }}">
                                {{ ucfirst($pengaduan->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4">
                <h3 class="text-lg font-medium text-gray-900 mb-2">Detail Pengaduan</h3>
                <div class="bg-gray-50 p-4 rounded-md">
                    <p class="whitespace-pre-line">{{ $pengaduan->deskripsi }}</p>
                </div>

                @if($pengaduan->lampiran_path)
                    <div class="mt-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Lampiran</h4>
                        <a href="{{ route('pengaduan.download', $pengaduan->id) }}" 
                           class="inline-flex items-center text-blue-600 hover:text-blue-800">
                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                            </svg>
                            Unduh Lampiran
                        </a>
                    </div>
                @endif
            </div>

            @if($pengaduan->tanggapan)
                <div class="px-6 py-4 bg-blue-50 border-t border-b border-blue-100">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Tanggapan</h3>
                    <div class="bg-white p-4 rounded-md shadow-sm">
                        <p class="whitespace-pre-line">{{ $pengaduan->tanggapan }}</p>
                        @if($pengaduan->ditutup_pada)
                            <p class="mt-2 text-sm text-gray-500">
                                Ditutup pada {{ $pengaduan->ditutup_pada->format('d M Y H:i') }}
                            </p>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
