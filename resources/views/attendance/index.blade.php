<x-app-layout>
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Attendance ({{ Auth::user()->role }})</h1>
        <p class="text-sm text-gray-500 mt-1">Record student attendance for each extracurricular or arts activity meeting.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
        @php
            $attendanceEkskuls = $ekskuls->map(fn ($e) => [
                'id' => (string) $e->id,
                'nama' => $e->nama_ekskul,
                'kategori' => $e->kategori,
            ])->values();
        @endphp

        <form method="GET" action="{{ route('attendance.index') }}" id="filter-form" class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
            <div class="flex flex-col sm:flex-row gap-4 w-full lg:w-auto">
                <!-- Custom Searchable Dropdown for Extracurricular / Arts Activity -->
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
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Extracurricular / Arts Activity</label>
                    <input type="hidden" name="ekskul_id" :value="selectedId">

                    <div class="relative">
                        <button
                            type="button"
                            @click="open = !open"
                            :class="open ? 'border-[#3B82F6] ring-2 ring-[#3B82F6]/15' : 'border-gray-200 hover:border-gray-300'"
                            class="w-full px-3.5 py-2.5 bg-white border rounded-xl text-left flex items-center justify-between transition shadow-sm"
                        >
                            <div class="flex items-center space-x-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg bg-sky-50 text-[#0F172A] flex items-center justify-center shrink-0">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <template x-if="selectedItem">
                                    <div class="flex items-center space-x-2 min-w-0">
                                        <span class="text-sm font-semibold text-gray-900 truncate" x-text="selectedItem.nama"></span>
                                    </div>
                                </template>
                                <template x-if="!selectedItem">
                                    <span class="text-sm text-gray-400">Pilih Kegiatan...</span>
                                </template>
                            </div>
                            <svg class="h-4 w-4 text-gray-400 shrink-0 ml-2 transition-transform duration-200" :class="open ? 'rotate-180 text-[#111827]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                            class="absolute z-30 mt-2 w-full sm:w-80 bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden"
                        >
                            <!-- Search -->
                            <div class="p-2.5 border-b border-gray-100 bg-gray-50/70">
                                <div class="relative">
                                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    <input
                                        type="text"
                                        x-model="search"
                                        placeholder="Cari kegiatan..."
                                        class="w-full pl-9 pr-3 py-2 bg-white border border-gray-200 rounded-xl text-xs text-gray-900 focus:ring-[#3B82F6] focus:border-[#3B82F6]"
                                    >
                                </div>
                            </div>

                            <!-- Options -->
                            <div class="p-2 max-h-72 overflow-y-auto space-y-1">
                                <template x-for="item in filteredItems" :key="item.id">
                                    <button
                                        type="button"
                                        @click="selectItem(item.id)"
                                        :class="selectedId === item.id ? 'bg-sky-50/90 ring-1 ring-[#3B82F6]/25' : 'hover:bg-gray-50'"
                                        class="w-full px-3 py-2.5 rounded-xl flex items-center justify-between text-left transition gap-2"
                                    >
                                        <div class="flex items-center space-x-2.5 min-w-0">
                                            <span
                                                :class="item.kategori === 'Ekstrakurikuler' ? 'bg-sky-50 text-sky-700' : 'bg-purple-100 text-purple-700'"
                                                class="px-2 py-0.5 rounded-md text-[10px] font-bold shrink-0"
                                                x-text="item.kategori === 'Ekstrakurikuler' ? 'Ekskul' : 'Senbud'"
                                            ></span>
                                            <span class="text-sm font-semibold text-gray-900 truncate" x-text="item.nama"></span>
                                        </div>
                                        <svg x-show="selectedId === item.id" class="w-4 h-4 text-[#111827] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                </template>
                                <div x-show="filteredItems.length === 0" class="py-6 text-center text-xs text-gray-400">
                                    Kegiatan tidak ditemukan.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Meeting Date -->
                <div class="flex-1 sm:w-56">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Current Meeting Date</label>
                    <div class="relative">
                        <input type="date" name="date" value="{{ $selectedDate }}" onchange="document.getElementById('filter-form').submit();" class="block w-full pl-10 pr-4 py-2.5 text-sm font-medium text-gray-900 border border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-[#3B82F6]/15 focus:border-[#3B82F6] transition">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-[#111827]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="bg-sky-50 text-[#0F172A] px-4 py-2.5 rounded-lg text-sm font-medium flex items-center border border-blue-100">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    {{ $students->count() }} enrolled • Meeting 12
                </div>

                @if($selectedEkskulId)
                    <a
                        href="{{ route('attendance.export', ['ekskul_id' => $selectedEkskulId, 'date' => $selectedDate]) }}"
                        class="inline-flex items-center gap-2 bg-[#111827] hover:bg-[#1F2937] text-white rounded-xl px-4 py-2.5 text-sm font-semibold shadow-sm transition"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>Export Data</span>
                    </a>
                @endif
            </div>
        </form>

        <form method="POST" action="{{ route('attendance.store') }}">
            @csrf
            <input type="hidden" name="ekskul_id" value="{{ $selectedEkskulId }}">
            <input type="hidden" name="date" value="{{ $selectedDate }}">

            <div class="border border-gray-200 rounded-xl overflow-hidden mb-6">
                <!-- Header -->
                <div class="bg-white px-6 py-4 flex justify-between items-center border-b border-gray-200">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Enrolled Students</h2>
                        <p class="text-xs text-gray-500 mt-1">Choose one attendance status for every student.</p>
                    </div>
                    <div class="flex items-center text-sm font-medium text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-100">
                        <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        @php
                            $completed = count($existingAbsensi);
                        @endphp
                        {{ $completed }} of {{ $students->count() }} completed
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3 font-medium border-b border-gray-200 w-16">Student Photo</th>
                                <th class="px-6 py-3 font-medium border-b border-gray-200">Name</th>
                                <th class="px-6 py-3 font-medium border-b border-gray-200">NIS</th>
                                <th class="px-6 py-3 font-medium border-b border-gray-200">Attendance Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($students as $student)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center font-bold text-gray-500 overflow-hidden">
                                        {{ substr($student->name, 0, 1) }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ $student->name }}</div>
                                    <div class="text-xs text-gray-500 mt-0.5">{{ $student->rombel ?? 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-500 font-medium">
                                    {{ $student->nip_nis }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex space-x-2">
                                        @php
                                            $status = $existingAbsensi[$student->id] ?? null;
                                        @endphp
                                        
                                        <label class="relative flex items-center px-4 py-1.5 cursor-pointer">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="Hadir" class="peer sr-only" {{ $status == 'Hadir' ? 'checked' : '' }}>
                                            <div class="absolute inset-0 rounded-md border border-gray-300 peer-checked:bg-sky-50 peer-checked:border-[#111827] transition"></div>
                                            <div class="relative w-2.5 h-2.5 rounded-full border border-gray-400 peer-checked:bg-[#111827] peer-checked:border-[#111827] mr-2 transition z-10"></div>
                                            <div class="relative text-gray-600 peer-checked:text-[#111827] text-xs font-medium transition z-10">Hadir</div>
                                        </label>

                                        <label class="relative flex items-center px-4 py-1.5 cursor-pointer">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="Izin" class="peer sr-only" {{ $status == 'Izin' ? 'checked' : '' }}>
                                            <div class="absolute inset-0 rounded-md border border-gray-300 peer-checked:bg-sky-50 peer-checked:border-[#111827] transition"></div>
                                            <div class="relative w-2.5 h-2.5 rounded-full border border-gray-400 peer-checked:bg-[#111827] peer-checked:border-[#111827] mr-2 transition z-10"></div>
                                            <div class="relative text-gray-600 peer-checked:text-[#111827] text-xs font-medium transition z-10">Izin</div>
                                        </label>

                                        <label class="relative flex items-center px-4 py-1.5 cursor-pointer">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="Sakit" class="peer sr-only" {{ $status == 'Sakit' ? 'checked' : '' }}>
                                            <div class="absolute inset-0 rounded-md border border-gray-300 peer-checked:bg-sky-50 peer-checked:border-[#111827] transition"></div>
                                            <div class="relative w-2.5 h-2.5 rounded-full border border-gray-400 peer-checked:bg-[#111827] peer-checked:border-[#111827] mr-2 transition z-10"></div>
                                            <div class="relative text-gray-600 peer-checked:text-[#111827] text-xs font-medium transition z-10">Sakit</div>
                                        </label>

                                        <label class="relative flex items-center px-4 py-1.5 cursor-pointer">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="Alpa" class="peer sr-only" {{ $status == 'Alpa' ? 'checked' : '' }}>
                                            <div class="absolute inset-0 rounded-md border border-gray-300 peer-checked:bg-sky-50 peer-checked:border-[#111827] transition"></div>
                                            <div class="relative w-2.5 h-2.5 rounded-full border border-gray-400 peer-checked:bg-[#111827] peer-checked:border-[#111827] mr-2 transition z-10"></div>
                                            <div class="relative text-gray-600 peer-checked:text-[#111827] text-xs font-medium transition z-10">Alpa</div>
                                        </label>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    Belum ada siswa yang mendaftar ke ekstrakurikuler ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-between items-center">
                <p class="text-xs text-gray-500">Changes will be recorded for today's meeting.</p>
                <button type="submit" class="bg-[#111827] hover:bg-[#1F2937] text-white px-6 py-2.5 rounded-lg text-sm font-medium transition flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Simpan Absensi
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
