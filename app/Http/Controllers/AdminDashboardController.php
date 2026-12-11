<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Ekstrakurikuler;
use App\Models\Jadwal;
use App\Models\Pembina;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use App\Models\Ruangan;
use App\Models\SeniBudaya;
use App\Models\Siswa;
use App\Support\KegiatanSupport;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller untuk dashboard Admin: ringkasan KPI sekolah, Action Center, analitik, monitoring, dan ekspor CSV.
 */
class AdminDashboardController extends Controller
{
    /**
     * Menampilkan halaman utama dashboard Admin berisi ringkasan KPI sekolah.
     */
    public function index(): View
    {
        return view('admin.dashboard', $this->buildDashboardData());
    }

    /**
     * Menampilkan halaman Action Center (bentrok jadwal ruangan, ekskul tanpa pembina/jadwal, antrean pendaftaran).
     */
    public function actionCenter(): View
    {
        return view('admin.action-center', $this->buildDashboardData());
    }

    /**
     * Menampilkan halaman analitik dan grafik partisipasi serta kehadiran ekstrakurikuler.
     */
    public function analitik(): View
    {
        return view('admin.analitik', $this->buildDashboardData());
    }

    /**
     * Menampilkan tabel ringkasan seluruh kegiatan ekstrakurikuler (read-only) untuk Admin.
     */
    public function kegiatan(): View
    {
        return view('admin.kegiatan', $this->buildDashboardData());
    }

    /**
     * Menampilkan halaman monitoring pengumuman sekolah (read-only) untuk Admin.
     */
    public function pengumuman(): View
    {
        $pengumumans = Pengumuman::with(['ekstrakurikuler', 'senibudaya'])
            ->latest()
            ->get();

        return view('admin.pengumuman', compact('pengumumans'));
    }

    /**
     * Mengekspor laporan rekapitulasi ekstrakurikuler tingkat sekolah ke format CSV (UTF-8 BOM).
     */
    public function export(): StreamedResponse
    {
        $data = $this->buildDashboardData();
        $filename = 'rekap-ekstrakurikuler-' . now('Asia/Jakarta')->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');
            // Tulis UTF-8 BOM agar karakter terbaca rapi saat dibuka di Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            $writeRow = function (array $cells) use ($handle) {
                fputcsv($handle, array_map([$this, 'sanitizeCsvCell'], $cells));
            };

            $writeRow(['Laporan Rekapitulasi Ekstrakurikuler Sekolah - EkstraKita']);
            $writeRow(['Tanggal Export', now('Asia/Jakarta')->format('d M Y H:i') . ' WIB']);
            $writeRow([]);

            $writeRow(['Ringkasan Sekolah']);
            $writeRow(['Total Ekstrakurikuler', $data['totalEkskul']]);
            $writeRow(['Total Siswa', $data['totalSiswa']]);
            $writeRow(['Siswa Berpartisipasi (Diterima)', $data['siswaBerpartisipasi'] . ' (' . $data['persenPartisipasi'] . '%)']);
            $writeRow(['Total Pembina', $data['totalPembina']]);
            $writeRow(['Total Ruangan', $data['totalRuangan']]);
            $writeRow(['Pendaftaran Menunggu', $data['totalMenunggu']]);
            $writeRow(['Rata-rata Kehadiran Global', $data['rataRataKehadiran'] !== null ? $data['rataRataKehadiran'] . '%' : 'Belum ada data']);
            $writeRow([]);

            $writeRow([
                'No',
                'Nama Kegiatan',
                'Kategori',
                'Pembina',
                'Ruangan Utama',
                'Jumlah Jadwal',
                'Anggota Diterima',
                'Pendaftar Menunggu',
                'Total Catatan Absensi',
                'Persentase Kehadiran',
            ]);

            foreach ($data['ekskulSummaries'] as $index => $row) {
                $writeRow([
                    (string) ($index + 1),
                    $row['nama_ekskul'],
                    $row['kategori'],
                    $row['pembina_name'],
                    $row['ruangan_name'],
                    (string) $row['jadwal_count'],
                    (string) $row['diterima_count'],
                    (string) $row['menunggu_count'],
                    (string) $row['total_absensi'],
                    $row['persen_kehadiran'] !== null ? $row['persen_kehadiran'] . '%' : '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Mengumpulkan seluruh data KPI sekolah, temuan Action Center, dan dataset grafik.
     *
     * @return array<string, mixed>
     */
    private function buildDashboardData(): array
    {
        $ekskulItems = Ekstrakurikuler::with(['pembina', 'ruangan', 'jadwals.ruangan'])
            ->withCount([
                'pendaftarans as diterima_count' => fn ($q) => $q->where('status', 'Diterima'),
                'pendaftarans as menunggu_count' => fn ($q) => $q->where('status', 'Menunggu'),
                'jadwals as jadwal_count',
            ])
            ->get()
            ->map(fn ($e) => KegiatanSupport::decorate($e));

        $seniItems = SeniBudaya::with(['pembina', 'ruangan', 'jadwals.ruangan'])
            ->withCount([
                'pendaftarans as diterima_count' => fn ($q) => $q->where('status', 'Diterima'),
                'pendaftarans as menunggu_count' => fn ($q) => $q->where('status', 'Menunggu'),
                'jadwals as jadwal_count',
            ])
            ->get()
            ->map(fn ($s) => KegiatanSupport::decorate($s));

        $countEkskulUmum = $ekskulItems->count();
        $countSeniBudaya = $seniItems->count();
        $ekskuls = $ekskulItems->concat($seniItems)
            ->sortBy('nama_ekskul', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $totalEkskul = $ekskuls->count();

        $totalSiswa = Siswa::count();
        $siswaBerpartisipasi = Pendaftaran::where('status', 'Diterima')
            ->distinct('siswa_id')
            ->count('siswa_id');
        $persenPartisipasi = $totalSiswa > 0
            ? (int) round(($siswaBerpartisipasi / $totalSiswa) * 100)
            : 0;

        $totalPembina = Pembina::count();
        $totalRuangan = Ruangan::count();
        $totalMenunggu = (int) $ekskuls->sum('menunggu_count');

        // Agregasi total catatan absensi dan jumlah hadir per kegiatan (ekstrakurikuler & senibudaya)
        $absensiByEkskul = DB::table('absensi')
            ->join('jadwal', 'absensi.jadwal_id', '=', 'jadwal.id')
            ->whereNotNull('jadwal.ekskul_id')
            ->select(
                'jadwal.ekskul_id',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN absensi.status = 'Hadir' THEN 1 ELSE 0 END) as hadir")
            )
            ->groupBy('jadwal.ekskul_id')
            ->get()
            ->keyBy(fn ($row) => 'ekskul:' . $row->ekskul_id);

        $absensiBySeni = DB::table('absensi')
            ->join('jadwal', 'absensi.jadwal_id', '=', 'jadwal.id')
            ->whereNotNull('jadwal.senibudaya_id')
            ->select(
                'jadwal.senibudaya_id',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN absensi.status = 'Hadir' THEN 1 ELSE 0 END) as hadir")
            )
            ->groupBy('jadwal.senibudaya_id')
            ->get()
            ->keyBy(fn ($row) => 'senibudaya:' . $row->senibudaya_id);

        $absensiStats = $absensiByEkskul->merge($absensiBySeni);

        $totalAbsensiAll = (int) $absensiStats->sum('total');
        $totalHadirAll = (int) $absensiStats->sum('hadir');
        $rataRataKehadiran = $totalAbsensiAll > 0
            ? (int) round(($totalHadirAll / $totalAbsensiAll) * 100)
            : null;

        $ekskulSummaries = $ekskuls->map(function ($kegiatan) use ($absensiStats) {
            $stat = $absensiStats->get($kegiatan->kegiatan_key);
            $totalAbsen = (int) ($stat->total ?? 0);
            $hadir = (int) ($stat->hadir ?? 0);
            $persenHadir = $totalAbsen > 0 ? (int) round(($hadir / $totalAbsen) * 100) : null;

            return [
                'id' => $kegiatan->id,
                'kegiatan_key' => $kegiatan->kegiatan_key,
                'nama_ekskul' => $kegiatan->nama_ekskul,
                'kategori' => $kegiatan->kategori,
                'pembina_name' => $kegiatan->pembina?->name ?? 'Belum ditugaskan',
                'has_pembina' => $kegiatan->pembina_id !== null,
                'ruangan_name' => $kegiatan->ruangan?->nama_ruangan ?? '-',
                'jadwal_count' => (int) $kegiatan->jadwal_count,
                'diterima_count' => (int) $kegiatan->diterima_count,
                'menunggu_count' => (int) $kegiatan->menunggu_count,
                'total_absensi' => $totalAbsen,
                'hadir_absensi' => $hadir,
                'persen_kehadiran' => $persenHadir,
            ];
        })->values();

        // Kumpulkan temuan Action Center: bentrok ruangan, kegiatan tanpa pembina/jadwal, dan antrean menumpuk
        $allJadwals = Jadwal::with(['ekstrakurikuler', 'senibudaya', 'ruangan'])
            ->whereNotNull('ruangan_id')
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        $scheduleConflicts = $this->detectScheduleConflicts($allJadwals);
        $ekskulTanpaPembina = $ekskuls->whereNull('pembina_id')->values();
        $ekskulTanpaJadwal = $ekskuls->where('jadwal_count', 0)->values();
        $antreanMenumpuk = $ekskuls->where('menunggu_count', '>', 0)
            ->sortByDesc('menunggu_count')
            ->take(5)
            ->values();

        // Susun dataset grafik jumlah anggota dan persentase kehadiran per kegiatan
        $chartAnggota = [
            'labels' => $ekskulSummaries->pluck('nama_ekskul')->values()->all(),
            'diterima' => $ekskulSummaries->pluck('diterima_count')->values()->all(),
            'menunggu' => $ekskulSummaries->pluck('menunggu_count')->values()->all(),
        ];

        $kehadiranRows = $ekskulSummaries->filter(fn ($row) => $row['persen_kehadiran'] !== null)->values();
        $chartKehadiran = [
            'labels' => $kehadiranRows->pluck('nama_ekskul')->values()->all(),
            'persen' => $kehadiranRows->pluck('persen_kehadiran')->values()->all(),
        ];

        $pengumumanTerbaru = Pengumuman::with(['ekstrakurikuler', 'senibudaya'])
            ->latest()
            ->take(5)
            ->get();

        return compact(
            'totalEkskul',
            'countEkskulUmum',
            'countSeniBudaya',
            'totalSiswa',
            'siswaBerpartisipasi',
            'persenPartisipasi',
            'totalPembina',
            'totalRuangan',
            'totalMenunggu',
            'rataRataKehadiran',
            'totalAbsensiAll',
            'ekskulSummaries',
            'scheduleConflicts',
            'ekskulTanpaPembina',
            'ekskulTanpaJadwal',
            'antreanMenumpuk',
            'chartAnggota',
            'chartKehadiran',
            'pengumumanTerbaru'
        );
    }

    /**
     * Mendeteksi jadwal latihan yang saling bertabrakan pada ruangan dan hari yang sama.
     *
     * @return \Illuminate\Support\Collection<int, array<string, string>>
     */
    private function detectScheduleConflicts(Collection $jadwals): Collection
    {
        $conflicts = collect();

        // Kelompokkan jadwal berdasarkan kombinasi ruangan_id dan hari
        $grouped = $jadwals->groupBy(fn (Jadwal $j) => $j->ruangan_id . '|' . $j->hari);

        foreach ($grouped as $items) {
            $list = $items->values();
            $count = $list->count();
            for ($i = 0; $i < $count; $i++) {
                for ($j = $i + 1; $j < $count; $j++) {
                    $a = $list[$i];
                    $b = $list[$j];
                    if ($a->jam_mulai < $b->jam_selesai && $b->jam_mulai < $a->jam_selesai) {
                        $conflicts->push([
                            'ruangan' => $a->ruangan?->nama_ruangan ?? 'Ruangan #' . $a->ruangan_id,
                            'hari' => $a->hari,
                            'ekskul_a' => $a->kegiatan_nama ?? 'Kegiatan #' . ($a->ekskul_id ?? $a->senibudaya_id),
                            'jam_a' => substr((string) $a->jam_mulai, 0, 5) . ' - ' . substr((string) $a->jam_selesai, 0, 5),
                            'ekskul_b' => $b->kegiatan_nama ?? 'Kegiatan #' . ($b->ekskul_id ?? $b->senibudaya_id),
                            'jam_b' => substr((string) $b->jam_mulai, 0, 5) . ' - ' . substr((string) $b->jam_selesai, 0, 5),
                        ]);
                    }
                }
            }
        }

        return $conflicts;
    }

    /**
     * Menetralkan karakter awal (=, +, -, @) pada sel CSV untuk mencegah CSV/Formula Injection.
     */
    private function sanitizeCsvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $str;
        }

        return $str;
    }
}
