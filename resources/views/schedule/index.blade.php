<x-app-layout>
    <div x-data="{ activeDay: '{{ $activeDay }}' }">
        <!-- Header & Legend -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 sm:mb-8 gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Jadwal Saya</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Kelola agenda latihan, pameran seni, dan ekstrakurikuler mingguan</p>
            </div>

            <div class="flex items-center space-x-5 text-xs font-semibold text-gray-600">
                <div class="flex items-center">
                    <span class="w-2.5 h-2.5 rounded-sm bg-[#3B82F6] mr-2"></span>
                    Ekstrakurikuler
                </div>
                <div class="flex items-center">
                    <span class="w-2.5 h-2.5 rounded-sm bg-purple-600 mr-2"></span>
                    Seni &amp; Budaya
                </div>
            </div>
        </div>

        <!-- Conflict Warning Banner (only shown if conflicts exist) -->
        @if(count($conflicts) > 0)
            <div class="bg-amber-50 border border-amber-300 rounded-2xl p-4 mb-8 flex items-start">
                <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center mr-3.5 shrink-0 mt-0.5">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-amber-800">Potensi Bentrok Jadwal Terdeteksi!</h3>
                    <div class="text-xs text-amber-700 mt-1 space-y-0.5">
                        @foreach(array_slice($conflicts, 0, 3) as $conflict)
                            <p>{{ $conflict }}</p>
                        @endforeach
                        @if(count($conflicts) > 3)
                            <p class="font-semibold">+ {{ count($conflicts) - 3 }} potensi bentrok jadwal lainnya.</p>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        @if(!$hasEnrolled && Auth::user()->role === 'Siswa')
            <div class="bg-white border border-gray-100 rounded-3xl shadow-sm p-10 md:p-14 flex flex-col items-center justify-center text-center">
                <div class="w-20 h-20 bg-sky-50 rounded-full flex items-center justify-center mb-6 text-[#3B82F6]">
                    <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Jadwal Kegiatan</h2>
                <p class="text-sm text-gray-500 max-w-md mb-6">
                    Kamu belum mendaftar kegiatan Ekstrakurikuler atau Seni &amp; Budaya apapun. Daftar kegiatan terlebih dahulu agar jadwalmu muncul di sini.
                </p>
                <a href="{{ route('siswa.explore') }}" class="inline-flex items-center px-6 py-3 bg-[#111827] hover:bg-[#1F2937] text-white text-sm font-semibold rounded-xl transition">
                    Jelajahi Kegiatan
                </a>
            </div>
        @else
            <!-- Day Filter Tabs -->
            <div class="flex space-x-3 mb-8 overflow-x-auto pb-2">
                @foreach($days as $day)
                    @php
                        $count = ($jadwalsByDay->get($day)?->count() ?? 0);
                    @endphp
                    <button
                        type="button"
                        @click="activeDay = '{{ $day }}'"
                        :class="activeDay === '{{ $day }}' ? 'bg-[#111827] text-white border-[#111827]' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'"
                        class="px-5 py-2 rounded-full text-sm font-semibold border whitespace-nowrap transition-colors flex items-center space-x-2"
                    >
                        <span>{{ $day }}</span>
                        @if($count > 0)
                            <span
                                :class="activeDay === '{{ $day }}' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600'"
                                class="text-[11px] font-bold px-2 py-0.5 rounded-full"
                            >
                                {{ $count }}
                            </span>
                        @endif
                    </button>
                @endforeach
            </div>

            <!-- Schedule Timeline per Day -->
            @foreach($days as $day)
                @php
                    $dayJadwals = $jadwalsByDay->get($day) ?? collect();
                @endphp
                <div x-show="activeDay === '{{ $day }}'" x-cloak class="space-y-5">
                    @if($dayJadwals->count() > 0)
                        @foreach($dayJadwals as $jadwal)
                            @php
                                $ekskul = $jadwal->ekstrakurikuler;
                                $isSeni = $ekskul?->kategori === 'Seni & Budaya';
                                $jamMulai = \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i');
                                $jamSelesai = \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i');
                            @endphp
                            <div class="flex flex-col sm:flex-row sm:items-start gap-4 sm:gap-6">
                                <!-- Time Column -->
                                <div class="w-28 shrink-0 pt-1">
                                    <p class="text-lg font-extrabold text-gray-900 leading-none">{{ $jamMulai }}</p>
                                    <p class="text-xs text-gray-400 font-medium mt-1.5">Selesai {{ $jamSelesai }}</p>
                                </div>

                                <!-- Activity Card -->
                                <div class="flex-1 max-w-md rounded-2xl p-5 border-l-4 {{ $isSeni ? 'bg-purple-50/70 border-purple-500' : 'bg-sky-50/80 border-[#3B82F6]' }}">
                                    <div class="flex items-center justify-between gap-3 mb-3">
                                        @if($isSeni)
                                            <span class="inline-block px-2.5 py-1 bg-purple-100 text-purple-700 text-[11px] font-bold rounded-md">
                                                Seni Budaya
                                            </span>
                                        @else
                                            <span class="inline-block px-2.5 py-1 bg-sky-100 text-sky-800 text-[11px] font-bold rounded-md">
                                                Ekstrakurikuler
                                            </span>
                                        @endif

                                        <span class="text-xs text-gray-500 font-medium text-right">
                                            {{ $jadwal->lokasi_display }}
                                        </span>
                                    </div>

                                    <h3 class="text-base font-bold text-gray-900">{{ $ekskul?->nama_ekskul ?? $jadwal->nama_kegiatan }}</h3>
                                    <p class="text-xs text-gray-500 mt-1.5">
                                        Pembimbing: {{ $ekskul?->pembina?->name ?? 'Pembina EkstraKita' }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="bg-white rounded-2xl border border-gray-100 p-8 text-center max-w-xl">
                            <p class="text-sm font-semibold text-gray-700">Tidak ada jadwal kegiatan di hari {{ $day }}.</p>
                            <p class="text-xs text-gray-400 mt-1">Pilih hari lain di atas untuk melihat jadwal latihanmu.</p>
                        </div>
                    @endif
                </div>
            @endforeach
        @endif
    </div>
</x-app-layout>
