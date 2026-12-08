<x-app-layout>
    <div class="mb-6 sm:mb-8">
        <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold mb-2">
            Monitoring Informasi
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Info Pengumuman</h1>
        <p class="text-xs sm:text-sm text-gray-500 mt-1">
            Daftar pengumuman umum sekolah dan pengumuman masing-masing kegiatan ekstrakurikuler.
        </p>
    </div>

    <div class="space-y-4">
        @forelse($pengumumans as $info)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $info->level === 'Mendesak' ? 'bg-red-100 text-red-700' : ($info->level === 'Penting' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700') }}">
                            {{ $info->level ?? 'Info' }}
                        </span>
                        <span class="text-xs font-semibold text-gray-500">
                            {{ $info->ekstrakurikuler?->nama_ekskul ?? 'Pengumuman Umum Sekolah' }}
                        </span>
                    </div>
                    <span class="text-xs text-gray-400">{{ $info->created_at?->format('d M Y H:i') }}</span>
                </div>
                <h2 class="text-base sm:text-lg font-bold text-gray-900">{{ $info->judul }}</h2>
                @if($info->isi)
                    <p class="text-sm text-gray-600 mt-1.5 whitespace-pre-line">{{ $info->isi }}</p>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 text-center text-sm text-gray-400">
                Belum ada pengumuman yang diterbitkan.
            </div>
        @endforelse
    </div>
</x-app-layout>
