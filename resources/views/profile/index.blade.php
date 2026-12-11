<x-app-layout>
    <div class="mb-6 sm:mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Profil Saya</h1>
        <p class="text-xs sm:text-sm text-gray-500 mt-1.5 sm:mt-2">Kelola data diri, pengaturan akun, dan lihat ikhtisar prestasi ekstrakurikuler milikmu</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Big Card Profile Info -->
    <div class="surface-card rounded-2xl p-5 sm:p-8 mb-6 sm:mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 mb-6 sm:mb-8">
            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-[#111827] text-white flex items-center justify-center font-bold text-xl sm:text-2xl shrink-0 shadow-sm">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div class="min-w-0">
                <h2 class="text-lg sm:text-xl font-bold text-gray-900 truncate">{{ $user->name }}</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1 break-words">
                    {{ $user->role }} 
                    @if($user->role === 'Siswa')
                    • Kelas {{ $user->kelas ?? '-' }} • Rombel {{ $user->rombel ?? '-' }}
                    @endif
                    • {{ $user->role === 'Siswa' ? 'NIS' : 'NIP' }} : {{ $user->nip_nis ?? '-' }}
                </p>
            </div>
        </div>

        @if($user->role === 'Siswa')
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
            <!-- Kegiatan Diikuti -->
            <div class="border border-gray-200 rounded-lg p-4 text-center">
                <p class="text-xl font-bold text-[#111827]">{{ $pendaftarans->count() }} Kegiatan</p>
                <p class="text-xs text-gray-500 mt-1">Diikuti</p>
            </div>
            <!-- Kehadiran -->
            <div class="border border-gray-200 rounded-lg p-4 text-center">
                <p class="text-xl font-bold text-[#111827]">{{ $totalKehadiran }} Sesi</p>
                <p class="text-xs text-gray-500 mt-1">Kehadiran</p>
            </div>
            <!-- Prestasi -->
            <div class="border border-gray-200 rounded-lg p-4 text-center">
                <p class="text-xl font-bold text-[#111827]">{{ $totalPrestasi }} Prestasi</p>
                <p class="text-xs text-gray-500 mt-1">Diraih</p>
            </div>
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @if($user->role === 'Siswa')
        <!-- Kegiatan yang Diikuti (Left Column) -->
        <div>
            <h3 class="text-lg font-bold text-gray-900 mb-4">Kegiatan yang Diikuti</h3>
            
            @if($pendaftarans->count() > 0)
                <div class="space-y-4">
                    @foreach($pendaftarans as $daftar)
                        @php
                            $kegiatan = $daftar->kegiatan;
                            $isEkskul = $daftar->ekskul_id !== null;
                            $namaKegiatan = $daftar->kegiatan_nama;
                        @endphp
                        <a href="{{ route('siswa.explore.show', ['id' => $kegiatan->id, 'type' => $isEkskul ? 'ekstrakurikuler' : 'senibudaya']) }}" class="bg-white rounded-lg border border-gray-200 p-4 flex items-center hover:bg-gray-50 transition">
                            <img src="{{ $kegiatan->logo ?: 'https://images.unsplash.com/photo-1542382103-60563faedec0?auto=format&fit=crop&w=100&q=80' }}" alt="{{ $namaKegiatan }}" class="w-12 h-12 bg-gray-200 rounded-lg mr-4 object-cover shrink-0">
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm">{{ $namaKegiatan }}</h4>
                                @if($isEkskul)
                                    <span class="inline-block px-2 py-1 bg-sky-50 text-sky-700 border border-sky-200/70 text-[10px] font-semibold rounded mt-1">Ekstrakurikuler</span>
                                @else
                                    <span class="inline-block px-2 py-1 bg-purple-50 text-purple-700 border border-purple-200/70 text-[10px] font-semibold rounded mt-1">Seni &amp; Budaya</span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="surface-card rounded-xl p-6 text-center">
                    <p class="text-sm font-semibold text-gray-700 mb-1">Belum ada kegiatan yang diikuti</p>
                    <p class="text-xs text-gray-500 mb-4">Yuk daftar 1 Ekstrakurikuler dan 1 Seni &amp; Budaya pilihanmu!</p>
                    <a href="{{ route('siswa.explore') }}" class="inline-flex items-center px-4 py-2 bg-[#111827] hover:bg-[#1F2937] text-white text-xs font-semibold rounded-xl transition">
                        Jelajahi Kegiatan
                    </a>
                </div>
            @endif
        </div>
        @endif

        <!-- Pengaturan Akun (Right Column or Full Width if not Siswa) -->
        <div class="{{ $user->role === 'Siswa' ? '' : 'col-span-1 md:col-span-2 max-w-2xl' }}">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Pengaturan Akun</h3>
            
            <div class="space-y-3">
                <a href="{{ route('profile.edit') }}" class="flex items-center justify-between bg-white rounded-lg border border-gray-200 p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center text-sm font-medium text-gray-700">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Edit Profil
                    </div>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>

                @php
                    $isVerified = filled($user->name) && filled($user->nip_nis) && filled($user->rombel) && filled($user->kelas);
                @endphp
                <a href="{{ route('profile.verify') }}" class="flex items-center justify-between bg-white rounded-lg border border-gray-200 p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center text-sm font-medium text-gray-700">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        Verifikasi Ulang Akun
                    </div>
                    <div class="flex items-center space-x-2">
                        @if($isVerified)
                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-green-50 text-green-700">Terverifikasi</span>
                        @else
                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-amber-50 text-amber-700">Belum Lengkap</span>
                        @endif
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 focus:outline-none transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
