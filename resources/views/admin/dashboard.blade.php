<x-app-layout>
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 sm:mb-8">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold mb-2">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                Tata Kelola & Monitoring Sekolah
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Admin Dashboard</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                Ringkasan eksekutif kondisi ekstrakurikuler sekolah secara menyeluruh.
            </p>
        </div>

        <a href="{{ route('admin.export') }}" class="inline-flex items-center px-4 py-2.5 bg-[#111827] hover:bg-[#1F2937] text-white text-xs sm:text-sm font-semibold rounded-xl transition shadow-sm self-start sm:self-auto">
            <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            Ekspor Rekap CSV
        </a>
    </div>

    <!-- KPI Ringkasan Sekolah -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Ekskul</p>
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-2">{{ $totalEkskul }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ $countEkskulUmum }} Ekskul · {{ $countSeniBudaya }} Seni & Budaya</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Partisipasi Siswa</p>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-2">{{ $persenPartisipasi }}%</p>
            <p class="text-xs text-gray-500 mt-1">{{ $siswaBerpartisipasi }} dari {{ $totalSiswa }} siswa diterima</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pembina & Ruang</p>
                <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-2">{{ $totalPembina }}</p>
            <p class="text-xs text-gray-500 mt-1">Pembina aktif · {{ $totalRuangan }} Ruangan</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kehadiran Global</p>
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-extrabold text-blue-600 mt-2">
                {{ $rataRataKehadiran !== null ? $rataRataKehadiran . '%' : '-' }}
            </p>
            <p class="text-xs text-gray-500 mt-1">Dari {{ $totalAbsensiAll }} catatan absensi</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Antrean Pending</p>
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-extrabold text-amber-600 mt-2">{{ $totalMenunggu }}</p>
            <p class="text-xs text-gray-500 mt-1">Pendaftaran menunggu persetujuan</p>
        </div>
    </div>

    <!-- Navigasi Modul Monitoring Admin -->
    @php
        $totalTemuan = $scheduleConflicts->count() + $ekskulTanpaPembina->count() + $ekskulTanpaJadwal->count() + $antreanMenumpuk->count();
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <a href="{{ route('admin.action-center') }}" class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:border-gray-300 transition flex items-start justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-bold text-gray-900 group-hover:text-blue-700 transition">Action Center</h2>
                    @if($totalTemuan > 0)
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">{{ $totalTemuan }} temuan</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">Aman</span>
                    @endif
                </div>
                <p class="text-xs text-gray-500 mt-1">Pantau bentrok jadwal/ruangan, ekskul tanpa pembina atau jadwal, dan antrean pendaftaran.</p>
            </div>
            <span class="text-gray-400 group-hover:text-blue-600 font-bold">→</span>
        </a>

        <a href="{{ route('admin.analitik') }}" class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:border-gray-300 transition flex items-start justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-gray-900 group-hover:text-blue-700 transition">Analitik & Grafik</h2>
                <p class="text-xs text-gray-500 mt-1">Visualisasi distribusi anggota diterima/menunggu dan persentase kehadiran per kegiatan.</p>
            </div>
            <span class="text-gray-400 group-hover:text-blue-600 font-bold">→</span>
        </a>

        <a href="{{ route('admin.kegiatan') }}" class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:border-gray-300 transition flex items-start justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-gray-900 group-hover:text-blue-700 transition">Data Kegiatan</h2>
                <p class="text-xs text-gray-500 mt-1">Tabel monitoring lengkap seluruh ekstrakurikuler, pembina, ruangan, jadwal, dan kehadiran.</p>
            </div>
            <span class="text-gray-400 group-hover:text-blue-600 font-bold">→</span>
        </a>

        <a href="{{ route('admin.pengumuman') }}" class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:border-gray-300 transition flex items-start justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-gray-900 group-hover:text-blue-700 transition">Info Pengumuman</h2>
                <p class="text-xs text-gray-500 mt-1">Pantau seluruh pengumuman sekolah dan informasi kegiatan terkini secara read-only.</p>
            </div>
            <span class="text-gray-400 group-hover:text-blue-600 font-bold">→</span>
        </a>
    </div>
</x-app-layout>
