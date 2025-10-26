@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white p-6 sm:p-10 rounded-2xl shadow-xl w-full max-w-2xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-blue-200 to-indigo-200 rounded-bl-full opacity-30 -z-10 transform translate-x-8 -translate-y-8"></div>
        <div class="absolute bottom-0 left-0 w-40 h-40 bg-gradient-to-tr from-blue-200 to-indigo-200 rounded-tr-full opacity-30 -z-10 transform -translate-x-8 translate-y-8"></div>
        
        <div class="flex flex-col sm:flex-row items-center mb-8">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4 sm:mb-0 sm:mr-6">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Daftar Akun HRD</h2>
                <p class="text-gray-500 mt-1">Lengkapi data perusahaan untuk membuat akun HRD</p>
            </div>
        </div>
        
        <div class="bg-blue-50 p-4 rounded-xl mb-8 border-l-4 border-blue-500">
            <p class="text-sm text-blue-700 font-medium">Pastikan semua data perusahaan yang Anda masukkan sesuai dengan dokumen resmi.</p>
        </div>
        <form action="{{ route('hrd.register.store') }}" method="POST" class="space-y-6 divide-y divide-gray-100">
            @csrf
            <div class="space-y-6 pb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="relative group">
                        <label for="nib" class="block text-sm font-medium text-gray-700 mb-1">Nomor Induk Berusaha (NIB)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 2a1 1 0 00-1 1v1a1 1 0 002 0V3a1 1 0 00-1-1zM4 4h3a3 3 0 006 0h3a2 2 0 012 2v9a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2zm2.5 7a1.5 1.5 0 100-3 1.5 1.5 0 000 3zm2.45 4a2.5 2.5 0 10-4.9 0h4.9zM12 9a1 1 0 100 2h3a1 1 0 100-2h-3zm-1 4a1 1 0 011-1h2a1 1 0 110 2h-2a1 1 0 01-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="text" name="nib" id="nib" class="pl-10 mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 sm:text-sm transition-colors duration-200" value="{{ old('nib') }}" placeholder="Masukkan NIB (13 digit)">
                        </div>
                        @error('nib')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="relative group">
                        <label for="nama_perusahaan" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap Perusahaan</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="text" name="nama_perusahaan" id="nama_perusahaan" class="pl-10 mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 sm:text-sm transition-colors duration-200" value="{{ old('nama_perusahaan') }}" placeholder="Masukkan nama perusahaan">
                        </div>
                        @error('nama_perusahaan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="relative group">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Perusahaan</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                </svg>
                            </div>
                            <input type="email" name="email" id="email" class="pl-10 mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 sm:text-sm transition-colors duration-200" value="{{ old('email') }}" placeholder="contoh@perusahaan.com">
                        </div>
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="relative group">
                        <label for="no_kontak_hrd" class="block text-sm font-medium text-gray-700 mb-1">Nomor Kontak HRD</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                                </svg>
                            </div>
                            <input type="text" name="no_kontak_hrd" id="no_kontak_hrd" class="pl-10 mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 sm:text-sm transition-colors duration-200" value="{{ old('no_kontak_hrd') }}" placeholder="Contoh: 081234567890">
                        </div>
                        @error('no_kontak_hrd')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="relative group">
                        <label for="bentuk_badan_usaha" class="block text-sm font-medium text-gray-700 mb-1">Bentuk Badan Usaha</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd" />
                                    <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z" />
                                </svg>
                            </div>
                            <select name="bentuk_badan_usaha" id="bentuk_badan_usaha" class="appearance-none pl-10 pr-10 mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 sm:text-sm transition-colors duration-200 bg-white">
                                <option value="">Pilih Bentuk Badan Usaha</option>
                                <option value="PT" {{ old('bentuk_badan_usaha') === 'PT' ? 'selected' : '' }}>PT (Perseroan Terbatas)</option>
                                <option value="CV" {{ old('bentuk_badan_usaha') === 'CV' ? 'selected' : '' }}>CV (Commanditaire Vennootschap)</option>
                                <option value="Koperasi" {{ old('bentuk_badan_usaha') === 'Koperasi' ? 'selected' : '' }}>Koperasi</option>
                                <option value="UMKM" {{ old('bentuk_badan_usaha') === 'UMKM' ? 'selected' : '' }}>UMKM</option>
                                <option value="Yayasan" {{ old('bentuk_badan_usaha') === 'Yayasan' ? 'selected' : '' }}>Yayasan</option>
                                <option value="BUMN" {{ old('bentuk_badan_usaha') === 'BUMN' ? 'selected' : '' }}>BUMN</option>
                                <option value="Usaha Dagang" {{ old('bentuk_badan_usaha') === 'Usaha Dagang' ? 'selected' : '' }}>Usaha Dagang</option>
                                <option value="Firma" {{ old('bentuk_badan_usaha') === 'Firma' ? 'selected' : '' }}>Firma</option>
                                <option value="Lainnya" {{ old('bentuk_badan_usaha') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                        @error('bentuk_badan_usaha')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <label for="bidang_usaha" class="block text-sm font-medium text-gray-700 mb-1">Bidang Usaha</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2 6a2 2 0 012-2h12a2 2 0 012 2v2a2 2 0 100 4v2a2 2 0 01-2 2H4a2 2 0 01-2-2v-2a2 2 0 100-4V6z" />
                            </svg>
                        </div>
                        <select name="bidang_usaha" id="bidang_usaha" class="appearance-none pl-10 pr-10 mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 sm:text-sm transition-colors duration-200 bg-white">
                            <option value="">Pilih Bidang Usaha</option>
                            <option value="Pertanian, Kehutanan dan Perikanan" {{ old('bidang_usaha') === 'Pertanian, Kehutanan dan Perikanan' ? 'selected' : '' }}>Pertanian, Kehutanan dan Perikanan</option>
                            <option value="Pertambangan dan Penggalian" {{ old('bidang_usaha') === 'Pertambangan dan Penggalian' ? 'selected' : '' }}>Pertambangan dan Penggalian</option>
                            <option value="Industri Pengolahan" {{ old('bidang_usaha') === 'Industri Pengolahan' ? 'selected' : '' }}>Industri Pengolahan</option>
                            <option value="Pengadaan Listrik, Gas, Uap/Air Panas dan Udara Dingin" {{ old('bidang_usaha') === 'Pengadaan Listrik, Gas, Uap/Air Panas dan Udara Dingin' ? 'selected' : '' }}>Pengadaan Listrik, Gas, Uap/Air Panas dan Udara Dingin</option>
                            <option value="Treatment Air, Treatment Air Limbah, Treatment dan Pemulihan Material Sampah, dan Aktivitas Remediasi" {{ old('bidang_usaha') === 'Treatment Air, Treatment Air Limbah, Treatment dan Pemulihan Material Sampah, dan Aktivitas Remediasi' ? 'selected' : '' }}>Treatment Air, Treatment Air Limbah, Treatment dan Pemulihan Material Sampah, dan Aktivitas Remediasi</option>
                            <option value="Konstruksi" {{ old('bidang_usaha') === 'Konstruksi' ? 'selected' : '' }}>Konstruksi</option>
                            <option value="Perdagangan Besar dan Eceran; Reparasi dan Perawatan Mobil dan Sepeda Motor" {{ old('bidang_usaha') === 'Perdagangan Besar dan Eceran; Reparasi dan Perawatan Mobil dan Sepeda Motor' ? 'selected' : '' }}>Perdagangan Besar dan Eceran; Reparasi dan Perawatan Mobil dan Sepeda Motor</option>
                            <option value="Transportasi dan Pergudangan" {{ old('bidang_usaha') === 'Transportasi dan Pergudangan' ? 'selected' : '' }}>Transportasi dan Pergudangan</option>
                            <option value="Penyediaan Akomodasi dan Penyediaan Makan Minum" {{ old('bidang_usaha') === 'Penyediaan Akomodasi dan Penyediaan Makan Minum' ? 'selected' : '' }}>Penyediaan Akomodasi dan Penyediaan Makan Minum</option>
                            <option value="Informasi dan Komunikasi" {{ old('bidang_usaha') === 'Informasi dan Komunikasi' ? 'selected' : '' }}>Informasi dan Komunikasi</option>
                            <option value="Aktivitas Keuangan dan Asuransi" {{ old('bidang_usaha') === 'Aktivitas Keuangan dan Asuransi' ? 'selected' : '' }}>Aktivitas Keuangan dan Asuransi</option>
                            <option value="Real Estat" {{ old('bidang_usaha') === 'Real Estat' ? 'selected' : '' }}>Real Estat</option>
                            <option value="Aktivitas Profesional, Ilmiah dan Teknis" {{ old('bidang_usaha') === 'Aktivitas Profesional, Ilmiah dan Teknis' ? 'selected' : '' }}>Aktivitas Profesional, Ilmiah dan Teknis</option>
                            <option value="Aktivitas Penyewaan dan Sewa Guna Usaha tanpa Hak Opsi, Ketenagakerjaan, Agen Perjalanan dan Penunjang Usaha Lainnya" {{ old('bidang_usaha') === 'Aktivitas Penyewaan dan Sewa Guna Usaha tanpa Hak Opsi, Ketenagakerjaan, Agen Perjalanan dan Penunjang Usaha Lainnya' ? 'selected' : '' }}>Aktivitas Penyewaan dan Sewa Guna Usaha tanpa Hak Opsi, Ketenagakerjaan, Agen Perjalanan dan Penunjang Usaha Lainnya</option>
                            <option value="Administrasi Pemerintahan, Pertahanan dan Jaminan Sosial Wajib" {{ old('bidang_usaha') === 'Administrasi Pemerintahan, Pertahanan dan Jaminan Sosial Wajib' ? 'selected' : '' }}>Administrasi Pemerintahan, Pertahanan dan Jaminan Sosial Wajib</option>
                            <option value="Pendidikan" {{ old('bidang_usaha') === 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                            <option value="Aktivitas Kesehatan Manusia dan Aktivitas Sosial" {{ old('bidang_usaha') === 'Aktivitas Kesehatan Manusia dan Aktivitas Sosial' ? 'selected' : '' }}>Aktivitas Kesehatan Manusia dan Aktivitas Sosial</option>
                            <option value="Kesenian, Hiburan dan Rekreasi" {{ old('bidang_usaha') === 'Kesenian, Hiburan dan Rekreasi' ? 'selected' : '' }}>Kesenian, Hiburan dan Rekreasi</option>
                            <option value="Aktivitas Jasa Lainnya" {{ old('bidang_usaha') === 'Aktivitas Jasa Lainnya' ? 'selected' : '' }}>Aktivitas Jasa Lainnya</option>
                            <option value="Aktivitas Rumah Tangga sebagai Pemberi Kerja" {{ old('bidang_usaha') === 'Aktivitas Rumah Tangga sebagai Pemberi Kerja' ? 'selected' : '' }}>Aktivitas Rumah Tangga sebagai Pemberi Kerja</option>
                            <option value="Aktivitas Badan Internasional dan Badan Ekstra Internasional Lainnya" {{ old('bidang_usaha') === 'Aktivitas Badan Internasional dan Badan Ekstra Internasional Lainnya' ? 'selected' : '' }}>Aktivitas Badan Internasional dan Badan Ekstra Internasional Lainnya</option>
                            <option value="Lainnya" {{ old('bidang_usaha') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    @error('bidang_usaha')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <div class="relative group">
                        <label for="domisili_kecamatan" class="block text-sm font-medium text-gray-700 mb-1">Kecamatan Domisili</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <select name="domisili_kecamatan" id="domisili_kecamatan" class="appearance-none pl-10 pr-10 mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 sm:text-sm transition-colors duration-200 bg-white">
                                <option value="">Pilih Kecamatan</option>
                                <option value="Bacukiki" {{ old('domisili_kecamatan') === 'Bacukiki' ? 'selected' : '' }}>Bacukiki</option>
                                <option value="Bacukiki Barat" {{ old('domisili_kecamatan') === 'Bacukiki Barat' ? 'selected' : '' }}>Bacukiki Barat</option>
                                <option value="Soreang" {{ old('domisili_kecamatan') === 'Soreang' ? 'selected' : '' }}>Soreang</option>
                                <option value="Ujung" {{ old('domisili_kecamatan') === 'Ujung' ? 'selected' : '' }}>Ujung</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                        @error('domisili_kecamatan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div id="kelurahan-container" class="hidden">
                        <div class="relative group">
                            <label for="domisili_kelurahan" class="block text-sm font-medium text-gray-700 mb-1">Kelurahan Domisili</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <select name="domisili_kelurahan" id="domisili_kelurahan" class="appearance-none pl-10 pr-10 mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 sm:text-sm transition-colors duration-200 bg-white">
                                    <option value="">Pilih Kelurahan</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                            @error('domisili_kelurahan')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <label for="alamat_domisili" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap Perusahaan</label>
                    <div class="relative">
                        <div class="absolute top-3 left-3 flex items-start pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <textarea name="alamat_domisili" id="alamat_domisili" rows="3" class="pl-10 mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 sm:text-sm transition-colors duration-200" placeholder="Masukkan alamat lengkap perusahaan">{{ old('alamat_domisili') }}</textarea>
                    </div>
                    @error('alamat_domisili')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Password section with divider -->
            <div class="pt-6 space-y-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center">
                        <span class="bg-white px-4 text-sm font-medium text-gray-500">Informasi Akun</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="relative group">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="password" name="password" id="password" class="pl-10 mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 sm:text-sm transition-colors duration-200" placeholder="Minimal 8 karakter">
                        </div>
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Password harus minimal 8 karakter</p>
                    </div>

                    <div class="relative group">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="pl-10 mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 sm:text-sm transition-colors duration-200" placeholder="Ulangi password">
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 text-sm font-medium transition-colors duration-200 flex items-center justify-center">
                        <svg class="mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        Daftar Akun HRD
                    </button>
                </div>

                <div class="text-center mt-6">
                    <p class="text-sm text-gray-600">Sudah punya akun? <a href="{{ route('hrd.login') }}" class="font-medium text-blue-600 hover:text-blue-500">Masuk di sini</a></p>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const kelurahanData = {
        'Bacukiki': [
            'Galung Maloang',
            'Lemoe',
            'Lompoe',
            'Watang Bacukiki'
        ],
        'Bacukiki Barat': [
            'Bumi Harapan',
            'Cappa Galung',
            'Kampung Baru',
            'Lumpue',
            'Sumpang Minangae',
            'Tiro Sompe'
        ],
        'Soreang': [
            'Bukit Harapan',
            'Bukit Indah',
            'Kampung Pisang',
            'Lakessi',
            'Ujung Baru',
            'Ujung Lare',
            'Watang Soreang'
        ],
        'Ujung': [
            'Labukkang',
            'Lapadde',
            'Mallusetasi',
            'Ujung Bulu',
            'Ujung Sabbang'
        ]
    };

    function updateKelurahanDropdown(selectedKecamatan, previousKelurahan = null) {
        const kelurahanSelect = document.getElementById('domisili_kelurahan');
        const kelurahanContainer = document.getElementById('kelurahan-container');

        // Reset kelurahan select
        kelurahanSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';

        if (selectedKecamatan) {
            // Tampilkan container kelurahan
            kelurahanContainer.classList.remove('hidden');

            // Isi dropdown kelurahan
            kelurahanData[selectedKecamatan].forEach(kelurahan => {
                const option = document.createElement('option');
                option.value = kelurahan;
                option.textContent = kelurahan;
                
                // Select the previous kelurahan if it exists and is valid for this kecamatan
                if (previousKelurahan && kelurahan === previousKelurahan) {
                    option.selected = true;
                }
                
                kelurahanSelect.appendChild(option);
            });
        } else {
            // Sembunyikan container kelurahan
            kelurahanContainer.classList.add('hidden');
        }
    }

    document.getElementById('domisili_kecamatan').addEventListener('change', function() {
        const selectedKecamatan = this.value;
        updateKelurahanDropdown(selectedKecamatan);
    });

    // Handle form validation errors
    document.addEventListener('DOMContentLoaded', function() {
        const kecamatanSelect = document.getElementById('domisili_kecamatan');
        const errorElements = document.querySelectorAll('.text-red-500');

        if (errorElements.length > 0 && kecamatanSelect.value) {
            // Get the previously selected kelurahan value from old input or server-side
            const oldKelurahan = '{{ old('domisili_kelurahan') }}';
            
            updateKelurahanDropdown(kecamatanSelect.value, oldKelurahan);
        }
    });
</script>
@endpush
