@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-blue-600 text-white shadow-lg">
            <div class="p-6 text-center font-bold text-xl">Dashboard Angkatan Kerja Tidak Bekerja</div>
            <nav class="space-y-4">
                <a href="#informasi-pribadi" class="block px-4 py-2 hover:bg-blue-700">Informasi Pribadi</a>
                <a href="#status-pekerjaan" class="block px-4 py-2 hover:bg-blue-700">Status Pekerjaan</a>
                <a href="#kuesioner" class="block px-4 py-2 hover:bg-blue-700">Kuesioner</a>
                <a href="#informasi-lowongan" class="block px-4 py-2 hover:bg-blue-700">Informasi Lowongan</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <!-- Informasi Pribadi dan Status Pekerjaan -->
            <section class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div id="informasi-pribadi" class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-2xl font-bold mb-4">Informasi Pribadi</h2>
                    <p><strong>NIK:</strong> {{ auth()->user()->nik }}</p>
                    <p><strong>Nama:</strong> {{ auth()->user()->name }}</p>
                    <p><strong>Nomor Telepon:</strong> {{ auth()->user()->no_telepon }}</p>
                    <p><strong>Tempat Lahir:</strong> {{ auth()->user()->tempat_lahir }}</p>
                    <p><strong>Tanggal Lahir:</strong> {{ auth()->user()->tanggal_lahir }}</p>
                    <p><strong>Kecamatan Domisili:</strong> {{ auth()->user()->domisili_kecamatan }}</p>
                    <p><strong>Kelurahan Domisili:</strong> {{ auth()->user()->domisili_kelurahan }}</p>
                    <p><strong>Alamat:</strong> {{ auth()->user()->alamat }}</p>
                    @if(auth()->user()->kuesioner)
                        <p><strong>Minat Bekerja di Luar Negeri:</strong> {{ auth()->user()->kuesioner->minat_luar_negeri ? 'Ya' : 'Tidak' }}</p>
                    @endif
                    @if(session('kuesioner_data'))
                        <p><strong>KK:</strong> {{ session('kuesioner_data')['kk'] }}</p>
                        <p><strong>Latar Belakang Pendidikan:</strong> {{ session('kuesioner_data')['latar_belakang_pendidikan'] }}</p>
                        <p><strong>Pengalaman Kerja:</strong> {{ session('kuesioner_data')['pengalaman_kerja'] ?? 'Tidak Ada' }}</p>
                        <p><strong>Keterampilan Saat Ini:</strong> {{ session('kuesioner_data')['keterampilan_saat_ini'] ?? 'Tidak Ada' }}</p>
                        <p><strong>Keterampilan Diharapkan:</strong> {{ session('kuesioner_data')['keterampilan_diharapkan'] ?? 'Tidak Ada' }}</p>
                        <p><strong>Minat Bekerja di Luar Negeri:</strong> {{ session('kuesioner_data')['minat_luar_negeri'] ? 'Ya' : 'Tidak' }}</p>
                    @endif
                </div>

                <div id="status-pekerjaan" class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-2xl font-bold mb-4">Status Pekerjaan</h2>
                    <p><strong>Profesi:</strong> {{ auth()->user()->profesi }}</p>
                    <p><strong>Status Profesi Lain:</strong> {{ auth()->user()->status_profesi_lain ? 'Ya' : 'Tidak' }}</p>
                    <p><strong>Profesi Lain:</strong> {{ auth()->user()->profesi_lain ?? 'Tidak Ada' }}</p>
                </div>
            </section>

            <!-- Kuesioner -->
            @if(!$kuesioner)
            <section id="kuesioner" class="mb-8">
                <h2 class="text-2xl font-bold mb-4">Kuesioner</h2>
                <form action="{{ route('kuesioner.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="kk" class="block text-lg font-medium text-gray-700">Nomor Kartu Keluarga (KK)</label>
                            <input type="text" name="kk" id="kk" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2" value="{{ old('kk') }}" placeholder="Masukkan nomor KK (16 digit)">
                            @error('kk')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="latar_belakang_pendidikan" class="block text-lg font-medium text-gray-700">Latar Belakang Pendidikan</label>
                            <select name="latar_belakang_pendidikan" id="latar_belakang_pendidikan" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2">
                                <option value="">Pilih Latar Belakang Pendidikan</option>
                                <option value="Tidak Tamat SD/Sederajat">Tidak Tamat SD/Sederajat</option>
                                <option value="Tamat SD/Sederajat">Tamat SD/Sederajat</option>
                                <option value="Tamat SMP/Sederajat">Tamat SMP/Sederajat</option>
                                <option value="Tamat SMA/Sederajat">Tamat SMA/Sederajat</option>
                                <option value="Sarjana/Diploma (S1/D4)">Sarjana/Diploma (S1/D4)</option>
                                <option value="Magister (S2)">Magister (S2)</option>
                                <option value="Doktor (S3)">Doktor (S3)</option>
                            </select>
                            @error('latar_belakang_pendidikan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="pengalaman_kerja" class="block text-lg font-medium text-gray-700">Pengalaman Kerja</label>
                        <textarea name="pengalaman_kerja" id="pengalaman_kerja" rows="3" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2" placeholder="Contoh: 2 tahun sebagai kasir di minimarket, 1 tahun sebagai asisten rumah tangga">{{ old('pengalaman_kerja') }}</textarea>
                        @error('pengalaman_kerja')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="keterampilan_saat_ini" class="block text-lg font-medium text-gray-700">Keterampilan Saat Ini</label>
                            <input type="text" name="keterampilan_saat_ini" id="keterampilan_saat_ini" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2" value="{{ old('keterampilan_saat_ini') }}" placeholder="Contoh: Memasak, menjahit, mengoperasikan komputer">
                            @error('keterampilan_saat_ini')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="keterampilan_diharapkan" class="block text-lg font-medium text-gray-700">Keterampilan yang Diharapkan</label>
                            <input type="text" name="keterampilan_diharapkan" id="keterampilan_diharapkan" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2" value="{{ old('keterampilan_diharapkan') }}" placeholder="Contoh: Bahasa Inggris, mengemudi, komputer">
                            @error('keterampilan_diharapkan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="hidden" name="minat_luar_negeri" value="0">
<input type="checkbox" name="minat_luar_negeri" id="minat_luar_negeri" class="form-checkbox h-5 w-5 text-blue-600" value="1" {{ old('minat_luar_negeri', 0) ? 'checked' : '' }}>
                        <label for="minat_luar_negeri" class="ml-2 text-lg">Apakah Anda tertarik bekerja di luar negeri?</label>
                    </div>

                    <div>
                        <button type="submit" class="w-full bg-blue-500 text-white py-3 px-4 rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 text-lg">Simpan Kuesioner</button>
                    </div>
                </form>
            </section>
            @endif

            <!-- Informasi Lowongan -->
            <section id="informasi-lowongan">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Informasi Lowongan Terbaru</h2>
                    <a href="{{ route('lowongan.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        Lihat Semua Lowongan
                        <svg class="ml-2 -mr-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($lowongans->take(3) as $lowongan)
                        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                            <div class="flex justify-between items-start">
                                <h3 class="text-lg font-bold">{{ $lowongan->judul }}</h3>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $lowongan->jenis_lowongan === 'dalam_negeri' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $lowongan->jenis_lowongan === 'dalam_negeri' ? 'Dalam Negeri' : 'Luar Negeri' }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mt-2">{{ $lowongan->tanggal->format('d M Y') }}</p>
                            <div class="mt-2 h-24 overflow-hidden text-gray-700">
                                {!! \Illuminate\Support\Str::limit(strip_tags($lowongan->deskripsi), 120) !!}
                            </div>
                            <a href="{{ route('lowongan.show', $lowongan->id) }}" class="mt-4 inline-block text-sm font-medium text-blue-600 hover:text-blue-800">
                                Selengkapnya →
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        </main>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('kuesioner_terisi'))
            // Show success pop-up
            const popup = document.createElement('div');
            popup.className = 'fixed inset-0 flex items-center justify-center bg-black bg-opacity-50';
            popup.innerHTML = `
                <div class="bg-white p-6 rounded-lg shadow-lg text-center animate-fadeInUp">
                    <div class="text-green-500 text-4xl mb-4">✔</div>
                    <h2 class="text-xl font-bold mb-2">Terima kasih karena telah mengisi kuesioner</h2>
                    <button id="close-popup" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Tutup</button>
                </div>
            `;
            document.body.appendChild(popup);

            // Close pop-up on button click
            document.getElementById('close-popup').addEventListener('click', function () {
                popup.remove();
            });
        @endif
    });
</script>
@endsection