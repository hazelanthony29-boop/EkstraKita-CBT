<x-app-layout>
    <div class="mb-6 sm:mb-8">
        <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold mb-2">
            Monitoring Operasional
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Action Center Sekolah</h1>
        <p class="text-xs sm:text-sm text-gray-500 mt-1">
            Deteksi otomatis bentrok jadwal/ruangan, kelengkapan data kegiatan, dan antrean persetujuan.
        </p>
    </div>

    @php
        $totalTemuan = $scheduleConflicts->count() + $ekskulTanpaPembina->count() + $ekskulTanpaJadwal->count() + $antreanMenumpuk->count();
    @endphp

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
            <h2 class="text-lg font-bold text-gray-900">Status Temuan Saat Ini</h2>
            @if($totalTemuan > 0)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 self-start sm:self-auto">
                    {{ $totalTemuan }} item perlu perhatian
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 self-start sm:self-auto">
                    Semua Operasional Aman
                </span>
            @endif
        </div>

        @if($totalTemuan === 0)
            <div class="rounded-xl bg-emerald-50/60 border border-emerald-100 p-4 text-sm text-emerald-800 flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Tidak ditemukan bentrok ruangan/jadwal, semua kegiatan sudah memiliki pembina & jadwal, dan tidak ada antrean pendaftaran tertunda.
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                @if($scheduleConflicts->isNotEmpty())
                    <div class="rounded-xl border border-red-200 bg-red-50/50 p-4">
                        <div class="mb-2.5">
                            <span class="text-xs font-bold uppercase tracking-wider text-red-700">Bentrok Jadwal & Ruangan ({{ $scheduleConflicts->count() }})</span>
                        </div>
                        <ul class="space-y-2 text-xs text-red-900">
                            @foreach($scheduleConflicts as $conflict)
                                <li class="bg-white/80 rounded-lg px-3 py-2 border border-red-100">
                                    <span class="font-bold">{{ $conflict['ruangan'] }}</span> ({{ $conflict['hari'] }}):
                                    <span class="font-semibold">{{ $conflict['ekskul_a'] }}</span> ({{ $conflict['jam_a'] }})
                                    bentrok dengan
                                    <span class="font-semibold">{{ $conflict['ekskul_b'] }}</span> ({{ $conflict['jam_b'] }})
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($ekskulTanpaPembina->isNotEmpty())
                    <div class="rounded-xl border border-amber-200 bg-amber-50/50 p-4">
                        <div class="mb-2.5">
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Ekskul Belum Ada Pembina ({{ $ekskulTanpaPembina->count() }})</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($ekskulTanpaPembina as $ekskul)
                                <span class="px-2.5 py-1 rounded-lg bg-white border border-amber-200 text-xs font-medium text-amber-900">
                                    {{ $ekskul->nama_ekskul }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($ekskulTanpaJadwal->isNotEmpty())
                    <div class="rounded-xl border border-amber-200 bg-amber-50/50 p-4">
                        <div class="mb-2.5">
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Ekskul Belum Ada Jadwal ({{ $ekskulTanpaJadwal->count() }})</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($ekskulTanpaJadwal as $ekskul)
                                <span class="px-2.5 py-1 rounded-lg bg-white border border-amber-200 text-xs font-medium text-amber-900">
                                    {{ $ekskul->nama_ekskul }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($antreanMenumpuk->isNotEmpty())
                    <div class="rounded-xl border border-blue-200 bg-blue-50/50 p-4">
                        <div class="mb-2.5">
                            <span class="text-xs font-bold uppercase tracking-wider text-blue-800">Antrean Pendaftaran Menunggu</span>
                        </div>
                        <ul class="space-y-1.5">
                            @foreach($antreanMenumpuk as $item)
                                <li class="flex items-center justify-between bg-white/80 rounded-lg px-3 py-1.5 border border-blue-100 text-xs">
                                    <span class="font-semibold text-gray-800">{{ $item->nama_ekskul }}</span>
                                    <span class="font-bold text-blue-700">{{ $item->menunggu_count }} menunggu</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif
    </div>
</x-app-layout>
