<x-app-layout>
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl sm:text-[32px] font-extrabold text-gray-900 tracking-tight">Kehadiran Saya</h1>
        <p class="text-xs sm:text-sm text-gray-500 mt-1.5 font-medium">
            Pantau ringkasan kehadiranmu untuk setiap ekstrakurikuler serta kegiatan seni &amp; budaya
        </p>
    </div>

    <!-- Filter Bar -->
    @php
        $ekskulOptions = collect([[
            'value' => 'all',
            'label' => 'Semua',
        ]])->merge($ekskuls->map(fn ($e) => [
            'value' => (string) $e->kegiatan_key,
            'label' => $e->nama_ekskul,
        ]))->values();

        $monthFilterOptions = collect([[
            'value' => 'all',
            'label' => 'Semua Bulan',
        ]])->merge($monthOptions)->values();
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <form method="GET" action="{{ route('siswa.attendance') }}" id="siswa-attendance-filter" class="flex flex-wrap items-center gap-3">
        <!-- Activity Dropdown -->
        <div
            class="relative"
            x-data="{
                open: false,
                selected: @js((string) $selectedEkskulId),
                options: @js($ekskulOptions),
                get selectedLabel() {
                    const found = this.options.find(o => o.value === this.selected);
                    return found ? found.label : 'Semua';
                },
                choose(val) {
                    this.selected = val;
                    this.open = false;
                    this.$nextTick(() => document.getElementById('siswa-attendance-filter').submit());
                }
            }"
            @click.outside="open = false"
        >
            <input type="hidden" name="ekskul_id" :value="selected">
            <button
                type="button"
                @click="open = !open"
                :class="open ? 'border-[#3B82F6] ring-2 ring-[#3B82F6]/15' : 'border-gray-200 hover:border-gray-300'"
                class="bg-white border rounded-xl px-4 py-2.5 text-sm font-semibold text-gray-800 flex items-center gap-2.5 shadow-sm transition min-w-[170px] justify-between"
            >
                <span class="flex items-center gap-2.5 min-w-0">
                    <span class="w-5 h-5 rounded-full bg-[#111827] text-white flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2a10 10 0 100 20 10 10 0 000-20zm3.5 6.5l-2.2 5.2-5.2 2.2 2.2-5.2 5.2-2.2z" />
                        </svg>
                    </span>
                    <span class="truncate" x-text="selectedLabel"></span>
                </span>
                <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-150" :class="open ? 'rotate-180 text-[#111827]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div
                x-show="open"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
                class="absolute z-30 mt-2 w-64 bg-white rounded-2xl border border-gray-100 shadow-xl p-1.5 max-h-72 overflow-y-auto"
            >
                <template x-for="opt in options" :key="opt.value">
                    <button
                        type="button"
                        @click="choose(opt.value)"
                        :class="selected === opt.value ? 'bg-sky-50 text-[#0F172A] font-semibold' : 'text-gray-700 hover:bg-gray-50 font-medium'"
                        class="w-full text-left px-3 py-2 rounded-xl text-sm flex items-center justify-between transition"
                    >
                        <span class="truncate" x-text="opt.label"></span>
                        <svg x-show="selected === opt.value" class="w-4 h-4 text-[#111827] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </button>
                </template>
            </div>
        </div>

        <!-- Month Dropdown -->
        <div
            class="relative"
            x-data="{
                open: false,
                selected: @js((string) $selectedMonth),
                options: @js($monthFilterOptions),
                get selectedLabel() {
                    const found = this.options.find(o => o.value === this.selected);
                    return found ? found.label : 'Semua Bulan';
                },
                choose(val) {
                    this.selected = val;
                    this.open = false;
                    this.$nextTick(() => document.getElementById('siswa-attendance-filter').submit());
                }
            }"
            @click.outside="open = false"
        >
            <input type="hidden" name="month" :value="selected">
            <button
                type="button"
                @click="open = !open"
                :class="open ? 'border-[#3B82F6] ring-2 ring-[#3B82F6]/15' : 'border-gray-200 hover:border-gray-300'"
                class="bg-white border rounded-xl px-4 py-2.5 text-sm font-semibold text-gray-800 flex items-center gap-2.5 shadow-sm transition min-w-[180px] justify-between"
            >
                <span class="flex items-center gap-2.5 min-w-0">
                    <svg class="w-4 h-4 text-gray-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="truncate" x-text="selectedLabel"></span>
                </span>
                <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-150" :class="open ? 'rotate-180 text-[#111827]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div
                x-show="open"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
                class="absolute z-30 mt-2 w-56 bg-white rounded-2xl border border-gray-100 shadow-xl p-1.5 max-h-72 overflow-y-auto"
            >
                <template x-for="opt in options" :key="opt.value">
                    <button
                        type="button"
                        @click="choose(opt.value)"
                        :class="selected === opt.value ? 'bg-sky-50 text-[#0F172A] font-semibold' : 'text-gray-700 hover:bg-gray-50 font-medium'"
                        class="w-full text-left px-3 py-2 rounded-xl text-sm flex items-center justify-between transition"
                    >
                        <span class="truncate" x-text="opt.label"></span>
                        <svg x-show="selected === opt.value" class="w-4 h-4 text-[#111827] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </button>
                </template>
            </div>
        </div>
    </form>

    <!-- Export Data Button -->
    <a
        href="{{ route('siswa.attendance.export') }}"
        class="inline-flex items-center gap-2 bg-[#111827] hover:bg-gray-800 text-white rounded-xl px-4 py-2.5 text-sm font-semibold shadow-sm transition"
    >
        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
        </svg>
        <span>Export Data</span>
    </a>
    </div>

    <!-- Summary Cards -->
    @php
        $radius = 20;
        $circumference = 2 * pi() * $radius;
        $dashOffset = $circumference * (1 - ($persentase / 100));
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <!-- Hadir -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex flex-col justify-between">
            <span class="text-xs font-medium text-gray-500 mb-3">Hadir</span>
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center min-w-[2.5rem] h-10 px-2.5 rounded-xl bg-emerald-100 text-emerald-700 font-bold text-lg">
                    {{ $hadirCount }}
                </span>
                <span class="text-xs font-medium text-gray-500">Sesi</span>
            </div>
        </div>

        <!-- Tidak Hadir -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex flex-col justify-between">
            <span class="text-xs font-medium text-gray-500 mb-3">Tidak Hadir</span>
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center min-w-[2.5rem] h-10 px-2.5 rounded-xl bg-red-100 text-red-600 font-bold text-lg">
                    {{ $tidakHadirCount }}
                </span>
                <span class="text-xs font-medium text-gray-500">Sesi</span>
            </div>
        </div>

        <!-- Izin -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex flex-col justify-between">
            <span class="text-xs font-medium text-gray-500 mb-3">Izin</span>
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center min-w-[2.5rem] h-10 px-2.5 rounded-xl bg-amber-100 text-amber-700 font-bold text-lg">
                    {{ $izinCount }}
                </span>
                <span class="text-xs font-medium text-gray-500">Sesi</span>
            </div>
        </div>

        <!-- Persentase Kehadiran -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center justify-between gap-4">
            <div class="min-w-0">
                <span class="block text-xs font-medium text-gray-500 mb-1.5">Persentase Kehadiran</span>
                <div class="text-2xl font-extrabold text-[#111827] leading-tight">
                    {{ $persentase }}%
                </div>
                <p class="text-[11px] mt-1 font-medium {{ $totalSesi === 0 ? 'text-gray-400' : ($memenuhiSyarat ? 'text-gray-500' : 'text-red-500') }}">
                    @if($totalSesi === 0)
                        Belum ada data kehadiran
                    @elseif($memenuhiSyarat)
                        Sesuai ketentuan minimal 75%
                    @else
                        Di bawah ketentuan minimal 75%
                    @endif
                </p>
            </div>

            <!-- Circular Progress Ring -->
            <div class="shrink-0 w-14 h-14 flex items-center justify-center">
                <svg class="w-14 h-14 -rotate-90" viewBox="0 0 52 52">
                    <circle
                        cx="26"
                        cy="26"
                        r="{{ $radius }}"
                        fill="none"
                        stroke="#E5E7EB"
                        stroke-width="5"
                    />
                    <circle
                        cx="26"
                        cy="26"
                        r="{{ $radius }}"
                        fill="none"
                        stroke="{{ $totalSesi > 0 && !$memenuhiSyarat ? '#DC2626' : '#3B82F6' }}"
                        stroke-width="5"
                        stroke-linecap="round"
                        stroke-dasharray="{{ number_format($circumference, 2, '.', '') }}"
                        stroke-dashoffset="{{ number_format($dashOffset, 2, '.', '') }}"
                    />
                </svg>
            </div>
        </div>
    </div>

    <!-- Attendance History Table -->
    <div class="overflow-x-auto">
        <div class="min-w-[640px]">
            <!-- Table Column Headers (outside card, matching mockup) -->
            <div class="grid grid-cols-12 px-6 pb-3 text-xs font-semibold text-gray-500">
                <div class="col-span-2">Tanggal</div>
                <div class="col-span-5">Nama Kegiatan</div>
                <div class="col-span-3">Kategori</div>
                <div class="col-span-2">Status</div>
            </div>

            @if($attendanceRows->isNotEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm divide-y divide-gray-100 overflow-hidden">
                    @foreach($attendanceRows as $row)
                        <div class="grid grid-cols-12 items-center px-6 py-4 hover:bg-gray-50/70 transition">
                            <div class="col-span-2 text-sm font-medium text-gray-800">
                                {{ $row['tanggal'] }}
                            </div>
                            <div class="col-span-5 text-sm font-bold text-gray-900 pr-4">
                                {{ $row['nama_kegiatan'] }}
                            </div>
                            <div class="col-span-3">
                                @if($row['kategori'] === 'Seni & Budaya')
                                    <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-semibold bg-purple-100 text-purple-700">
                                        Seni &amp; Budaya
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-semibold bg-sky-50 text-sky-700">
                                        Ekstrakurikuler
                                    </span>
                                @endif
                            </div>
                            <div class="col-span-2">
                                @if($row['status_type'] === 'hadir')
                                    <span class="inline-flex items-center px-3.5 py-1 rounded-md text-xs font-semibold bg-emerald-100 text-emerald-700">
                                        {{ $row['status_label'] }}
                                    </span>
                                @elseif($row['status_type'] === 'tidak_hadir')
                                    <span class="inline-flex items-center px-3.5 py-1 rounded-md text-xs font-semibold bg-red-100 text-red-600">
                                        {{ $row['status_label'] }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3.5 py-1 rounded-md text-xs font-semibold bg-amber-100 text-amber-700">
                                        {{ $row['status_label'] }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-sky-50 text-[#0F172A] flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900">Belum ada riwayat kehadiran</h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Data kehadiran untuk filter kegiatan dan bulan yang dipilih belum tersedia.
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
