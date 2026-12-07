<x-app-layout>
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Detail Kegiatan</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Informasi lengkap mengenai ekstrakurikuler &amp; seni budaya pilihanmu</p>
        </div>

        <a href="{{ route('siswa.explore') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition self-start sm:self-auto shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Explore
        </a>
    </div>

    <!-- Hero Banner -->
    <div class="relative h-52 sm:h-64 md:h-72 rounded-2xl sm:rounded-3xl overflow-hidden shadow-sm mb-6 sm:mb-8 bg-gray-900">
        <img src="{{ $ekskul->logo ?: 'https://images.unsplash.com/photo-1542382103-60563faedec0?auto=format&fit=crop&q=80&w=1200' }}" alt="{{ $ekskul->nama_ekskul }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/35 to-transparent"></div>

        <div class="absolute bottom-6 left-6 right-6 md:bottom-8 md:left-8 z-10">
            @if($ekskul->kategori === 'Ekstrakurikuler')
                <span class="inline-block px-3.5 py-1 bg-sky-50 text-sky-700 text-xs font-bold rounded-full mb-3">
                    Ekstrakurikuler
                </span>
            @else
                <span class="inline-block px-3.5 py-1 bg-purple-100 text-purple-800 text-xs font-bold rounded-full mb-3">
                    Seni &amp; Budaya
                </span>
            @endif

            <h2 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight">{{ $ekskul->nama_ekskul }}</h2>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <!-- Left Column: Tentang Kegiatan -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-[0_2px_10px_rgb(0,0,0,0.02)] p-6 md:p-8">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Tentang Kegiatan</h3>

            <div class="text-sm md:text-[15px] text-gray-600 leading-relaxed space-y-4">
                <p>
                    {{ $ekskul->nama_ekskul }} EkstraKita adalah wadah kreatif dan pembinaan bagi siswa-siswi yang tertarik mengembangkan bakat di bidang {{ strtolower($ekskul->kategori) }}.
                    {{ $ekskul->deskripsi }}
                </p>
                <p>
                    Kegiatan ini sangat cocok untuk melatih kepercayaan diri, kedisiplinan, kreativitas, kemampuan berkomunikasi, serta kerja sama tim melalui sesi latihan rutin, bimbingan pembina, dan partisipasi dalam berbagai ajang maupun pentas sekolah.
                </p>
            </div>
        </div>

        <!-- Right Column: Detail Pelaksanaan -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-[0_2px_10px_rgb(0,0,0,0.02)] p-6 lg:sticky lg:top-8">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Detail Pelaksanaan</h3>

            <div class="space-y-5 mb-6">
                <!-- Jadwal Rutin -->
                <div class="flex items-start">
                    <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#3B82F6] flex items-center justify-center mr-3.5 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Jadwal Rutin</p>
                        <p class="text-sm font-bold text-gray-900 mt-0.5">{{ $jadwalText }}</p>
                    </div>
                </div>

                <!-- Lokasi Latihan -->
                <div class="flex items-start">
                    <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#3B82F6] flex items-center justify-center mr-3.5 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Lokasi Latihan</p>
                        <p class="text-sm font-bold text-gray-900 mt-0.5">{{ $lokasiText }}</p>
                    </div>
                </div>

                <!-- Pembina / Guru -->
                <div class="flex items-start">
                    <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#3B82F6] flex items-center justify-center mr-3.5 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Pembina / Guru</p>
                        <p class="text-sm font-bold text-gray-900 mt-0.5">{{ $ekskul->pembina->name ?? 'Pembina EkstraKita' }}</p>
                    </div>
                </div>
            </div>

            <!-- Member Avatars & Count -->
            <div class="flex items-center pt-5 border-t border-gray-100 mb-6">
                @php
                    $avatarColors = ['bg-[#111827]', 'bg-[#3B82F6]', 'bg-emerald-500'];
                    $previewMembers = $ekskul->pendaftarans->take(3);
                    $remainingCount = max(0, $ekskul->pendaftarans_count - 3);
                @endphp

                @if($ekskul->pendaftarans_count > 0)
                    <div class="flex -space-x-2 mr-3">
                        @foreach($previewMembers as $idx => $daftar)
                            @php
                                $namaSiswa = $daftar->siswa->name ?? 'S';
                                $parts = preg_split('/\s+/', trim($namaSiswa));
                                $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                            @endphp
                            <div class="w-8 h-8 rounded-full {{ $avatarColors[$idx % count($avatarColors)] }} text-white text-xs font-bold flex items-center justify-center ring-2 ring-white">
                                {{ $initials }}
                            </div>
                        @endforeach
                        @if($remainingCount > 0)
                            <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 text-[11px] font-bold flex items-center justify-center ring-2 ring-white">
                                +{{ $remainingCount }}
                            </div>
                        @endif
                    </div>
                @endif

                <span class="text-xs font-medium text-gray-500">
                    {{ $ekskul->pendaftarans_count }} Siswa Bergabung
                </span>
            </div>

            <!-- Action Button -->
            @if($myRegStatus === 'Diterima')
                <a href="{{ route('siswa.dashboard') }}" class="w-full flex justify-center items-center py-3.5 px-4 rounded-xl text-sm font-bold text-green-700 bg-green-50 border border-green-200 hover:bg-green-100 transition">
                    Sudah Terdaftar • Lihat Beranda
                </a>
            @elseif($myRegStatus === 'Menunggu')
                <div class="w-full p-3.5 rounded-xl text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 text-center leading-relaxed">
                    Menunggu Persetujuan Pembina. Pantau status pendaftaranmu di Beranda.
                </div>
            @elseif($myRegStatus === 'Ditolak')
                <div class="w-full p-3.5 rounded-xl text-xs font-semibold text-red-700 bg-red-50 border border-red-200 text-center leading-relaxed">
                    Pengajuanmu untuk kegiatan ini ditolak oleh Pembina. Silakan pilih kegiatan lain.
                </div>
            @elseif($existingCategoryReg)
                <div class="w-full p-3.5 rounded-xl text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 text-center leading-relaxed">
                    Kamu sudah terdaftar di {{ $ekskul->kategori }} ({{ $existingCategoryReg->ekstrakurikuler->nama_ekskul }}). Maksimal 1 kegiatan per kategori.
                </div>
            @elseif($dayConflictInfo)
                <div class="w-full p-3.5 rounded-xl text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 text-center leading-relaxed">
                    Jadwal bentrok pada hari {{ $dayConflictInfo['hari'] }} dengan kegiatanmu ({{ $dayConflictInfo['ekskul'] }}). Pilih kegiatan di hari yang berbeda.
                </div>
            @else
                <a href="{{ route('siswa.pendaftaran', ['ekskul_id' => $ekskul->id]) }}" class="w-full flex justify-center items-center py-3.5 px-4 rounded-xl shadow-sm text-sm font-bold text-white bg-[#111827] hover:bg-[#1F2937] transition">
                    Daftar Sekarang
                </a>
            @endif
        </div>
    </div>
</x-app-layout>
