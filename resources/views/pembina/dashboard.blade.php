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
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
        <div class="relative z-20 p-5 sm:p-6 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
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

                @php
                    $filterEkskuls = $ekskuls->map(fn ($e) => [
                        'id' => (string) $e->id,
                        'nama' => $e->nama_ekskul,
                        'kategori' => $e->kategori,
                    ])->values();
                @endphp

                <!-- Ekskul & Search Filter -->
                <form action="{{ route('pengajuan.index') }}" method="GET" id="pengajuan-filter-form" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                    <div class="relative">
                        <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / NIS..." class="w-full sm:w-44 pl-8 pr-3 py-2 border border-gray-200 rounded-xl text-xs font-medium text-gray-700 focus:ring-2 focus:ring-[#3B82F6]/20 focus:border-[#3B82F6] transition">
                    </div>

                    <!-- Custom Searchable Dropdown for Ekskul -->
                    <div
                        class="relative w-full sm:w-52"
                        x-data="{
                            open: false,
                            search: '',
                            selectedId: @js((string) request('ekskul_id', '')),
                            items: @js($filterEkskuls),
                            get selectedItem() {
                                return this.items.find(i => i.id === this.selectedId) || null;
                            },
                            get filteredItems() {
                                const q = this.search.toLowerCase().trim();
                                if (!q) return this.items;
                                return this.items.filter(i =>
                                    i.nama.toLowerCase().includes(q) ||
                                    i.kategori.toLowerCase().includes(q)
                                );
                            },
                            selectItem(id) {
                                this.selectedId = id;
                                this.open = false;
                                this.$nextTick(() => document.getElementById('pengajuan-filter-form').submit());
                            }
                        }"
                        @click.outside="open = false"
                        @keydown.escape.window="open = false"
                    >
                        <input type="hidden" name="ekskul_id" :value="selectedId">

                        <button
                            type="button"
                            @click="open = !open"
                            :class="open ? 'border-[#3B82F6] ring-2 ring-[#3B82F6]/15' : 'border-gray-200 hover:border-gray-300'"
                            class="w-full px-3 py-2 bg-white border rounded-xl text-left flex items-center justify-between transition shadow-sm"
                        >
                            <div class="flex items-center space-x-2 min-w-0">
                                <span class="w-5 h-5 rounded-md bg-sky-50 text-[#0F172A] flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                    </svg>
                                </span>
                                <span class="text-xs font-semibold text-gray-800 truncate" x-text="selectedItem ? selectedItem.nama : 'Semua Kegiatan'"></span>
                            </div>
                            <svg class="w-3.5 h-3.5 text-gray-400 shrink-0 ml-1.5 transition-transform duration-200" :class="open ? 'rotate-180 text-[#111827]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Panel -->
                        <div
                            x-show="open"
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
                            class="absolute right-0 z-30 mt-2 w-full sm:w-64 bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden"
                        >
                            @if($ekskuls->count() > 4)
                                <div class="p-2 border-b border-gray-100 bg-gray-50/70">
                                    <div class="relative">
                                        <svg class="w-3.5 h-3.5 text-gray-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                        <input
                                            type="text"
                                            x-model="search"
                                            placeholder="Cari kegiatan..."
                                            class="w-full pl-8 pr-2.5 py-1.5 bg-white border border-gray-200 rounded-lg text-xs text-gray-900 focus:ring-[#3B82F6] focus:border-[#3B82F6]"
                                        >
                                    </div>
                                </div>
                            @endif

                            <div class="p-1.5 max-h-64 overflow-y-auto space-y-0.5">
                                <button
                                    type="button"
                                    @click="selectItem('')"
                                    :class="selectedId === '' ? 'bg-sky-50/90 ring-1 ring-[#3B82F6]/25' : 'hover:bg-gray-50'"
                                    class="w-full px-2.5 py-2 rounded-xl flex items-center justify-between text-left transition gap-2"
                                >
                                    <div class="flex items-center space-x-2 min-w-0">
                                        <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-gray-100 text-gray-600 shrink-0">Semua</span>
                                        <span class="text-xs font-semibold text-gray-900 truncate">Semua Kegiatan</span>
                                    </div>
                                    <svg x-show="selectedId === ''" class="w-3.5 h-3.5 text-[#111827] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>

                                <template x-for="item in filteredItems" :key="item.id">
                                    <button
                                        type="button"
                                        @click="selectItem(item.id)"
                                        :class="selectedId === item.id ? 'bg-sky-50/90 ring-1 ring-[#3B82F6]/25' : 'hover:bg-gray-50'"
                                        class="w-full px-2.5 py-2 rounded-xl flex items-center justify-between text-left transition gap-2"
                                    >
                                        <div class="flex items-center space-x-2 min-w-0">
                                            <span
                                                :class="item.kategori === 'Ekstrakurikuler' ? 'bg-sky-50 text-sky-700' : 'bg-purple-100 text-purple-700'"
                                                class="px-1.5 py-0.5 rounded-md text-[10px] font-bold shrink-0"
                                                x-text="item.kategori === 'Ekstrakurikuler' ? 'Ekskul' : 'Senbud'"
                                            ></span>
                                            <span class="text-xs font-semibold text-gray-900 truncate" x-text="item.nama"></span>
                                        </div>
                                        <svg x-show="selectedId === item.id" class="w-3.5 h-3.5 text-[#111827] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                </template>

                                <div x-show="filteredItems.length === 0" class="py-4 text-center text-xs text-gray-400">
                                    Kegiatan tidak ditemukan.
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($pendaftarans->count() > 0)
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto rounded-b-2xl">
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
