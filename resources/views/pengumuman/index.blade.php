<x-app-layout>
    <div x-data="{
        showModal: false,
        isEdit: false,
        formAction: '{{ route('pengumuman.store') }}',
        formData: {
            id: '',
            judul: '',
            ekskul_id: '',
            level: 'Biasa',
            isi: ''
        },
        openCreateModal() {
            this.isEdit = false;
            this.formAction = '{{ route('pengumuman.store') }}';
            this.formData = {
                id: '',
                judul: '',
                ekskul_id: '',
                level: 'Biasa',
                isi: ''
            };
            this.showModal = true;
        },
        openEditModal(item) {
            this.isEdit = true;
            this.formAction = '/pengumuman/' + item.id;
            this.formData = {
                id: item.id,
                judul: item.judul ?? '',
                ekskul_id: item.ekskul_id ? String(item.ekskul_id) : '',
                level: item.level ?? 'Biasa',
                isi: item.isi ?? ''
            };
            this.showModal = true;
        }
    }">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Kelola Pengumuman</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Sampaikan informasi penting kepada anggota kegiatan atau seluruh siswa</p>
            </div>

            <button
                type="button"
                @click="openCreateModal()"
                class="inline-flex items-center px-5 py-2.5 bg-[#111827] hover:bg-[#1F2937] text-white text-sm font-semibold rounded-xl transition shadow-sm hover:shadow self-start sm:self-auto"
            >
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Buat Pengumuman
            </button>
        </div>

        @if(session('success'))
            <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Summary Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
            <div class="surface-card rounded-2xl p-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-gray-100 text-gray-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                </div>
            </div>

            <div class="surface-card rounded-2xl p-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-red-600 uppercase tracking-wider">Mendesak</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $stats['mendesak'] }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>

            <div class="surface-card rounded-2xl p-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Penting</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $stats['penting'] }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
            </div>

            <div class="surface-card rounded-2xl p-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-sky-600 uppercase tracking-wider">Biasa</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $stats['biasa'] }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Level Quick Filter Chips -->
        <div class="flex flex-wrap items-center gap-2 mb-4">
            <a href="{{ route('pengumuman.index', ['search' => $search, 'ekskul_id' => $ekskulFilter]) }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ $levelFilter === '' ? 'bg-[#111827] text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                Semua Level
            </a>
            <a href="{{ route('pengumuman.index', ['search' => $search, 'ekskul_id' => $ekskulFilter, 'level' => 'Mendesak']) }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ $levelFilter === 'Mendesak' ? 'bg-red-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-red-700 hover:bg-red-50' }}">
                Mendesak
            </a>
            <a href="{{ route('pengumuman.index', ['search' => $search, 'ekskul_id' => $ekskulFilter, 'level' => 'Penting']) }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ $levelFilter === 'Penting' ? 'bg-amber-500 text-white shadow-sm' : 'bg-white border border-gray-200 text-amber-700 hover:bg-amber-50' }}">
                Penting
            </a>
            <a href="{{ route('pengumuman.index', ['search' => $search, 'ekskul_id' => $ekskulFilter, 'level' => 'Biasa']) }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ $levelFilter === 'Biasa' ? 'bg-sky-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-sky-700 hover:bg-sky-50' }}">
                Biasa
            </a>
        </div>

        @php
            $pengumumanEkskuls = $ekstrakurikulers->map(fn ($e) => [
                'id' => (string) $e->kegiatan_key,
                'nama' => $e->nama_ekskul,
                'kategori' => $e->kategori,
            ])->values();
        @endphp

        <!-- Search & Target Filter Bar -->
        <form method="GET" action="{{ route('pengumuman.index') }}" id="pengumuman-filter-form" class="surface-card relative z-30 rounded-2xl p-3.5 mb-6 flex flex-col md:flex-row gap-3">
            <input type="hidden" name="level" value="{{ $levelFilter }}">

            <div class="relative flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari judul atau isi pengumuman..."
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                >
                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <!-- Custom Dropdown for Target Kegiatan -->
            <div
                class="relative md:w-64"
                x-data="{
                    open: false,
                    search: '',
                    selectedId: @js((string) $ekskulFilter),
                    items: @js($pengumumanEkskuls),
                    get selectedLabel() {
                        if (this.selectedId === '') return 'Semua Target Kegiatan';
                        if (this.selectedId === 'umum') return 'Semua Kegiatan (Umum)';
                        const found = this.items.find(i => i.id === this.selectedId);
                        return found ? found.nama : 'Semua Target Kegiatan';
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
                        this.$nextTick(() => document.getElementById('pengumuman-filter-form').submit());
                    }
                }"
                @click.outside="open = false"
                @keydown.escape.window="open = false"
            >
                <input type="hidden" name="ekskul_id" :value="selectedId">

                <button
                    type="button"
                    @click="open = !open"
                    :class="open ? 'border-sky-500 ring-2 ring-sky-500/15' : 'border-gray-200 hover:border-gray-300'"
                    class="w-full px-3.5 py-2.5 bg-white border rounded-xl text-left flex items-center justify-between transition shadow-sm"
                >
                    <div class="flex items-center space-x-2.5 min-w-0">
                        <span class="w-6 h-6 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                        </span>
                        <span class="text-sm font-semibold text-gray-800 truncate" x-text="selectedLabel"></span>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 shrink-0 ml-2 transition-transform duration-200" :class="open ? 'rotate-180 text-gray-900' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                    class="absolute right-0 z-30 mt-2 w-full md:w-72 bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden"
                >
                    @if($ekstrakurikulers->count() > 4)
                        <div class="p-2.5 border-b border-gray-100 bg-gray-50/70">
                            <div class="relative">
                                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <input
                                    type="text"
                                    x-model="search"
                                    placeholder="Cari target kegiatan..."
                                    class="w-full pl-9 pr-3 py-1.5 bg-white border border-gray-200 rounded-xl text-xs text-gray-900 focus:ring-sky-500 focus:border-sky-500"
                                >
                            </div>
                        </div>
                    @endif

                    <div class="p-1.5 max-h-56 overflow-y-auto space-y-0.5">
                        <button
                            type="button"
                            @click="selectItem('')"
                            :class="selectedId === '' ? 'bg-sky-50/90 ring-1 ring-sky-500/25' : 'hover:bg-gray-50'"
                            class="w-full px-3 py-2 rounded-xl flex items-center justify-between text-left transition gap-2"
                        >
                            <div class="flex items-center space-x-2 min-w-0">
                                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-gray-100 text-gray-600 shrink-0">Semua</span>
                                <span class="text-xs font-semibold text-gray-900 truncate">Semua Target Kegiatan</span>
                            </div>
                            <svg x-show="selectedId === ''" class="w-4 h-4 text-gray-900 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>

                        <button
                            type="button"
                            @click="selectItem('umum')"
                            :class="selectedId === 'umum' ? 'bg-sky-50/90 ring-1 ring-sky-500/25' : 'hover:bg-gray-50'"
                            class="w-full px-3 py-2 rounded-xl flex items-center justify-between text-left transition gap-2"
                        >
                            <div class="flex items-center space-x-2 min-w-0">
                                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-800 shrink-0">Umum</span>
                                <span class="text-xs font-semibold text-gray-900 truncate">Semua Kegiatan (Umum)</span>
                            </div>
                            <svg x-show="selectedId === 'umum'" class="w-4 h-4 text-gray-900 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>

                        <template x-for="item in filteredItems" :key="item.id">
                            <button
                                type="button"
                                @click="selectItem(item.id)"
                                :class="selectedId === item.id ? 'bg-sky-50/90 ring-1 ring-sky-500/25' : 'hover:bg-gray-50'"
                                class="w-full px-3 py-2 rounded-xl flex items-center justify-between text-left transition gap-2"
                            >
                                <div class="flex items-center space-x-2 min-w-0">
                                    <span
                                        :class="item.kategori === 'Ekstrakurikuler' ? 'bg-sky-50 text-sky-700' : 'bg-purple-100 text-purple-700'"
                                        class="px-1.5 py-0.5 rounded-md text-[10px] font-bold shrink-0"
                                        x-text="item.kategori === 'Ekstrakurikuler' ? 'Ekskul' : 'Senbud'"
                                    ></span>
                                    <span class="text-xs font-semibold text-gray-900 truncate" x-text="item.nama"></span>
                                </div>
                                <svg x-show="selectedId === item.id" class="w-4 h-4 text-gray-900 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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

            <div class="flex items-center gap-2">
                <button
                    type="submit"
                    class="px-5 py-2.5 bg-[#111827] hover:bg-[#1F2937] text-white text-sm font-semibold rounded-xl transition"
                >
                    Terapkan
                </button>

                @if($search !== '' || $ekskulFilter !== '' || $levelFilter !== '')
                    <a
                        href="{{ route('pengumuman.index') }}"
                        class="px-4 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-semibold rounded-xl transition"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Announcements List -->
        @if($pengumumans->count() > 0)
            <div class="space-y-4">
                @foreach($pengumumans as $item)
                    @php
                        $cardMeta = match($item->level) {
                            'Mendesak' => [
                                'border' => 'border-l-4 border-l-red-500',
                                'badge' => 'bg-red-50 text-red-700 border-red-200',
                                'dot' => 'bg-red-500',
                                'iconBg' => 'bg-red-50 text-red-600',
                            ],
                            'Penting' => [
                                'border' => 'border-l-4 border-l-amber-500',
                                'badge' => 'bg-amber-50 text-amber-800 border-amber-200',
                                'dot' => 'bg-amber-500',
                                'iconBg' => 'bg-amber-50 text-amber-600',
                            ],
                            default => [
                                'border' => 'border-l-4 border-l-sky-500',
                                'badge' => 'bg-sky-50 text-sky-700 border-sky-200',
                                'dot' => 'bg-sky-500',
                                'iconBg' => 'bg-sky-50 text-sky-600',
                            ],
                        };
                    @endphp
                    <div class="surface-card rounded-2xl p-5 sm:p-6 {{ $cardMeta['border'] }} hover:shadow-md transition-shadow">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5 min-w-0 flex-1">
                                <div class="w-10 h-10 rounded-xl {{ $cardMeta['iconBg'] }} hidden sm:flex items-center justify-center shrink-0 mt-0.5">
                                    @if($item->level === 'Mendesak')
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    @elseif($item->level === 'Penting')
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                    @else
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                                        </svg>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2 mb-2">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-bold rounded-full border {{ $cardMeta['badge'] }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $cardMeta['dot'] }}"></span>
                                            {{ $item->level }}
                                        </span>

                                        @if($item->kegiatan_nama)
                                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold rounded-full bg-purple-50 text-purple-700 border border-purple-200">
                                                {{ $item->kegiatan_nama }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-700 border border-gray-200">
                                                Semua Kegiatan (Umum)
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-1.5 leading-snug">{{ $item->judul }}</h3>
                                    <p class="text-sm text-gray-600 whitespace-pre-line leading-relaxed">{{ $item->isi }}</p>

                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-4 pt-3 border-t border-gray-100 text-xs text-gray-500">
                                        <div class="flex items-center gap-1.5">
                                            <span class="w-5 h-5 rounded-full bg-[#111827] text-white text-[10px] font-bold flex items-center justify-center">
                                                {{ substr($item->pembuat?->name ?? 'A', 0, 1) }}
                                            </span>
                                            <span class="font-medium text-gray-700">{{ $item->pembuat?->name ?? 'Admin' }}</span>
                                        </div>
                                        <span>•</span>
                                        <span>{{ $item->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0 sm:pt-1">
                                <button
                                    type="button"
                                    @click="openEditModal({{ Js::from([
                                        'id' => $item->id,
                                        'judul' => $item->judul,
                                        'ekskul_id' => $item->kegiatan_key ?? '',
                                        'level' => $item->level,
                                        'isi' => $item->isi,
                                    ]) }})"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg transition"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit
                                </button>

                                <form method="POST" action="{{ route('pengumuman.destroy', $item->id) }}" onsubmit="return confirm('Yakin ingin menghapus pengumuman {{ addslashes($item->judul) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold rounded-lg transition"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="surface-card rounded-3xl p-12 text-center">
                <div class="w-16 h-16 bg-sky-50 text-[#3B82F6] rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                </div>
                <p class="text-base font-bold text-gray-900 mb-1">Belum ada pengumuman</p>
                <p class="text-sm text-gray-500 max-w-md mx-auto mb-5">Tambahkan pengumuman baru untuk menyampaikan informasi latihan, lomba, atau pengumuman umum kepada siswa.</p>
                <button
                    type="button"
                    @click="openCreateModal()"
                    class="inline-flex items-center px-5 py-2.5 bg-[#111827] hover:bg-[#1F2937] text-white text-sm font-semibold rounded-xl transition shadow-sm"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Pengumuman Pertama
                </button>
            </div>
        @endif

        <!-- Modal Create / Edit -->
        <div
            x-show="showModal"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-[2px]"
        >
            <div
                @click.away="showModal = false"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                class="bg-white rounded-2xl shadow-2xl border border-gray-100 w-full max-w-lg overflow-hidden"
            >
                <!-- Modal Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#111827] text-white flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-gray-900" x-text="isEdit ? 'Edit Pengumuman' : 'Buat Pengumuman Baru'"></h2>
                            <p class="text-xs text-gray-500">Pilih target kegiatan dan level prioritas</p>
                        </div>
                    </div>
                    <button type="button" @click="showModal = false" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form method="POST" :action="formAction" class="p-6 space-y-4">
                    @csrf
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-sm font-semibold text-gray-700">Judul Pengumuman</label>
                            <span class="text-[11px] text-gray-400" x-text="(formData.judul?.length || 0) + '/150'"></span>
                        </div>
                        <input
                            type="text"
                            name="judul"
                            x-model="formData.judul"
                            required
                            maxlength="150"
                            placeholder="Contoh: Perubahan Jadwal Latihan"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                        >
                    </div>

                    <div
                        class="relative"
                        :class="open ? 'z-50' : 'z-10'"
                        x-data="{
                            open: false,
                            search: '',
                            items: @js($pengumumanEkskuls),
                            get selectedItem() {
                                return this.items.find(i => i.id === String(formData.ekskul_id)) || null;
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
                                formData.ekskul_id = id;
                                this.open = false;
                            }
                        }"
                        @click.outside="open = false"
                    >
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ditujukan ke Kegiatan</label>
                        <input type="hidden" name="ekskul_id" :value="formData.ekskul_id">

                        <button
                            type="button"
                            @click="open = !open"
                            :class="open ? 'border-sky-500 ring-2 ring-sky-500/15' : 'border-gray-200 hover:border-gray-300'"
                            class="w-full px-3.5 py-2.5 bg-white border rounded-xl text-left flex items-center justify-between transition shadow-sm"
                        >
                            <div class="flex items-center space-x-2.5 min-w-0">
                                <span
                                    :class="selectedItem ? (selectedItem.kategori === 'Ekstrakurikuler' ? 'bg-sky-50 text-sky-700' : 'bg-purple-100 text-purple-700') : 'bg-amber-100 text-amber-800'"
                                    class="px-2 py-0.5 rounded-md text-[10px] font-bold shrink-0"
                                    x-text="selectedItem ? (selectedItem.kategori === 'Ekstrakurikuler' ? 'Ekskul' : 'Senbud') : 'Umum'"
                                ></span>
                                <span class="text-sm font-semibold text-gray-900 truncate" x-text="selectedItem ? selectedItem.nama : 'Semua Kegiatan (Umum)'"></span>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 ml-2 transition-transform duration-200" :class="open ? 'rotate-180 text-gray-900' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                            class="absolute z-40 mt-2 w-full bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden"
                        >
                            @if($ekstrakurikulers->count() > 4)
                                <div class="p-2.5 border-b border-gray-100 bg-gray-50/70">
                                    <input
                                        type="text"
                                        x-model="search"
                                        placeholder="Cari kegiatan..."
                                        class="w-full px-3 py-1.5 bg-white border border-gray-200 rounded-xl text-xs text-gray-900 focus:ring-sky-500 focus:border-sky-500"
                                    >
                                </div>
                            @endif

                            <div class="p-1.5 max-h-52 overflow-y-auto space-y-0.5">
                                <button
                                    type="button"
                                    @click="selectItem('')"
                                    :class="String(formData.ekskul_id) === '' ? 'bg-sky-50/90 ring-1 ring-sky-500/25' : 'hover:bg-gray-50'"
                                    class="w-full px-3 py-2 rounded-xl flex items-center justify-between text-left transition gap-2"
                                >
                                    <div class="flex items-center space-x-2 min-w-0">
                                        <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-800 shrink-0">Umum</span>
                                        <span class="text-xs font-semibold text-gray-900 truncate">Semua Kegiatan (Umum)</span>
                                    </div>
                                    <svg x-show="String(formData.ekskul_id) === ''" class="w-4 h-4 text-gray-900 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>

                                <template x-for="item in filteredItems" :key="item.id">
                                    <button
                                        type="button"
                                        @click="selectItem(item.id)"
                                        :class="String(formData.ekskul_id) === item.id ? 'bg-sky-50/90 ring-1 ring-sky-500/25' : 'hover:bg-gray-50'"
                                        class="w-full px-3 py-2 rounded-xl flex items-center justify-between text-left transition gap-2"
                                    >
                                        <div class="flex items-center space-x-2 min-w-0">
                                            <span
                                                :class="item.kategori === 'Ekstrakurikuler' ? 'bg-sky-50 text-sky-700' : 'bg-purple-100 text-purple-700'"
                                                class="px-1.5 py-0.5 rounded-md text-[10px] font-bold shrink-0"
                                                x-text="item.kategori === 'Ekstrakurikuler' ? 'Ekskul' : 'Senbud'"
                                            ></span>
                                            <span class="text-xs font-semibold text-gray-900 truncate" x-text="item.nama"></span>
                                        </div>
                                        <svg x-show="String(formData.ekskul_id) === item.id" class="w-4 h-4 text-gray-900 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Level Penting</label>
                        <input type="hidden" name="level" x-model="formData.level">
                        <div class="grid grid-cols-3 gap-2.5">
                            <button
                                type="button"
                                @click="formData.level = 'Biasa'"
                                :class="formData.level === 'Biasa' ? 'border-sky-500 bg-sky-50 text-sky-700 ring-2 ring-sky-200' : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50'"
                                class="px-3 py-2.5 rounded-xl border text-xs font-bold flex items-center justify-center gap-1.5 transition"
                            >
                                <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                                Biasa
                            </button>
                            <button
                                type="button"
                                @click="formData.level = 'Penting'"
                                :class="formData.level === 'Penting' ? 'border-amber-500 bg-amber-50 text-amber-800 ring-2 ring-amber-200' : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50'"
                                class="px-3 py-2.5 rounded-xl border text-xs font-bold flex items-center justify-center gap-1.5 transition"
                            >
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                Penting
                            </button>
                            <button
                                type="button"
                                @click="formData.level = 'Mendesak'"
                                :class="formData.level === 'Mendesak' ? 'border-red-500 bg-red-50 text-red-700 ring-2 ring-red-200' : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50'"
                                class="px-3 py-2.5 rounded-xl border text-xs font-bold flex items-center justify-center gap-1.5 transition"
                            >
                                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                Mendesak
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Isi Pengumuman</label>
                        <textarea
                            name="isi"
                            x-model="formData.isi"
                            required
                            rows="4"
                            placeholder="Tulis detail informasi pengumuman secara jelas..."
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                        ></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100">
                        <button
                            type="button"
                            @click="showModal = false"
                            class="px-4 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-semibold rounded-xl transition"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-5 py-2.5 bg-[#111827] hover:bg-[#1F2937] text-white text-sm font-semibold rounded-xl transition shadow-sm"
                            x-text="isEdit ? 'Simpan Perubahan' : 'Terbitkan Pengumuman'"
                        ></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
