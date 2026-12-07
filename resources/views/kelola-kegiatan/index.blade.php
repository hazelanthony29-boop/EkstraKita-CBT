<x-app-layout>
    <div x-data="{
        showModal: false,
        isEdit: false,
        formAction: '{{ route('kelola-kegiatan.store') }}',
        formData: {
            id: '',
            nama_ekskul: '',
            kategori: 'Ekstrakurikuler',
            pembina_id: '{{ $pembinas->first()->id ?? '' }}',
            lokasi: '',
            hari: 'Senin',
            jam_mulai: '16:15',
            jam_selesai: '17:30',
            deskripsi: '',
            logo: ''
        },
        openCreateModal() {
            this.isEdit = false;
            this.formAction = '{{ route('kelola-kegiatan.store') }}';
            this.formData = {
                id: '',
                nama_ekskul: '',
                kategori: 'Ekstrakurikuler',
                pembina_id: '{{ $pembinas->first()->id ?? '' }}',
                lokasi: '',
                hari: 'Senin',
                jam_mulai: '16:15',
                jam_selesai: '17:30',
                deskripsi: '',
                logo: ''
            };
            this.showModal = true;
        },
        openEditModal(item) {
            this.isEdit = true;
            this.formAction = '/kelola-kegiatan/' + item.id;
            this.formData = { ...item };
            this.showModal = true;
        }
    }">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Kelola Kegiatan</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Tambah, edit, dan hapus kegiatan ekstrakurikuler serta seni &amp; budaya</p>
            </div>

            <button
                type="button"
                @click="openCreateModal()"
                class="inline-flex items-center px-5 py-2.5 bg-[#111827] hover:bg-[#1F2937] text-white text-sm font-semibold rounded-xl transition shadow-sm self-start sm:self-auto"
            >
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Kegiatan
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

        <!-- Filter Chips -->
        <div class="flex space-x-3 mb-6 overflow-x-auto pb-1">
            <a href="{{ route('kelola-kegiatan.index') }}" class="px-5 py-2 rounded-full text-xs sm:text-sm font-semibold whitespace-nowrap transition {{ !$kategori ? 'bg-[#111827] text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                Semua
            </a>
            <a href="{{ route('kelola-kegiatan.index', ['kategori' => 'Ekstrakurikuler']) }}" class="px-5 py-2 rounded-full text-xs sm:text-sm font-semibold whitespace-nowrap transition {{ $kategori === 'Ekstrakurikuler' ? 'bg-[#111827] text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                Ekstrakurikuler
            </a>
            <a href="{{ route('kelola-kegiatan.index', ['kategori' => 'Seni & Budaya']) }}" class="px-5 py-2 rounded-full text-xs sm:text-sm font-semibold whitespace-nowrap transition {{ $kategori === 'Seni & Budaya' ? 'bg-[#111827] text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                Seni &amp; Budaya
            </a>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            @if($kegiatans->count() > 0)
                <!-- Desktop Table -->
                <div class="hidden lg:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/70">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-14">No</th>
                                <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-20">Foto</th>
                                <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Kegiatan</th>
                                <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jadwal</th>
                                <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Lokasi</th>
                                <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Anggota</th>
                                <th class="px-5 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($kegiatans as $index => $ekskul)
                                @php
                                    $itemPayload = [
                                        'id' => $ekskul->id,
                                        'nama_ekskul' => $ekskul->nama_ekskul,
                                        'kategori' => $ekskul->kategori,
                                        'pembina_id' => (string) ($ekskul->pembina_id ?? ''),
                                        'lokasi' => $ekskul->lokasi_display,
                                        'hari' => $ekskul->primary_hari,
                                        'jam_mulai' => $ekskul->primary_jam_mulai,
                                        'jam_selesai' => $ekskul->primary_jam_selesai,
                                        'deskripsi' => $ekskul->deskripsi ?? '',
                                        'logo' => $ekskul->logo ?? '',
                                    ];
                                @endphp
                                <tr class="hover:bg-gray-50/70 transition">
                                    <td class="px-5 py-3.5 text-sm text-gray-500 font-medium">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3.5">
                                        <img src="{{ $ekskul->logo ?: '/images/kegiatan/band.jpg' }}" alt="{{ $ekskul->nama_ekskul }}" class="w-12 h-10 rounded-lg object-cover border border-gray-100">
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <p class="text-sm font-bold text-gray-900">{{ $ekskul->nama_ekskul }}</p>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        @if($ekskul->kategori === 'Ekstrakurikuler')
                                            <span class="inline-block px-2.5 py-1 bg-sky-50 text-sky-700 text-xs font-semibold rounded-md">Ekstrakurikuler</span>
                                        @else
                                            <span class="inline-block px-2.5 py-1 bg-purple-50 text-purple-700 text-xs font-semibold rounded-md">Seni &amp; Budaya</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-sm text-gray-600 whitespace-nowrap">{{ $ekskul->jadwal_summary }}</td>
                                    <td class="px-4 py-3.5 text-sm text-gray-600">{{ $ekskul->lokasi_display }}</td>
                                    <td class="px-4 py-3.5 text-sm text-gray-700 font-medium whitespace-nowrap">{{ $ekskul->pendaftarans_count }} Anggota</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="inline-flex items-center space-x-3">
                                            <button
                                                type="button"
                                                @click="openEditModal(@js($itemPayload))"
                                                class="inline-flex items-center text-xs font-bold text-[#111827] hover:text-[#3B82F6] transition"
                                            >
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                Edit
                                            </button>

                                            <form action="{{ route('kelola-kegiatan.destroy', $ekskul->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kegiatan {{ $ekskul->nama_ekskul }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center text-xs font-bold text-red-500 hover:text-red-700 transition">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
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

                <!-- Mobile / Tablet Card List -->
                <div class="lg:hidden divide-y divide-gray-100">
                    @foreach($kegiatans as $index => $ekskul)
                        @php
                            $itemPayload = [
                                'id' => $ekskul->id,
                                'nama_ekskul' => $ekskul->nama_ekskul,
                                'kategori' => $ekskul->kategori,
                                'pembina_id' => (string) ($ekskul->pembina_id ?? ''),
                                'lokasi' => $ekskul->lokasi_display,
                                'hari' => $ekskul->primary_hari,
                                'jam_mulai' => $ekskul->primary_jam_mulai,
                                'jam_selesai' => $ekskul->primary_jam_selesai,
                                'deskripsi' => $ekskul->deskripsi ?? '',
                                'logo' => $ekskul->logo ?? '',
                            ];
                        @endphp
                        <div class="p-4 space-y-3">
                            <div class="flex items-start gap-3">
                                <img src="{{ $ekskul->logo ?: '/images/kegiatan/band.jpg' }}" alt="{{ $ekskul->nama_ekskul }}" class="w-16 h-14 rounded-xl object-cover shrink-0 border border-gray-100">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-sm font-bold text-gray-900 truncate">{{ $ekskul->nama_ekskul }}</p>
                                        <span class="text-xs font-semibold text-gray-400">#{{ $index + 1 }}</span>
                                    </div>
                                    <div class="mt-1">
                                        @if($ekskul->kategori === 'Ekstrakurikuler')
                                            <span class="inline-block px-2 py-0.5 bg-sky-50 text-sky-700 text-[10px] font-bold rounded">Ekstrakurikuler</span>
                                        @else
                                            <span class="inline-block px-2 py-0.5 bg-purple-50 text-purple-700 text-[10px] font-bold rounded">Seni &amp; Budaya</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1.5">{{ $ekskul->jadwal_summary }} • {{ $ekskul->lokasi_display }}</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-gray-50">
                                <span class="text-xs font-semibold text-gray-600">{{ $ekskul->pendaftarans_count }} Anggota</span>
                                <div class="flex items-center space-x-3">
                                    <button type="button" @click="openEditModal(@js($itemPayload))" class="text-xs font-bold text-[#111827] hover:text-[#3B82F6] hover:underline">Edit</button>
                                    <form action="{{ route('kelola-kegiatan.destroy', $ekskul->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kegiatan {{ $ekskul->nama_ekskul }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-red-500 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-12 text-center">
                    <p class="text-sm font-bold text-gray-700">Belum ada kegiatan pada kategori ini.</p>
                    <p class="text-xs text-gray-400 mt-1">Klik tombol "+ Tambah Kegiatan" di atas untuk menambahkan kegiatan baru.</p>
                </div>
            @endif
        </div>

        <!-- Modal Tambah / Edit Kegiatan -->
        <div
            x-show="showModal"
            x-cloak
            class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
        >
            <!-- Backdrop -->
            <div x-show="showModal" x-transition.opacity @click="showModal = false" class="fixed inset-0 bg-gray-900/50 backdrop-blur-[1px]"></div>

            <!-- Modal Box -->
            <div
                x-show="showModal"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative bg-white rounded-3xl shadow-2xl border border-gray-100 w-full max-w-2xl p-6 sm:p-8 z-10 max-h-[90vh] overflow-y-auto"
            >
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100">
                    <div>
                        <h3 class="text-xl font-extrabold text-gray-900" x-text="isEdit ? 'Edit Kegiatan' : 'Tambah Kegiatan Baru'"></h3>
                        <p class="text-xs text-gray-500 mt-0.5">Lengkapi detail kegiatan ekstrakurikuler atau seni &amp; budaya</p>
                    </div>
                    <button type="button" @click="showModal = false" class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form :action="formAction" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Kegiatan</label>
                            <input type="text" name="nama_ekskul" x-model="formData.nama_ekskul" required placeholder="Contoh: Futsal" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#3B82F6] focus:border-[#3B82F6]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Kategori</label>
                            <select name="kategori" x-model="formData.kategori" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#3B82F6] focus:border-[#3B82F6]">
                                <option value="Ekstrakurikuler">Ekstrakurikuler</option>
                                <option value="Seni & Budaya">Seni &amp; Budaya</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Lokasi / Ruangan</label>
                            <input type="text" name="lokasi" x-model="formData.lokasi" required placeholder="Contoh: Lapangan Futsal" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#3B82F6] focus:border-[#3B82F6]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Pembina / Guru</label>
                            <select name="pembina_id" x-model="formData.pembina_id" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#3B82F6] focus:border-[#3B82F6]">
                                @foreach($pembinas as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->role }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Hari Latihan</label>
                            <select name="hari" x-model="formData.hari" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#3B82F6] focus:border-[#3B82F6]">
                                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $h)
                                    <option value="{{ $h }}">{{ $h }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Jam Mulai</label>
                            <input type="time" name="jam_mulai" x-model="formData.jam_mulai" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#3B82F6] focus:border-[#3B82F6]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Jam Selesai</label>
                            <input type="time" name="jam_selesai" x-model="formData.jam_selesai" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#3B82F6] focus:border-[#3B82F6]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Foto Kegiatan (Opsional)</label>
                        <div class="flex items-center gap-4">
                            <template x-if="formData.logo">
                                <img :src="formData.logo" alt="Preview" class="w-16 h-12 rounded-xl object-cover border border-gray-200 shrink-0">
                            </template>
                            <input type="file" name="foto" accept="image/*" class="block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-sky-50 file:text-[#111827] hover:file:bg-sky-100 cursor-pointer">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Deskripsi Kegiatan</label>
                        <textarea name="deskripsi" x-model="formData.deskripsi" rows="3" placeholder="Jelaskan secara singkat tujuan dan aktivitas kegiatan ini..." class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#3B82F6] focus:border-[#3B82F6]"></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" @click="showModal = false" class="px-5 py-2.5 rounded-xl border border-gray-200 text-sm font-bold text-gray-600 hover:bg-gray-50 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#111827] hover:bg-[#1F2937] text-white text-sm font-bold transition shadow-sm">
                            <span x-text="isEdit ? 'Simpan Perubahan' : 'Simpan Kegiatan'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
