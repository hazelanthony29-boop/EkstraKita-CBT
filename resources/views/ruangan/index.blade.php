<x-app-layout>
    <div x-data="{
        showModal: false,
        isEdit: false,
        formAction: '{{ route('ruangan.store') }}',
        formData: {
            id: '',
            nama_ruangan: '',
            kode_ruangan: '',
            lokasi: ''
        },
        openCreateModal() {
            this.isEdit = false;
            this.formAction = '{{ route('ruangan.store') }}';
            this.formData = {
                id: '',
                nama_ruangan: '',
                kode_ruangan: '',
                lokasi: ''
            };
            this.showModal = true;
        },
        openEditModal(item) {
            this.isEdit = true;
            this.formAction = '/ruangan/' + item.id;
            this.formData = {
                id: item.id,
                nama_ruangan: item.nama_ruangan ?? '',
                kode_ruangan: item.kode_ruangan ?? '',
                lokasi: item.lokasi ?? ''
            };
            this.showModal = true;
        }
    }">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Data Ruangan</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Kelola data master ruangan kegiatan sekolah</p>
            </div>

            <button
                type="button"
                @click="openCreateModal()"
                class="inline-flex items-center px-5 py-2.5 bg-[#111827] hover:bg-[#1F2937] text-white text-sm font-semibold rounded-xl transition shadow-sm self-start sm:self-auto"
            >
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Ruangan
            </button>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
                {{ session('success') }}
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

        <!-- Search & Sort Bar -->
        <form method="GET" action="{{ route('ruangan.index') }}" class="flex flex-col sm:flex-row gap-3 mb-6">
            <div class="relative flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama ruangan, kode, atau lokasi..."
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                >
                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <input type="hidden" name="sort" value="{{ $sort }}">

            <div class="flex items-center gap-2">
                <button
                    type="submit"
                    class="px-4 py-2.5 bg-[#111827] hover:bg-[#1F2937] text-white text-sm font-semibold rounded-xl transition"
                >
                    Cari
                </button>

                @if($search !== '')
                    <a
                        href="{{ route('ruangan.index', ['sort' => $sort]) }}"
                        class="px-4 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-semibold rounded-xl transition"
                    >
                        Reset
                    </a>
                @endif

                <a
                    href="{{ route('ruangan.index', ['search' => $search, 'sort' => $sort === 'asc' ? 'desc' : 'asc']) }}"
                    class="inline-flex items-center px-4 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-semibold rounded-xl transition"
                    title="Urutkan Nama Ruangan"
                >
                    <svg class="w-4 h-4 mr-1.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12" />
                    </svg>
                    {{ $sort === 'asc' ? 'A-Z' : 'Z-A' }}
                </a>
            </div>
        </form>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            @if($ruangans->count() > 0)
                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/70">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-16">No</th>
                                <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-40">Kode Ruangan</th>
                                <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Ruangan</th>
                                <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Lokasi / Keterangan</th>
                                <th class="px-5 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider w-44">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @foreach($ruangans as $index => $ruangan)
                                <tr class="hover:bg-sky-50/30 transition">
                                    <td class="px-5 py-4 text-sm font-semibold text-gray-500">{{ $index + 1 }}</td>
                                    <td class="px-4 py-4">
                                        @if($ruangan->kode_ruangan)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-sky-50 text-sky-700 border border-sky-100">
                                                {{ $ruangan->kode_ruangan }}
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-sm font-bold text-gray-900">{{ $ruangan->nama_ruangan }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $ruangan->lokasi ?: '-' }}</td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <button
                                                type="button"
                                                @click="openEditModal({{ Js::from([
                                                    'id' => $ruangan->id,
                                                    'nama_ruangan' => $ruangan->nama_ruangan,
                                                    'kode_ruangan' => $ruangan->kode_ruangan,
                                                    'lokasi' => $ruangan->lokasi,
                                                ]) }})"
                                                class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition"
                                            >
                                                Edit
                                            </button>

                                            <form
                                                method="POST"
                                                action="{{ route('ruangan.destroy', $ruangan->id) }}"
                                                onsubmit="return confirm('Yakin ingin menghapus ruangan {{ addslashes($ruangan->nama_ruangan) }}?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition"
                                                >
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card List -->
                <div class="md:hidden divide-y divide-gray-100">
                    @foreach($ruangans as $index => $ruangan)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold text-gray-400">#{{ $index + 1 }}</p>
                                    <h3 class="text-sm font-bold text-gray-900">{{ $ruangan->nama_ruangan }}</h3>
                                </div>
                                @if($ruangan->kode_ruangan)
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-100 shrink-0">
                                        {{ $ruangan->kode_ruangan }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-600">{{ $ruangan->lokasi ?: 'Lokasi belum diisi' }}</p>
                            <div class="flex items-center gap-2 pt-1">
                                <button
                                    type="button"
                                    @click="openEditModal({{ Js::from([
                                        'id' => $ruangan->id,
                                        'nama_ruangan' => $ruangan->nama_ruangan,
                                        'kode_ruangan' => $ruangan->kode_ruangan,
                                        'lokasi' => $ruangan->lokasi,
                                    ]) }})"
                                    class="px-3 py-1.5 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition"
                                >
                                    Edit
                                </button>
                                <form
                                    method="POST"
                                    action="{{ route('ruangan.destroy', $ruangan->id) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus ruangan {{ addslashes($ruangan->nama_ruangan) }}?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="px-3 py-1.5 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-12 text-center">
                    <p class="text-sm font-semibold text-gray-500">
                        {{ $search !== '' ? 'Tidak ada ruangan yang cocok dengan pencarian "' . $search . '".' : 'Belum ada data ruangan.' }}
                    </p>
                </div>
            @endif
        </div>

        <!-- Modal Create / Edit -->
        <div
            x-show="showModal"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs"
            @keydown.escape.window="showModal = false"
        >
            <div
                @click.away="showModal = false"
                class="bg-white rounded-2xl shadow-xl border border-gray-100 w-full max-w-md overflow-hidden"
            >
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-lg font-extrabold text-gray-900" x-text="isEdit ? 'Edit Ruangan' : 'Tambah Ruangan'"></h2>
                    <button type="button" @click="showModal = false" class="text-gray-400 hover:text-gray-600">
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
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Ruangan <span class="text-red-500">*</span></label>
                        <input
                            type="text"
                            name="nama_ruangan"
                            x-model="formData.nama_ruangan"
                            required
                            maxlength="100"
                            placeholder="Contoh: Ruang Teater 402"
                            class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Kode Ruangan</label>
                        <input
                            type="text"
                            name="kode_ruangan"
                            x-model="formData.kode_ruangan"
                            maxlength="50"
                            placeholder="Contoh: TTR-402"
                            class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Lokasi / Keterangan</label>
                        <input
                            type="text"
                            name="lokasi"
                            x-model="formData.lokasi"
                            maxlength="255"
                            placeholder="Contoh: Gedung Utama Lantai 4"
                            class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                        >
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button
                            type="button"
                            @click="showModal = false"
                            class="px-4 py-2.5 text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-5 py-2.5 text-sm font-semibold text-white bg-[#111827] hover:bg-[#1F2937] rounded-xl transition"
                            x-text="isEdit ? 'Simpan Perubahan' : 'Simpan'"
                        ></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
