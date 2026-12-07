<x-app-layout>
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 sm:mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Pengajuan Anggota ({{ Auth::user()->role }})</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Terima atau tolak pengajuan pendaftaran siswa pada kegiatan ekstrakurikuler dan seni budaya</p>
        </div>

        <a href="{{ route('attendance.index') }}" class="inline-flex items-center px-4 py-2.5 bg-[#111827] hover:bg-[#1F2937] text-white text-sm font-semibold rounded-xl transition shadow-sm self-start sm:self-auto">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Buka Absensi
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Menunggu Persetujuan</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-amber-600 mt-1">{{ $totalMenunggu }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Anggota Diterima</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-green-600 mt-1">{{ $totalDiterima }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kegiatan Dibina</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-[#111827] mt-1">{{ $totalKegiatan }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-sky-50 text-[#0F172A] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Daftar Pengajuan Anggota Card -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Daftar Pengajuan Anggota</h2>
                <p class="text-xs text-gray-500 mt-0.5">Terima atau tolak pengajuan pendaftaran siswa pada kegiatanmu</p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <!-- Status Tabs -->
                <div class="flex space-x-2 overflow-x-auto pb-1 sm:pb-0">
                    @foreach(['Menunggu', 'Diterima', 'Ditolak', 'Semua'] as $tab)
                        <a href="{{ route('pengajuan.index', array_merge(request()->query(), ['status' => $tab])) }}"
                           class="px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition {{ $statusFilter === $tab ? 'bg-[#111827] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            {{ $tab }}
                            @if($tab === 'Menunggu' && $totalMenunggu > 0)
                                <span class="ml-1 px-1.5 py-0.5 text-[10px] rounded-full {{ $statusFilter === 'Menunggu' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">{{ $totalMenunggu }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>

                <!-- Ekskul & Search Filter -->
                <form action="{{ route('pengajuan.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / NIS..." class="w-full sm:w-44 px-3 py-1.5 border border-gray-200 rounded-xl text-xs font-medium text-gray-700 focus:ring-[#3B82F6] focus:border-[#3B82F6]">
                    <select name="ekskul_id" onchange="this.form.submit()" class="w-full sm:w-44 px-3 py-1.5 border border-gray-200 rounded-xl text-xs font-medium text-gray-700 focus:ring-[#3B82F6] focus:border-[#3B82F6]">
                        <option value="">Semua Kegiatan</option>
                        @foreach($ekskuls as $ekskul)
                            <option value="{{ $ekskul->id }}" {{ request('ekskul_id') == $ekskul->id ? 'selected' : '' }}>
                                {{ $ekskul->nama_ekskul }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        @if($pendaftarans->count() > 0)
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Siswa</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">NIS / Rombel</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kegiatan</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal Daftar</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($pendaftarans as $daftar)
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-9 h-9 rounded-full bg-[#111827] text-white flex items-center justify-center font-bold text-xs mr-3 shrink-0">
                                            {{ substr($daftar->siswa->name ?? 'S', 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-900">{{ $daftar->siswa->name ?? '-' }}</p>
                                            <p class="text-xs text-gray-400">{{ $daftar->siswa->email ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <p class="text-sm font-medium text-gray-800">{{ $daftar->siswa->nip_nis ?? '-' }}</p>
                                    <p class="text-xs text-gray-500">{{ $daftar->siswa->rombel ?? 'Rombel belum diatur' }}</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <p class="text-sm font-bold text-gray-900">{{ $daftar->ekstrakurikuler->nama_ekskul ?? '-' }}</p>
                                    <span class="inline-block px-2 py-0.5 text-[10px] font-bold rounded mt-0.5 {{ $daftar->ekstrakurikuler?->kategori === 'Ekstrakurikuler' ? 'bg-sky-50 text-[#0F172A]' : 'bg-purple-50 text-purple-700' }}">
                                        {{ $daftar->ekstrakurikuler->kategori ?? '' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $daftar->tanggal_daftar ? \Carbon\Carbon::parse($daftar->tanggal_daftar)->format('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($daftar->status === 'Menunggu')
                                        <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-amber-50 text-amber-700">Menunggu</span>
                                    @elseif($daftar->status === 'Diterima')
                                        <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-green-50 text-green-700">Diterima</span>
                                    @else
                                        <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-red-50 text-red-700">Ditolak</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    @if($daftar->status === 'Menunggu')
                                        <div class="inline-flex items-center space-x-2">
                                            <form action="{{ route('pengajuan.approve', $daftar->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-bold rounded-lg transition">
                                                    Terima
                                                </button>
                                            </form>
                                            <form action="{{ route('pengajuan.reject', $daftar->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold rounded-lg border border-red-200 transition">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card List -->
            <div class="md:hidden divide-y divide-gray-100">
                @foreach($pendaftarans as $daftar)
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center min-w-0">
                                <div class="w-9 h-9 rounded-full bg-[#111827] text-white flex items-center justify-center font-bold text-xs mr-3 shrink-0">
                                    {{ substr($daftar->siswa->name ?? 'S', 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-gray-900 truncate">{{ $daftar->siswa->name ?? '-' }}</p>
                                    <p class="text-xs text-gray-500">{{ $daftar->siswa->nip_nis ?? '-' }} • {{ $daftar->siswa->rombel ?? '-' }}</p>
                                </div>
                            </div>
                            @if($daftar->status === 'Menunggu')
                                <span class="px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-amber-50 text-amber-700 shrink-0">Menunggu</span>
                            @elseif($daftar->status === 'Diterima')
                                <span class="px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-green-50 text-green-700 shrink-0">Diterima</span>
                            @else
                                <span class="px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-red-50 text-red-700 shrink-0">Ditolak</span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between text-xs bg-gray-50 rounded-xl p-3">
                            <div>
                                <p class="font-bold text-gray-900">{{ $daftar->ekstrakurikuler->nama_ekskul ?? '-' }}</p>
                                <p class="text-gray-500">{{ $daftar->ekstrakurikuler->kategori ?? '' }}</p>
                            </div>
                            <span class="text-gray-400">{{ $daftar->tanggal_daftar ? \Carbon\Carbon::parse($daftar->tanggal_daftar)->format('d M Y') : '-' }}</span>
                        </div>

                        @if($daftar->status === 'Menunggu')
                            <div class="grid grid-cols-2 gap-2">
                                <form action="{{ route('pengajuan.approve', $daftar->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-bold rounded-xl transition">
                                        Terima
                                    </button>
                                </form>
                                <form action="{{ route('pengajuan.reject', $daftar->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full py-2 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold rounded-xl border border-red-200 transition">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-12 text-center">
                <p class="text-sm font-bold text-gray-700">Tidak ada pengajuan pendaftaran ({{ $statusFilter }})</p>
                <p class="text-xs text-gray-400 mt-1">Pengajuan baru dari siswa akan muncul di sini untuk kamu setujui atau tolak.</p>
            </div>
        @endif
    </div>
</x-app-layout>
