<x-app-layout>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-2">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#0F172A]">Absensi ({{ Auth::user()->role }})</h1>
            <p class="text-sm text-slate-500 mt-1">Catat kehadiran pertemuan dan pantau rekapan hari kemarin.</p>
        </div>
        @if($selectedEkskulId)
            <span class="text-xs font-medium text-slate-500 tabular-nums">
                {{ $students->count() }} Anggota Terdaftar
            </span>
        @endif
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50/70 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50/70 px-4 py-3 text-sm font-medium text-rose-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-6 mb-6">
        @php
            $attendanceEkskuls = $ekskuls->map(fn ($e) => [
                'id' => (string) $e->kegiatan_key,
                'nama' => $e->nama_ekskul,
                'kategori' => $e->kategori,
            ])->values();
        @endphp

        <form method="GET" action="{{ route('attendance.index') }}" id="filter-form" class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-6 mb-6 border-b border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-end gap-3.5 w-full lg:w-auto">
                <!-- Searchable Activity Dropdown -->
                <div
                    class="flex-1 sm:w-72"
                    x-data="{
                        open: false,
                        search: '',
                        selectedId: @js((string) $selectedEkskulId),
                        items: @js($attendanceEkskuls),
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
                            this.$nextTick(() => document.getElementById('filter-form').submit());
                        }
                    }"
                    @click.outside="open = false"
                >
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kegiatan</label>
                    <input type="hidden" name="ekskul_id" :value="selectedId">

                    <div class="relative">
                        <button
                            type="button"
                            @click="open = !open"
                            :class="open ? 'border-slate-900 ring-2 ring-slate-900/10' : 'border-slate-200 hover:border-slate-300'"
                            class="w-full px-3.5 py-2.5 bg-white border rounded-xl text-left flex items-center justify-between transition"
                        >
                            <div class="flex items-center space-x-2.5 min-w-0">
                                <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <template x-if="selectedItem">
                                    <span class="text-sm font-semibold text-[#0F172A] truncate" x-text="selectedItem.nama"></span>
                                </template>
                                <template x-if="!selectedItem">
                                    <span class="text-sm text-slate-400">Pilih kegiatan...</span>
                                </template>
                            </div>
                            <svg class="h-4 w-4 text-slate-400 shrink-0 ml-2 transition-transform duration-150" :class="open ? 'rotate-180 text-slate-700' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                            class="absolute z-30 mt-2 w-full sm:w-80 bg-white rounded-xl border border-slate-200 shadow-lg overflow-hidden"
                        >
                            <div class="p-2 border-b border-slate-100 bg-slate-50/70">
                                <div class="relative">
                                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    <input
                                        type="text"
                                        x-model="search"
                                        placeholder="Cari kegiatan..."
                                        class="w-full pl-9 pr-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-900 focus:ring-slate-900 focus:border-slate-900"
                                    >
                                </div>
                            </div>

                            <div class="p-1.5 max-h-64 overflow-y-auto space-y-0.5">
                                <template x-for="item in filteredItems" :key="item.id">
                                    <button
                                        type="button"
                                        @click="selectItem(item.id)"
                                        :class="selectedId === item.id ? 'bg-slate-100 text-[#0F172A]' : 'hover:bg-slate-50 text-slate-700'"
                                        class="w-full px-3 py-2 rounded-lg flex items-center justify-between text-left transition gap-2"
                                    >
                                        <div class="flex items-center space-x-2 min-w-0">
                                            <span class="text-[10px] font-semibold uppercase tracking-wide text-slate-400 shrink-0" x-text="item.kategori === 'Ekstrakurikuler' ? 'Ekskul' : 'Senbud'"></span>
                                            <span class="text-sm font-medium truncate" x-text="item.nama"></span>
                                        </div>
                                        <svg x-show="selectedId === item.id" class="w-4 h-4 text-[#0F172A] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                </template>
                                <div x-show="filteredItems.length === 0" class="py-6 text-center text-xs text-slate-400">
                                    Kegiatan tidak ditemukan.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Meeting Date -->
                <div class="sm:w-48">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Pertemuan</label>
                    <input type="date" name="date" value="{{ $selectedDate }}" onchange="document.getElementById('filter-form').submit();" class="block w-full px-3.5 py-2.5 text-sm font-medium text-[#0F172A] border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 transition">
                </div>

                <!-- Segmented Quick Date Switcher -->
                @if($selectedEkskulId)
                    <div class="inline-flex items-center bg-slate-100 p-1 rounded-xl self-start sm:self-auto">
                        <a
                            href="{{ route('attendance.index', ['ekskul_id' => $selectedEkskulId, 'date' => $yesterdayDate]) }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $selectedDate === $yesterdayDate ? 'bg-white text-[#0F172A] shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            Kemarin
                        </a>
                        <a
                            href="{{ route('attendance.index', ['ekskul_id' => $selectedEkskulId, 'date' => $todayDate]) }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $selectedDate === $todayDate ? 'bg-white text-[#0F172A] shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            Hari Ini
                        </a>
                    </div>
                @endif
            </div>

            @if($selectedEkskulId)
                <a
                    href="{{ route('attendance.export', ['ekskul_id' => $selectedEkskulId, 'date' => $selectedDate]) }}"
                    class="inline-flex items-center justify-center gap-2 border border-slate-200 bg-white hover:bg-slate-50 text-[#0F172A] rounded-xl px-4 py-2.5 text-xs font-semibold transition self-start lg:self-auto"
                >
                    <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    <span>Export Data</span>
                </a>
            @endif
        </form>

        <form method="POST" action="{{ route('attendance.store') }}">
            @csrf
            <input type="hidden" name="ekskul_id" value="{{ $selectedEkskulId }}">
            <input type="hidden" name="date" value="{{ $selectedDate }}">

            <div class="border border-slate-200 rounded-xl overflow-hidden mb-5">
                <!-- Header -->
                <div class="bg-slate-50/60 px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200">
                    <div>
                        <h2 class="text-sm font-bold text-[#0F172A]">Daftar Kehadiran Anggota</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Pilih status kehadiran untuk setiap anggota.</p>
                    </div>
                    @php
                        $completed = count($existingAbsensi);
                    @endphp
                    <span class="text-xs font-semibold text-slate-600 bg-white border border-slate-200 px-3 py-1 rounded-lg tabular-nums self-start sm:self-auto">
                        {{ $completed }} / {{ $students->count() }} terisi
                    </span>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-white text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-3">Anggota</th>
                                <th class="px-5 py-3">NIS</th>
                                <th class="px-5 py-3">Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($students as $student)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="h-9 w-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs shrink-0">
                                            {{ substr($student->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-[#0F172A]">{{ $student->name }}</div>
                                            <div class="text-xs text-slate-500">{{ trim(($student->kelas ?? '') . ' ' . ($student->rombel ?? '')) ?: '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-slate-500 font-medium tabular-nums">
                                    {{ $student->nip_nis }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="inline-flex items-center gap-1.5">
                                        @php
                                            $status = $existingAbsensi[$student->id] ?? null;
                                        @endphp
                                        @foreach(['Hadir', 'Izin', 'Sakit', 'Alpa'] as $opt)
                                            <label class="relative flex items-center px-3.5 py-1.5 cursor-pointer">
                                                <input type="radio" name="attendance[{{ $student->id }}]" value="{{ $opt }}" class="peer sr-only" {{ $status === $opt ? 'checked' : '' }}>
                                                <div class="absolute inset-0 rounded-lg border border-slate-200 peer-checked:bg-[#111827] peer-checked:border-[#111827] transition"></div>
                                                <span class="relative text-slate-600 peer-checked:text-white text-xs font-semibold transition z-10">{{ $opt }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-5 py-8 text-center text-slate-500 text-sm">
                                    Belum ada siswa yang terdaftar pada kegiatan ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p class="text-xs text-slate-500">
                    Menyimpan absensi untuk tanggal <span class="font-semibold text-slate-700">{{ \Carbon\Carbon::parse($selectedDate)->locale('id')->translatedFormat('d M Y') }}</span>.
                </p>
                <button type="submit" class="bg-[#111827] hover:bg-[#1F2937] text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition inline-flex items-center justify-center">
                    Simpan Absensi
                </button>
            </div>
        </form>
    </div>

    <!-- Rekapan Absensi Hari Kemarin -->
    @if($selectedEkskulId)
        @php
            $yesterdayFormatted = \Carbon\Carbon::parse($yesterdayDate)->locale('id')->translatedFormat('d M Y');
            $summaryItems = [
                ['label' => 'Hadir', 'count' => $yesterdaySummary['Hadir'] ?? 0, 'dot' => 'bg-emerald-500'],
                ['label' => 'Izin', 'count' => $yesterdaySummary['Izin'] ?? 0, 'dot' => 'bg-sky-500'],
                ['label' => 'Sakit', 'count' => $yesterdaySummary['Sakit'] ?? 0, 'dot' => 'bg-amber-500'],
                ['label' => 'Alpa', 'count' => $yesterdaySummary['Alpa'] ?? 0, 'dot' => 'bg-rose-500'],
                ['label' => 'Belum Diisi', 'count' => $yesterdaySummary['Belum Diisi'] ?? 0, 'dot' => 'bg-slate-300'],
            ];
            $badgeMap = [
                'Hadir' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                'Izin' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
                'Sakit' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                'Alpa' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            ];
        @endphp

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 class="text-base font-bold text-[#0F172A]">Rekapan Absensi Kemarin</h2>
                        <span class="text-xs font-medium text-slate-500 tabular-nums">{{ $yesterdayFormatted }}</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Ringkasan kehadiran anggota pada pertemuan kemarin.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a
                        href="{{ route('attendance.index', ['ekskul_id' => $selectedEkskulId, 'date' => $yesterdayDate]) }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 text-slate-700 hover:bg-slate-50 transition"
                    >
                        Isi / Edit Kemarin
                    </a>
                    <a
                        href="{{ route('attendance.export', ['ekskul_id' => $selectedEkskulId, 'date' => $yesterdayDate]) }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#111827] hover:bg-[#1F2937] text-white transition"
                    >
                        Export Kemarin
                    </a>
                </div>
            </div>

            <!-- Unified Metric Strip -->
            <div class="grid grid-cols-2 sm:grid-cols-5 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 border border-slate-200 rounded-xl bg-slate-50/50 mb-5">
                @foreach($summaryItems as $item)
                    <div class="px-4 py-3">
                        <div class="flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full {{ $item['dot'] }}"></span>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ $item['label'] }}</span>
                        </div>
                        <p class="text-xl font-bold text-[#0F172A] mt-1 tabular-nums">{{ $item['count'] }}</p>
                    </div>
                @endforeach
            </div>

            @if(!$yesterdayHasRecords)
                <div class="mb-5 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs sm:text-sm text-slate-600 flex items-center justify-between gap-3">
                    <span>Belum ada absensi yang tercatat pada hari kemarin ({{ $yesterdayFormatted }}).</span>
                    <a href="{{ route('attendance.index', ['ekskul_id' => $selectedEkskulId, 'date' => $yesterdayDate]) }}" class="font-semibold text-[#0F172A] underline underline-offset-2 whitespace-nowrap hover:text-slate-700">
                        Catat Sekarang
                    </a>
                </div>
            @endif

            <!-- Yesterday Student Table -->
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-slate-50/60 text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-3">Nama Siswa</th>
                                <th class="px-5 py-3">NIS</th>
                                <th class="px-5 py-3">Kelas / Rombel</th>
                                <th class="px-5 py-3 text-right">Status Kemarin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($students as $student)
                                @php
                                    $yStatus = $yesterdayAbsensi[$student->id] ?? 'Belum Diisi';
                                    $badgeClass = $badgeMap[$yStatus] ?? 'bg-slate-50 text-slate-600 ring-slate-500/15';
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-5 py-3 font-semibold text-[#0F172A]">{{ $student->name }}</td>
                                    <td class="px-5 py-3 text-slate-500 tabular-nums">{{ $student->nip_nis }}</td>
                                    <td class="px-5 py-3 text-slate-500">{{ trim(($student->kelas ?? '') . ' ' . ($student->rombel ?? '')) ?: '-' }}</td>
                                    <td class="px-5 py-3 text-right">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $badgeClass }}">
                                            {{ $yStatus }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-6 text-center text-slate-500 text-sm">
                                        Belum ada siswa yang terdaftar pada kegiatan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>
