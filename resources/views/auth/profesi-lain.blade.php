@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-16 px-6 sm:px-8 lg:px-10">
    <div class="max-w-lg w-full space-y-10">
        <div>
            <h2 class="text-center text-4xl font-extrabold text-gray-900">
                Profesi Lain
            </h2>
            <p class="mt-4 text-center text-lg text-gray-600">
                Masukkan profesi lain Anda jika ada untuk melengkapi data Anda.
            </p>
        </div>
        <form method="POST" action="{{ route('update-profesi-lain') }}" class="space-y-8 bg-white p-8 rounded-lg shadow-lg animate-fadeInUp">
            @csrf
            <div>
                <label for="profesi_lain" class="block text-lg font-medium text-gray-700">Profesi Lain</label>
                <input type="text" name="profesi_lain" id="profesi_lain" placeholder="Contoh: Guru, Dokter, Pengusaha, dll." class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-lg px-4 py-3">
                @error('profesi_lain')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col space-y-4">
                <button type="submit" name="action" value="submit" class="w-full py-3 px-4 border border-transparent text-lg font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Lanjutkan
                </button>
                <button type="submit" name="action" value="no_profession" class="w-full py-3 px-4 text-lg font-medium text-blue-600 bg-gray-100 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Saya tidak memiliki profesi lain
                </button>
            </div>
        </form>
    </div>
</div>
@endsection