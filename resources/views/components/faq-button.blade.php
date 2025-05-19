<div class="fixed bottom-6 right-6 z-50">
    <div x-data="{ open: false }" class="relative">
        <!-- FAQ Button -->
        <button 
            @click="open = !open"
            class="bg-blue-600 hover:bg-blue-700 text-white rounded-full w-14 h-14 flex items-center justify-center shadow-lg transition-all duration-300 transform hover:scale-110 focus:outline-none"
            :aria-expanded="open"
            aria-label="Buka FAQ"
            title="Bantuan & FAQ"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM8.94 6.94a.75.75 0 11-1.061-1.061 3 3 0 112.871 5.026v.345a.75.75 0 01-1.5 0v-.5c0-.72.57-1.172 1.043-1.287a1.5 1.5 0 10-1.353-2.513zM10 15a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
            </svg>
        </button>

        <!-- FAQ Panel -->
        <div 
            x-show="open" 
            @click.away="open = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="absolute bottom-full right-0 mb-4 w-80 bg-white rounded-lg shadow-xl overflow-hidden transform transition-all duration-300"
            style="display: none;"
        >
            <!-- Header -->
            <div class="bg-blue-600 text-white px-4 py-3 flex justify-between items-center">
                <h3 class="font-bold text-lg">Pertanyaan Sering Diajukan</h3>
                <button @click="open = false" class="text-white hover:text-blue-200 focus:outline-none">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <!-- Content -->
            <div class="max-h-96 overflow-y-auto p-4">
                <!-- FAQ Item 1 -->
                <div x-data="{ open: true }" class="mb-4 border-b border-gray-200 pb-3">
                    <button 
                        @click="open = !open"
                        class="w-full flex justify-between items-center text-left font-medium text-gray-800 hover:text-blue-600 focus:outline-none"
                    >
                        <span>Apa itu SIMNAKERPARE?</span>
                        <svg :class="{'transform rotate-180': open}" class="h-5 w-5 text-gray-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="mt-2 text-gray-600 text-sm">
                        SIMNAKERPARE adalah Sistem Informasi Ketenagakerjaan Kota Parepare yang menyediakan berbagai layanan terkait ketenagakerjaan, informasi lowongan kerja, dan pelatihan kerja.
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div x-data="{ open: false }" class="mb-4 border-b border-gray-200 pb-3">
                    <button 
                        @click="open = !open"
                        class="w-full flex justify-between items-center text-left font-medium text-gray-800 hover:text-blue-600 focus:outline-none"
                    >
                        <span>Bagaimana cara mendaftar lowongan kerja?</span>
                        <svg :class="{'transform rotate-180': open}" class="h-5 w-5 text-gray-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="mt-2 text-gray-600 text-sm">
                        Untuk mendaftar lowongan kerja, Anda perlu membuat akun terlebih dahulu, lalu login ke sistem. Setelah itu, pilih lowongan yang tersedia dan klik tombol "Lamar".
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div x-data="{ open: false }" class="mb-4 border-b border-gray-200 pb-3">
                    <button 
                        @click="open = !open"
                        class="w-full flex justify-between items-center text-left font-medium text-gray-800 hover:text-blue-600 focus:outline-none"
                    >
                        <span>Apa saja persyaratan mengikuti pelatihan kerja?</span>
                        <svg :class="{'transform rotate-180': open}" class="h-5 w-5 text-gray-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="mt-2 text-gray-600 text-sm">
                        Persyaratan umum mengikuti pelatihan kerja meliputi: fotokopi KTP, pas foto 3x4, fotokopi ijazah terakhir, dan mengisi formulir pendaftaran. Persyaratan tambahan dapat berbeda untuk setiap jenis pelatihan.
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div x-data="{ open: false }" class="mb-4 border-b border-gray-200 pb-3">
                    <button 
                        @click="open = !open"
                        class="w-full flex justify-between items-center text-left font-medium text-gray-800 hover:text-blue-600 focus:outline-none"
                    >
                        <span>Bagaimana cara melaporkan permasalahan ketenagakerjaan?</span>
                        <svg :class="{'transform rotate-180': open}" class="h-5 w-5 text-gray-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="mt-2 text-gray-600 text-sm">
                        Anda dapat melaporkan permasalahan ketenagakerjaan dengan mengunjungi kantor Dinas Tenaga Kerja Kota Parepare atau melalui layanan pengaduan online yang tersedia di website ini.
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div x-data="{ open: false }" class="mb-4 border-b border-gray-200 pb-3">
                    <button 
                        @click="open = !open"
                        class="w-full flex justify-between items-center text-left font-medium text-gray-800 hover:text-blue-600 focus:outline-none"
                    >
                        <span>Kapan User dikategorikan sebagai AKB, AKTB, dan BKA?</span>
                        <svg :class="{'transform rotate-180': open}" class="h-5 w-5 text-gray-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="mt-2 text-gray-600 text-sm space-y-3">
                        <p>Kategori pengguna ditentukan berdasarkan pilihan profesi saat registrasi:</p>
                        <ul class="list-disc pl-5 space-y-1">
                            <li><span class="font-medium">AKB (Angkatan Kerja Baru)</span>:<br> 
                                - Memilih profesi "Lainnya" dan mengisi nama profesi
                            </li>
                            <li><span class="font-medium">AKTB (Angkatan Kerja Tidak Bekerja)</span>:<br>
                                - Memilih profesi "Lainnya" tapi tidak mengisi profesi (pengangguran)
                            </li>
                            <li><span class="font-medium">BKA (Bukan Angkatan Kerja)</span>:<br>
                                - Memilih IRT, Mahasiswa, atau Siswa TANPA memiliki profesi lain
                            </li>
                            <li><span class="font-medium">AKB (khusus IRT/Mahasiswa/Siswa)</span>:<br>
                                - Memiliki profesi lain selain status sebagai IRT/Mahasiswa/Siswa
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- FAQ Item 6 -->
                <div x-data="{ open: false }" class="mb-4">
                    <button 
                        @click="open = !open"
                        class="w-full flex justify-between items-center text-left font-medium text-gray-800 hover:text-blue-600 focus:outline-none"
                    >
                        <span>Apakah ada biaya untuk menggunakan layanan ini?</span>
                        <svg :class="{'transform rotate-180': open}" class="h-5 w-5 text-gray-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="mt-2 text-gray-600 text-sm">
                        Semua layanan yang disediakan oleh Dinas Tenaga Kerja Kota Parepare melalui SIMNAKERPARE ini tidak dipungut biaya (gratis). Waspada terhadap pihak-pihak yang meminta biaya dalam proses pelayanan.
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-4 py-3 text-center text-sm text-gray-600 border-t border-gray-200">
                Butuh bantuan lebih lanjut? <a href="#hubungi" class="text-blue-600 hover:underline">Hubungi Kami</a>
            </div>
        </div>
    </div>
</div>
