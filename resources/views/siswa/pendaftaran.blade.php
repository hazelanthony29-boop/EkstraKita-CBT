<x-app-layout>
    <div class="max-w-4xl mx-auto py-4 sm:py-8">
        <!-- Header Section -->
        <div class="mb-6 sm:mb-10 text-left">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-1.5 sm:mb-2">Formulir Pendaftaran</h1>
            <p class="text-xs sm:text-sm text-gray-500">Isi berkas pendaftaran kegiatan pilihanmu dengan benar</p>
        </div>

        <!-- Success or Error Messages -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 shadow-sm text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 shadow-sm text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card Section -->
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-gray-100 shadow-[0_4px_20px_rgb(0,0,0,0.03)] px-5 py-7 sm:px-10 sm:py-10 md:px-16 md:py-12">
            
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Pendaftaran Kegiatan</h2>
                <p class="text-sm text-gray-500">Aplikasi pendaftaran siswa EkstraKita (1 Ekstrakurikuler &amp; 1 Seni &amp; Budaya)</p>
            </div>

            <!-- Status Kuota Pendaftaran Siswa -->
            @php
                $hasEkskul = isset($registeredCategories['Ekstrakurikuler']);
                $hasSeni = isset($registeredCategories['Seni & Budaya']);
                $isComplete = $hasEkskul && $hasSeni;
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-8">
                <div class="p-3.5 rounded-xl border {{ $hasEkskul ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200' }}">
                    <p class="text-[11px] font-bold uppercase tracking-wider {{ $hasEkskul ? 'text-green-700' : 'text-gray-400' }}">Ekstrakurikuler (Maks. 1)</p>
                    <p class="text-sm font-bold mt-0.5 {{ $hasEkskul ? 'text-green-900' : 'text-gray-600' }}">
                        {{ $hasEkskul ? '✓ ' . $registeredCategories['Ekstrakurikuler']['nama'] . ' (' . $registeredCategories['Ekstrakurikuler']['status'] . ')' : 'Belum mendaftar' }}
                    </p>
                </div>
                <div class="p-3.5 rounded-xl border {{ $hasSeni ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200' }}">
                    <p class="text-[11px] font-bold uppercase tracking-wider {{ $hasSeni ? 'text-green-700' : 'text-gray-400' }}">Seni &amp; Budaya (Maks. 1)</p>
                    <p class="text-sm font-bold mt-0.5 {{ $hasSeni ? 'text-green-900' : 'text-gray-600' }}">
                        {{ $hasSeni ? '✓ ' . $registeredCategories['Seni & Budaya']['nama'] . ' (' . $registeredCategories['Seni & Budaya']['status'] . ')' : 'Belum mendaftar' }}
                    </p>
                </div>
            </div>

            @if($isComplete)
                <div class="bg-blue-50 border border-blue-200 text-[#111827] px-4 py-3.5 rounded-xl mb-6 text-sm font-medium">
                    Kamu sudah melengkapi pendaftaran 1 Ekstrakurikuler dan 1 Seni &amp; Budaya. Tidak dapat menambah kegiatan lagi.
                </div>
            @endif

            @php
                $parsedKelas = old('kelas', $user->kelas ?? '');
                $parsedJurusan = old('jurusan', '');
                $parsedNomor = old('nomor_rombel', '');
                if (!$parsedJurusan && !$parsedNomor && $user->rombel && preg_match('/^(KLN|MPLB|HTL|PMN|TJKT|PPLG|DKV)\s+(X|XI|XII)-([1-4])$/', $user->rombel, $m)) {
                    $parsedJurusan = $m[1];
                    $parsedKelas = $parsedKelas ?: $m[2];
                    $parsedNomor = $m[3];
                }

                $jurusanList = [
                    'KLN' => 'Kuliner',
                    'MPLB' => 'Manajemen Perkantoran & Layanan Bisnis',
                    'HTL' => 'Perhotelan',
                    'PMN' => 'Pemasaran',
                    'TJKT' => 'Teknik Jaringan Komputer & Telekomunikasi',
                    'PPLG' => 'Pengembangan Perangkat Lunak & Gim',
                    'DKV' => 'Desain Komunikasi Visual',
                ];

                $ekskulOptions = $ekskuls->map(function ($ekskul) use ($registeredCategories, $rejectedKegiatanKeys, $registeredDays) {
                    $categoryTaken = isset($registeredCategories[$ekskul->kategori]);
                    $wasRejected = in_array($ekskul->kegiatan_key, $rejectedKegiatanKeys ?? [], true);
                    $ekskulDays = $ekskul->jadwals->pluck('hari')->unique()->values()->toArray();
                    $conflictDays = array_values(array_intersect($ekskulDays, array_keys($registeredDays)));
                    $hasDayConflict = !$categoryTaken && !$wasRejected && !empty($conflictDays);
                    $isDisabled = $categoryTaken || $wasRejected || $hasDayConflict;

                    $reason = '';
                    if ($wasRejected) {
                        $reason = 'Pernah ditolak pembina';
                    } elseif ($categoryTaken) {
                        $reason = 'Kategori sudah dipilih';
                    } elseif ($hasDayConflict) {
                        $reason = 'Bentrok hari ' . implode(', ', $conflictDays) . ' (' . $registeredDays[$conflictDays[0]] . ')';
                    }

                    return [
                        'id' => (string) $ekskul->kegiatan_key,
                        'nama' => $ekskul->nama_ekskul,
                        'kategori' => $ekskul->kategori,
                        'days' => !empty($ekskulDays) ? implode(' & ', $ekskulDays) : 'Jadwal belum diatur',
                        'disabled' => $isDisabled,
                        'reason' => $reason,
                    ];
                })->values();

                $requestedEkskulId = (string) old('kegiatan_key', old('ekskul_id', request('kegiatan_key', request('ekskul_id', ''))));
                if ($requestedEkskulId !== '' && ctype_digit($requestedEkskulId)) {
                    $requestedEkskulId = 'ekskul:' . $requestedEkskulId;
                }
                $preselectedValid = $ekskulOptions->first(fn ($opt) => $opt['id'] === $requestedEkskulId && !$opt['disabled']);
                $initialEkskulId = $preselectedValid ? $preselectedValid['id'] : '';
            @endphp

            <form
                action="{{ route('siswa.pendaftaran.store') }}"
                method="POST"
                x-data="{
                    kelas: @js($parsedKelas),
                    jurusan: @js($parsedJurusan),
                    nomor: @js($parsedNomor),
                    ekskulId: @js($initialEkskulId),
                    openKelas: false,
                    openJurusan: false,
                    openNomor: false,
                    openEkskul: false,
                    ekskulSearch: '',
                    clientError: '',
                    jurusanMap: @js($jurusanList),
                    ekskuls: @js($ekskulOptions),
                    get selectedEkskul() {
                        return this.ekskuls.find(e => e.id === this.ekskulId) || null;
                    },
                    get filteredEkskuls() {
                        const q = this.ekskulSearch.toLowerCase().trim();
                        if (!q) return this.ekskuls;
                        return this.ekskuls.filter(e =>
                            e.nama.toLowerCase().includes(q) ||
                            e.kategori.toLowerCase().includes(q) ||
                            e.days.toLowerCase().includes(q)
                        );
                    },
                    validateBeforeSubmit(e) {
                        if (!this.kelas) {
                            this.clientError = 'Silakan pilih Kelas terlebih dahulu.';
                            this.openKelas = true;
                            e.preventDefault();
                            return;
                        }
                        if (!this.jurusan) {
                            this.clientError = 'Silakan pilih Jurusan Rombel terlebih dahulu.';
                            this.openJurusan = true;
                            e.preventDefault();
                            return;
                        }
                        if (!this.nomor) {
                            this.clientError = 'Silakan pilih Nomor Rombel terlebih dahulu.';
                            this.openNomor = true;
                            e.preventDefault();
                            return;
                        }
                        if (!this.ekskulId) {
                            this.clientError = 'Silakan pilih Kegiatan yang ingin didaftarkan.';
                            this.openEkskul = true;
                            e.preventDefault();
                            return;
                        }
                        this.clientError = '';
                    }
                }"
                @submit="validateBeforeSubmit($event)"
            >
                @csrf

                <!-- Client Validation Banner -->
                <div x-show="clientError" x-cloak x-transition class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl mb-6 text-sm font-medium flex items-center justify-between">
                    <span x-text="clientError"></span>
                    <button type="button" @click="clientError = ''" class="text-amber-600 hover:text-amber-900 font-bold ml-3">&times;</button>
                </div>

                <!-- Nama Lengkap -->
                <div class="mb-6">
                    <label for="name" class="block text-sm font-bold text-gray-900 mb-2">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required placeholder="Masukkan nama lengkap" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:ring-2 focus:ring-[#3B82F6]/20 focus:border-[#3B82F6] transition">
                </div>

                <!-- NIS Siswa -->
                <div class="mb-6">
                    <label for="nip_nis" class="block text-sm font-bold text-gray-900 mb-2">NIS Siswa</label>
                    <input type="text" id="nip_nis" name="nip_nis" value="{{ old('nip_nis', $user->nip_nis) }}" required placeholder="Masukkan NIS siswa" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:ring-2 focus:ring-[#3B82F6]/20 focus:border-[#3B82F6] transition">
                </div>

                <!-- Kelas -->
                <div class="mb-6" @click.outside="openKelas = false">
                    <label class="block text-sm font-bold text-gray-900 mb-2">Kelas</label>
                    <input type="hidden" name="kelas" :value="kelas">

                    <div class="relative">
                        <button
                            type="button"
                            @click="openKelas = !openKelas; openJurusan = false; openNomor = false; openEkskul = false"
                            :class="openKelas ? 'border-[#3B82F6] ring-2 ring-[#3B82F6]/15' : 'border-gray-200 hover:border-gray-300'"
                            class="w-full px-4 py-3 bg-white border rounded-xl text-left flex items-center justify-between transition shadow-sm"
                        >
                            <div class="flex items-center space-x-3">
                                <span class="w-8 h-8 rounded-lg bg-sky-50 text-[#0F172A] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                    </svg>
                                </span>
                                <span class="text-sm font-semibold" :class="kelas ? 'text-gray-900' : 'text-gray-400 font-normal'" x-text="kelas ? 'Kelas ' + kelas : 'Pilih tingkat kelas...'"></span>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="openKelas ? 'rotate-180 text-[#111827]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Panel -->
                        <div
                            x-show="openKelas"
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
                            class="absolute z-30 mt-2 w-full bg-white rounded-2xl border border-gray-100 shadow-xl p-2 space-y-1"
                        >
                            @foreach(['X' => 'Tingkat 10 (Kelas X)', 'XI' => 'Tingkat 11 (Kelas XI)', 'XII' => 'Tingkat 12 (Kelas XII)'] as $val => $label)
                                <button
                                    type="button"
                                    @click="kelas = '{{ $val }}'; openKelas = false; clientError = ''"
                                    :class="kelas === '{{ $val }}' ? 'bg-sky-50 text-[#0F172A]' : 'text-gray-700 hover:bg-gray-50'"
                                    class="w-full px-3.5 py-2.5 rounded-xl flex items-center justify-between text-left transition"
                                >
                                    <div class="flex items-center space-x-3">
                                        <span :class="kelas === '{{ $val }}' ? 'bg-[#111827] text-white' : 'bg-gray-100 text-gray-600'" class="w-8 h-8 rounded-lg text-xs font-extrabold flex items-center justify-center transition">
                                            {{ $val }}
                                        </span>
                                        <span class="text-sm font-semibold">{{ $label }}</span>
                                    </div>
                                    <svg x-show="kelas === '{{ $val }}'" class="w-4 h-4 text-[#111827]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Rombel (Jurusan + Nomor Rombel) -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-900 mb-2">Rombel</label>
                    <input type="hidden" name="jurusan" :value="jurusan">
                    <input type="hidden" name="nomor_rombel" :value="nomor">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <!-- Bagian 1: Jurusan -->
                        <div class="relative" @click.outside="openJurusan = false">
                            <button
                                type="button"
                                @click="openJurusan = !openJurusan; openKelas = false; openNomor = false; openEkskul = false"
                                :class="openJurusan ? 'border-[#3B82F6] ring-2 ring-[#3B82F6]/15' : 'border-gray-200 hover:border-gray-300'"
                                class="w-full px-4 py-3 bg-white border rounded-xl text-left flex items-center justify-between transition shadow-sm"
                            >
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <span x-show="jurusan" x-cloak class="px-2 py-0.5 rounded-md bg-[#111827] text-white text-xs font-extrabold shrink-0" x-text="jurusan"></span>
                                    <span class="text-sm truncate" :class="jurusan ? 'font-semibold text-gray-900' : 'text-gray-400'" x-text="jurusan ? jurusanMap[jurusan] : 'Pilih Jurusan...'"></span>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 shrink-0 ml-2 transition-transform duration-200" :class="openJurusan ? 'rotate-180 text-[#111827]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Jurusan Dropdown Panel -->
                            <div
                                x-show="openJurusan"
                                x-cloak
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
                                class="absolute z-30 mt-2 w-full sm:w-80 bg-white rounded-2xl border border-gray-100 shadow-xl p-2 max-h-72 overflow-y-auto space-y-1"
                            >
                                @foreach($jurusanList as $kode => $ket)
                                    <button
                                        type="button"
                                        @click="jurusan = '{{ $kode }}'; openJurusan = false; clientError = ''"
                                        :class="jurusan === '{{ $kode }}' ? 'bg-sky-50 text-[#0F172A]' : 'text-gray-700 hover:bg-gray-50'"
                                        class="w-full px-3 py-2.5 rounded-xl flex items-center justify-between text-left transition"
                                    >
                                        <div class="flex items-center space-x-3 min-w-0">
                                            <span :class="jurusan === '{{ $kode }}' ? 'bg-[#111827] text-white' : 'bg-gray-100 text-gray-700'" class="px-2.5 py-1 rounded-lg text-xs font-extrabold shrink-0 transition">
                                                {{ $kode }}
                                            </span>
                                            <span class="text-xs font-medium truncate">{{ $ket }}</span>
                                        </div>
                                        <svg x-show="jurusan === '{{ $kode }}'" class="w-4 h-4 text-[#111827] shrink-0 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Bagian 2: Nomor Rombel -->
                        <div class="relative" x-show="jurusan !== ''" x-transition @click.outside="openNomor = false">
                            <button
                                type="button"
                                @click="openNomor = !openNomor; openKelas = false; openJurusan = false; openEkskul = false"
                                :class="openNomor ? 'border-[#3B82F6] ring-2 ring-[#3B82F6]/15' : 'border-gray-200 hover:border-gray-300'"
                                class="w-full px-4 py-3 bg-white border rounded-xl text-left flex items-center justify-between transition shadow-sm"
                            >
                                <span class="text-sm truncate" :class="nomor ? 'font-semibold text-gray-900' : 'text-gray-400'" x-text="nomor ? (jurusan + (kelas ? ' ' + kelas : '') + '-' + nomor) : 'Pilih Nomor Rombel...'"></span>
                                <svg class="w-4 h-4 text-gray-400 shrink-0 ml-2 transition-transform duration-200" :class="openNomor ? 'rotate-180 text-[#111827]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Nomor Rombel Dropdown Panel -->
                            <div
                                x-show="openNomor"
                                x-cloak
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
                                class="absolute z-30 mt-2 w-full bg-white rounded-2xl border border-gray-100 shadow-xl p-2 space-y-1"
                            >
                                @foreach([1, 2, 3, 4] as $no)
                                    <button
                                        type="button"
                                        @click="nomor = '{{ $no }}'; openNomor = false; clientError = ''"
                                        :class="nomor === '{{ $no }}' ? 'bg-sky-50 text-[#0F172A]' : 'text-gray-700 hover:bg-gray-50'"
                                        class="w-full px-3.5 py-2.5 rounded-xl flex items-center justify-between text-left transition"
                                    >
                                        <span class="text-sm font-semibold" x-text="jurusan + (kelas ? ' ' + kelas : '') + '-{{ $no }}'"></span>
                                        <svg x-show="nomor === '{{ $no }}'" class="w-4 h-4 text-[#111827]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Placeholder saat jurusan belum dipilih -->
                        <div x-show="jurusan === ''" class="px-4 py-3 bg-gray-50 border border-dashed border-gray-200 rounded-xl text-sm text-gray-400 flex items-center">
                            Pilih jurusan terlebih dahulu
                        </div>
                    </div>

                    <div x-show="kelas && jurusan && nomor" x-cloak x-transition class="mt-2.5 inline-flex items-center px-3 py-1 rounded-full bg-sky-50 text-[#0F172A] text-xs font-bold">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        Rombel terpilih: <span class="ml-1" x-text="jurusan + ' ' + kelas + '-' + nomor"></span>
                    </div>
                </div>

                <!-- Kegiatan yang Dipilih (Searchable Custom Dropdown) -->
                <div class="mb-8" @click.outside="openEkskul = false">
                    <label class="block text-sm font-bold text-gray-900 mb-2">Kegiatan yang Dipilih</label>
                    <input type="hidden" name="kegiatan_key" :value="ekskulId">

                    <div class="relative">
                        <button
                            type="button"
                            {{ $isComplete ? 'disabled' : '' }}
                            @click="openEkskul = !openEkskul; openKelas = false; openJurusan = false; openNomor = false"
                            :class="openEkskul ? 'border-[#3B82F6] ring-2 ring-[#3B82F6]/15' : 'border-gray-200 hover:border-gray-300'"
                            class="w-full px-4 py-3 bg-white border rounded-xl text-left flex items-center justify-between transition shadow-sm disabled:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-75"
                        >
                            <div class="flex items-center space-x-2.5 min-w-0">
                                <template x-if="selectedEkskul">
                                    <div class="flex items-center space-x-2.5 min-w-0">
                                        <span
                                            :class="selectedEkskul.kategori === 'Ekstrakurikuler' ? 'bg-sky-50 text-[#0F172A]' : 'bg-purple-50 text-purple-700'"
                                            class="px-2.5 py-0.5 rounded-md text-[11px] font-bold shrink-0"
                                            x-text="selectedEkskul.kategori"
                                        ></span>
                                        <span class="text-sm font-semibold text-gray-900 truncate" x-text="selectedEkskul.nama"></span>
                                        <span class="hidden sm:inline text-xs text-gray-400 shrink-0" x-text="'(' + selectedEkskul.days + ')'"></span>
                                    </div>
                                </template>
                                <template x-if="!selectedEkskul">
                                    <span class="text-sm text-gray-400">Pilih Kegiatan Ekstrakurikuler atau Seni &amp; Budaya...</span>
                                </template>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 ml-2 transition-transform duration-200" :class="openEkskul ? 'rotate-180 text-[#111827]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Searchable Dropdown Panel -->
                        <div
                            x-show="openEkskul"
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
                            class="absolute z-30 mt-2 w-full bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden"
                        >
                            <!-- Search inside dropdown -->
                            <div class="p-2.5 border-b border-gray-100 bg-gray-50/70">
                                <div class="relative">
                                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    <input
                                        type="text"
                                        x-model="ekskulSearch"
                                        placeholder="Cari kegiatan atau hari..."
                                        class="w-full pl-9 pr-3 py-2 bg-white border border-gray-200 rounded-xl text-xs text-gray-900 focus:ring-[#3B82F6] focus:border-[#3B82F6]"
                                    >
                                </div>
                            </div>

                            <!-- Options List -->
                            <div class="p-2 max-h-72 overflow-y-auto space-y-1">
                                <template x-for="item in filteredEkskuls" :key="item.id">
                                    <button
                                        type="button"
                                        :disabled="item.disabled"
                                        @click="if(!item.disabled) { ekskulId = item.id; openEkskul = false; clientError = ''; }"
                                        :class="{
                                            'bg-sky-50/80 ring-1 ring-[#3B82F6]/25': ekskulId === item.id,
                                            'hover:bg-gray-50 cursor-pointer': !item.disabled && ekskulId !== item.id,
                                            'opacity-50 cursor-not-allowed bg-gray-50/50': item.disabled
                                        }"
                                        class="w-full px-3.5 py-2.5 rounded-xl flex items-center justify-between text-left transition gap-3"
                                    >
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span
                                                    :class="item.kategori === 'Ekstrakurikuler' ? 'bg-sky-50 text-sky-700' : 'bg-purple-100 text-purple-700'"
                                                    class="px-2 py-0.5 rounded-md text-[10px] font-bold shrink-0"
                                                    x-text="item.kategori"
                                                ></span>
                                                <span class="text-sm font-bold text-gray-900" x-text="item.nama"></span>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-1">
                                                <span class="text-[11px] text-gray-500" x-text="item.days"></span>
                                                <template x-if="item.reason">
                                                    <span class="text-[11px] font-semibold text-amber-700" x-text="'• ' + item.reason"></span>
                                                </template>
                                            </div>
                                        </div>

                                        <svg x-show="ekskulId === item.id" class="w-4 h-4 text-[#111827] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                </template>

                                <div x-show="filteredEkskuls.length === 0" class="py-6 text-center text-xs text-gray-400">
                                    Kegiatan tidak ditemukan.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Checkbox Persetujuan -->
                <div class="flex items-start mb-8">
                    <div class="flex items-center h-5">
                        <input id="persetujuan" name="persetujuan" type="checkbox" required class="w-5 h-5 bg-white border-gray-300 rounded text-[#111827] focus:ring-[#3B82F6] cursor-pointer">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="persetujuan" class="font-medium text-gray-500 cursor-pointer">Saya menyetujui jadwal yang ditentukan &amp; berkomitmen untuk aktif menghadiri sesi kegiatan berkala.</label>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex flex-col space-y-3">
                    <button type="submit" {{ $isComplete ? 'disabled' : '' }} class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-[#111827] hover:bg-[#1F2937] transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#3B82F6] disabled:opacity-50 disabled:cursor-not-allowed">
                        Konfirmasi Pendaftaran
                    </button>
                    <a href="{{ route('siswa.explore') }}" class="w-full flex justify-center items-center py-3.5 px-4 border border-gray-200 rounded-xl shadow-sm text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 transition focus:outline-none">
                        Batalkan
                    </a>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
