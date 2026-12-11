<x-app-layout>
    <!-- Header -->
    <div class="flex justify-between items-start gap-4 mb-6 sm:mb-10">
        <div class="min-w-0">
            <h1 class="text-2xl sm:text-[32px] font-extrabold text-gray-900 flex items-center tracking-tight">
                Halo, {{ explode(' ', $user->name)[0] }}! <span class="ml-2 text-2xl sm:text-3xl">👋</span>
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1.5 sm:mt-2 font-medium">
                {{ $user->rombel ? 'Rombel ' . $user->rombel : 'Rombel belum diatur' }} • NIS {{ $user->nip_nis ?? 'Belum diatur' }}
            </p>
        </div>
        
        <!-- Live Clock & Today's Date -->
        <div
            x-data="{
                timeStr: '',
                dateStr: '',
                updateClock() {
                    const now = new Date();
                    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                    const pad = n => String(n).padStart(2, '0');
                    this.timeStr = pad(now.getHours()) + ':' + pad(now.getMinutes()) + ':' + pad(now.getSeconds()) + ' WIB';
                    this.dateStr = days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();
                }
            }"
            x-init="updateClock(); setInterval(() => updateClock(), 1000)"
            class="bg-white border border-gray-200 rounded-2xl px-3.5 py-2 sm:px-4 sm:py-2.5 flex items-center gap-3 shadow-sm shrink-0"
        >
            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-blue-50 text-[#203a7a] flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="text-left leading-tight">
                <p class="text-xs sm:text-sm font-extrabold text-gray-900 tabular-nums" x-text="timeStr"></p>
                <p class="text-[11px] font-medium text-gray-500 mt-0.5" x-text="dateStr"></p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($pendaftarans->count() > 0)
        <!-- Populated State (Based on Figma) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column (Kegiatan Berikutnya & Diikuti) -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Kegiatan Berikutnya -->
                <div>
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Kegiatan Berikutnya</h2>
                    @if($kegiatanBerikutnya)
                        <div class="bg-gradient-to-br from-[#1E293B] to-[#334155] rounded-2xl p-6 text-white shadow-[0_12px_32px_rgba(15,23,42,0.18)] relative overflow-hidden">
                            <!-- Decorative bg -->
                            <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-20 -mt-20"></div>
                            <div class="absolute bottom-0 right-0 w-40 h-40 bg-white opacity-5 rounded-full -mr-10 -mb-10"></div>
                            
                            <div class="relative z-10 flex justify-between items-start mb-6">
                                <span class="bg-white/20 px-3 py-1 rounded-full text-xs font-semibold backdrop-blur-sm">
                                    {{ $kegiatanBerikutnya->kegiatan_kategori }}
                                </span>
                                <span class="bg-white/10 px-3 py-1 rounded-full text-xs font-medium backdrop-blur-sm">
                                    {{ $kegiatanBerikutnya->hari === $hariIni ? 'Hari Ini' : 'Jadwal Terdekat' }}
                                </span>
                            </div>
                            <div class="relative z-10">
                                <h3 class="text-2xl font-bold mb-3">{{ $kegiatanBerikutnya->kegiatan_nama }}</h3>
                                <div class="flex flex-wrap items-center text-sm text-slate-200 gap-x-6 gap-y-2">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $kegiatanBerikutnya->hari }}, {{ \Carbon\Carbon::parse($kegiatanBerikutnya->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($kegiatanBerikutnya->jam_selesai)->format('H:i') }}
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        {{ $kegiatanBerikutnya->lokasi_display }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-white rounded-2xl border border-gray-100 p-6 text-sm text-gray-500">
                            Belum ada jadwal latihan yang ditetapkan untuk kegiatanmu.
                        </div>
                    @endif
                </div>

                <!-- Kegiatan yang Diikuti -->
                <div>
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Kegiatan yang Diikuti</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($pendaftarans as $pendaftaran)
                        @php
                            $kegiatan = $pendaftaran->kegiatan;
                        @endphp
                        <a href="{{ route('siswa.explore.show', ['id' => $kegiatan->id, 'type' => $pendaftaran->senibudaya_id ? 'senibudaya' : 'ekstrakurikuler']) }}" class="surface-card rounded-2xl overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 cursor-pointer block group">
                            <div class="h-36 bg-gray-200 relative overflow-hidden">
                                <img src="{{ $kegiatan->logo ?: 'https://picsum.photos/seed/' . md5($pendaftaran->kegiatan_nama) . '/600/400' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="{{ $pendaftaran->kegiatan_nama }}">
                            </div>
                            <div class="p-4">
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <span class="inline-block px-2.5 py-0.5 text-[11px] font-bold rounded-md {{ $pendaftaran->kegiatan_kategori === 'Ekstrakurikuler' ? 'bg-sky-50 text-sky-700' : 'bg-purple-50 text-purple-700' }}">
                                        {{ $pendaftaran->kegiatan_kategori }}
                                    </span>
                                    @if($pendaftaran->status === 'Menunggu')
                                        <span class="inline-block px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-amber-50 text-amber-700">Menunggu Persetujuan</span>
                                    @elseif($pendaftaran->status === 'Diterima')
                                        <span class="inline-block px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-emerald-50 text-emerald-700">Diterima</span>
                                    @else
                                        <span class="inline-block px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-rose-50 text-rose-700">Ditolak</span>
                                    @endif
                                </div>
                                <h3 class="font-bold text-gray-900">{{ $pendaftaran->kegiatan_nama }}</h3>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column (Jadwal & Pengumuman) -->
            <div class="space-y-8">
                <!-- Jadwal Hari Ini -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-gray-900">Jadwal Hari Ini</h2>
                        <span class="text-xs font-semibold text-gray-400">{{ $hariIni }}</span>
                    </div>

                    @if($jadwalHariIni->count() > 0)
                        <div class="space-y-3">
                            @foreach($jadwalHariIni as $jadwal)
                                <div class="surface-card rounded-2xl p-4 flex items-center">
                                    <div class="bg-sky-50 text-[#0F172A] font-bold px-3.5 py-2 rounded-xl text-sm mr-4 shrink-0">
                                        {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-gray-900 text-sm truncate">{{ $jadwal->kegiatan_nama }}</h4>
                                        <p class="text-xs text-gray-500 mt-1 truncate">
                                            {{ $jadwal->lokasi_display }} • {{ $jadwal->kegiatan?->pembina?->name ?? 'Pembina EkstraKita' }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="surface-card rounded-2xl p-5 text-center">
                            <p class="text-sm font-medium text-gray-600">Tidak ada jadwal di hari {{ $hariIni }}.</p>
                            <a href="{{ route('schedule.index') }}" class="inline-block mt-2 text-xs font-bold text-[#111827] hover:text-[#3B82F6] hover:underline transition">
                                Lihat jadwal mingguan →
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Pengumuman Penting -->
                <div>
                    <div class="bg-[#f5f3ff] border border-[#ddd6fe] rounded-2xl p-5 relative overflow-hidden">
                        <div class="flex items-center justify-between mb-3.5">
                            <div class="flex items-center">
                                <div class="bg-white p-2 rounded-full shadow-sm text-purple-600 mr-3 shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-purple-900 text-sm">Pengumuman</h4>
                                    <p class="text-[11px] text-purple-600">Info terbaru kegiatanmu</p>
                                </div>
                            </div>
                            @if(isset($pengumumans) && $pengumumans->count() > 0)
                                <span class="px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-white text-purple-700 border border-purple-200">
                                    {{ $pengumumans->count() }}
                                </span>
                            @endif
                        </div>

                        @if(isset($pengumumans) && $pengumumans->count() > 0)
                            <div class="space-y-2.5">
                                @foreach($pengumumans as $item)
                                    @php
                                        $itemStyle = match($item->level) {
                                            'Mendesak' => [
                                                'border' => 'border-l-4 border-l-red-500',
                                                'badge' => 'bg-red-50 text-red-700 border-red-200',
                                                'dot' => 'bg-red-500',
                                            ],
                                            'Penting' => [
                                                'border' => 'border-l-4 border-l-amber-500',
                                                'badge' => 'bg-amber-50 text-amber-800 border-amber-200',
                                                'dot' => 'bg-amber-500',
                                            ],
                                            default => [
                                                'border' => 'border-l-4 border-l-sky-500',
                                                'badge' => 'bg-sky-50 text-sky-700 border-sky-200',
                                                'dot' => 'bg-sky-500',
                                            ],
                                        };
                                    @endphp
                                    <div x-data="{ expanded: false }" class="bg-white/95 border border-purple-100 {{ $itemStyle['border'] }} rounded-xl p-3.5 shadow-sm">
                                        <div class="flex flex-wrap items-center justify-between gap-1.5 mb-1.5">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-bold rounded-full border {{ $itemStyle['badge'] }}">
                                                    <span class="w-1.5 h-1.5 rounded-full {{ $itemStyle['dot'] }}"></span>
                                                    {{ $item->level }}
                                                </span>
                                                <span class="text-[10px] font-semibold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-full">
                                                    {{ $item->kegiatan_nama ?? 'Umum' }}
                                                </span>
                                            </div>
                                            <span class="text-[10px] text-gray-400">
                                                {{ $item->created_at?->timezone('Asia/Jakarta')->format('d M') }}
                                            </span>
                                        </div>

                                        <p class="text-xs font-bold text-gray-900 leading-snug">{{ $item->judul }}</p>
                                        <p :class="expanded ? '' : 'line-clamp-2'" class="text-xs text-gray-600 mt-1 whitespace-pre-line leading-relaxed">{{ $item->isi }}</p>

                                        @if(strlen($item->isi) > 90)
                                            <button
                                                type="button"
                                                @click="expanded = !expanded"
                                                class="mt-1.5 text-[11px] font-semibold text-purple-700 hover:underline"
                                                x-text="expanded ? 'Tutup' : 'Baca selengkapnya'"
                                            ></button>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="bg-white/70 rounded-xl p-4 text-center">
                                <p class="text-xs font-medium text-purple-800">Belum ada pengumuman terbaru.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Empty State (User Request) -->
        <div class="surface-card rounded-3xl p-10 md:p-16 flex flex-col items-center justify-center text-center mt-6">
            <!-- Illustration Placeholder -->
            <div class="w-48 h-48 bg-sky-50 rounded-full flex items-center justify-center mb-8 relative">
                <div class="absolute inset-0 bg-sky-100 rounded-full animate-ping opacity-20"></div>
                <svg class="w-24 h-24 text-[#3B82F6]/60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
            </div>

            <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mb-4">Kamu Belum Mengikuti Kegiatan</h2>
            <p class="text-gray-500 text-base md:text-lg max-w-xl mx-auto mb-10 leading-relaxed">
                Halo! Kamu saat ini belum mendaftar Ekstrakurikuler atau Seni Budaya apapun. Ayo eksplorasi berbagai kegiatan seru dan kembangkan bakatmu di EkstraKita!
            </p>

            <a href="{{ route('siswa.explore') }}" class="inline-flex items-center justify-center px-8 py-3.5 bg-[#111827] hover:bg-[#1F2937] text-white font-semibold rounded-xl transition shadow-lg hover:shadow-xl hover:-translate-y-0.5 focus:ring-2 focus:ring-offset-2 focus:ring-[#3B82F6]">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Jelajahi Kegiatan
            </a>
        </div>
    @endif

</x-app-layout>
