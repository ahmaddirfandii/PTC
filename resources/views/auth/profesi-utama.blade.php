@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-16 px-6 sm:px-8 lg:px-10">
    <div class="max-w-lg w-full space-y-10">
        <div>
            <h2 class="text-center text-4xl font-extrabold text-gray-900">
                Profesi Utama
            </h2>
            <p class="mt-4 text-center text-lg text-gray-600">
                Pilih profesi utama Anda saat ini.
            </p>
        </div>
        <form method="POST" action="{{ route('update-profesi-utama') }}" class="space-y-8 bg-white p-8 rounded-lg shadow-lg animate-fadeInUp">
            @csrf
            <div>
                <label for="profesi" class="block text-lg font-medium text-gray-700">Profesi Utama</label>
                <select name="profesi" id="profesi" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-lg px-4 py-3">
                    <option value="">Pilih Profesi Utama</option>
                    <option value="Mahasiswa" {{ auth()->user()->profesi == 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                    <option value="Siswa" {{ auth()->user()->profesi == 'Siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="IRT" {{ auth()->user()->profesi == 'IRT' ? 'selected' : '' }}>Ibu Rumah Tangga (IRT)</option>
                    <option value="Lainnya" {{ auth()->user()->profesi == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('profesi')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col space-y-4">
                <button type="submit" class="w-full py-3 px-4 border border-transparent text-lg font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Simpan Perubahan
                </button>
                <a href="{{ route('dashboard') }}" class="w-full py-3 px-4 text-center text-lg font-medium text-blue-600 bg-gray-100 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Kembali ke Dashboard
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
