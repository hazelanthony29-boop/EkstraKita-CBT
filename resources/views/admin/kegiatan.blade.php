<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 sm:mb-8">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-semibold mb-2">
                Monitoring Kegiatan
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Data Kegiatan Sekolah</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                Ringkasan status pembina, ruangan, jadwal, anggota aktif, dan kehadiran tiap ekstrakurikuler.
            </p>
        </div>

        <a href="{{ route('admin.export') }}" class="inline-flex items-center px-4 py-2.5 bg-[#111827] hover:bg-[#1F2937] text-white text-xs sm:text-sm font-semibold rounded-xl transition shadow-sm self-start sm:self-auto">
            <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            Ekspor Rekap CSV
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50/70 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3 text-left">Kegiatan</th>
                        <th class="px-4 py-3 text-left">Pembina</th>
                        <th class="px-4 py-3 text-center">Jadwal</th>
                        <th class="px-4 py-3 text-center">Anggota</th>
                        <th class="px-4 py-3 text-center">Pending</th>
                        <th class="px-4 py-3 text-center">Kehadiran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($ekskulSummaries as $row)
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-gray-900">{{ $row['nama_ekskul'] }}</div>
                                <div class="text-xs text-gray-400">{{ $row['kategori'] }} · {{ $row['ruangan_name'] }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                @if($row['has_pembina'])
                                    <span class="text-gray-700 font-medium">{{ $row['pembina_name'] }}</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $row['jadwal_count'] > 0 ? 'bg-gray-100 text-gray-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $row['jadwal_count'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-center font-semibold text-emerald-700">{{ $row['diterima_count'] }}</td>
                            <td class="px-4 py-3.5 text-center">
                                @if($row['menunggu_count'] > 0)
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                        {{ $row['menunggu_count'] }}
                                    </span>
                                @else
                                    <span class="text-gray-400">0</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if($row['persen_kehadiran'] !== null)
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $row['persen_kehadiran'] >= 75 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $row['persen_kehadiran'] }}%
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-sm text-gray-400">Belum ada data ekstrakurikuler.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
