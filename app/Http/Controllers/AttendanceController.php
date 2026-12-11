<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Ekstrakurikuler;
use App\Models\Jadwal;
use App\Models\Pendaftaran;
use App\Models\SeniBudaya;
use App\Support\KegiatanSupport;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller untuk mengelola pencatatan absensi oleh Pembina/Admin serta riwayat & ekspor absensi Siswa.
 */
class AttendanceController extends Controller
{
    /**
     * Menampilkan halaman input absensi untuk Pembina/Admin berdasarkan ekskul dan tanggal terpilih.
     */
    public function index(Request $request): View
    {
        $data = $this->resolveAttendanceData($request, false);

        return view('attendance.index', [
            'ekskuls' => $data['ekskuls'],
            'selectedEkskulId' => $data['selectedEkskulId'],
            'selectedDate' => $data['selectedDate'],
            'todayDate' => $data['todayDate'],
            'yesterdayDate' => $data['yesterdayDate'],
            'students' => $data['students'],
            'existingAbsensi' => $data['existingAbsensi'],
            'yesterdayAbsensi' => $data['yesterdayAbsensi'],
            'yesterdaySummary' => $data['yesterdaySummary'],
            'yesterdayHasRecords' => $data['yesterdayHasRecords'],
            'jadwal' => $data['jadwal'],
        ]);
    }

    /**
     * Mengekspor rekap absensi siswa pada ekskul dan tanggal terpilih ke file CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $data = $this->resolveAttendanceData($request, true);
        $ekskul = $data['selectedEkskul'];
        $selectedDate = $data['selectedDate'];
        $students = $data['students'];
        $existingAbsensi = $data['existingAbsensi'];

        $counts = [
            'Hadir' => 0,
            'Izin' => 0,
            'Sakit' => 0,
            'Alpa' => 0,
            'Belum Diisi' => 0,
        ];

        $rows = $students->values()->map(function ($student, $idx) use ($existingAbsensi, &$counts) {
            $status = $existingAbsensi[$student->id] ?? 'Belum Diisi';
            if (array_key_exists($status, $counts)) {
                $counts[$status]++;
            } else {
                $counts['Belum Diisi']++;
            }

            $kelasRombel = trim(($student->kelas ?? '') . ' ' . ($student->rombel ?? ''));

            return [
                (string) ($idx + 1),
                $student->name ?? '-',
                $student->nis ?: '-',
                $kelasRombel !== '' ? $kelasRombel : '-',
                $status,
            ];
        });

        $slugEkskul = Str::slug($ekskul?->nama_ekskul ?: 'ekskul');
        $filename = "absensi-{$slugEkskul}-{$selectedDate}.csv";
        $pembinaName = $ekskul?->pembina?->name ?? Auth::user()->name ?? '-';

        return response()->streamDownload(function () use ($ekskul, $selectedDate, $pembinaName, $students, $counts, $rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            $writeRow = function (array $cells) use ($handle) {
                fputcsv($handle, array_map([$this, 'sanitizeCsvCell'], $cells));
            };

            $writeRow(['Laporan Absensi Ekstrakurikuler EkstraKita']);
            $writeRow(['Nama Kegiatan', $ekskul?->nama_ekskul ?? '-']);
            $writeRow(['Kategori', $ekskul?->kategori ?? '-']);
            $writeRow(['Tanggal Pertemuan', $selectedDate]);
            $writeRow(['Pembina', $pembinaName]);
            $writeRow(['Tanggal Export', now('Asia/Jakarta')->format('d M Y H:i') . ' WIB']);
            $writeRow([]);

            $writeRow(['Ringkasan Absensi']);
            $writeRow(['Total Siswa Terdaftar', $students->count()]);
            $writeRow(['Hadir', $counts['Hadir']]);
            $writeRow(['Izin', $counts['Izin']]);
            $writeRow(['Sakit', $counts['Sakit']]);
            $writeRow(['Alpa', $counts['Alpa']]);
            $writeRow(['Belum Diisi', $counts['Belum Diisi']]);
            $writeRow([]);

            $writeRow(['No', 'Nama Siswa', 'NIS', 'Kelas / Rombel', 'Status']);
            foreach ($rows as $row) {
                $writeRow($row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Mengambil daftar ekskul sesuai otorisasi role, daftar siswa terdaftar, dan peta status absensi pada tanggal terpilih.
     */
    private function resolveAttendanceData(Request $request, bool $enforceOwnership): array
    {
        $user = Auth::user();

        // Admin melihat semua kegiatan; Pembina hanya melihat kegiatan yang dibinanya
        $ekskuls = KegiatanSupport::combined(['pembina'])
            ->when($user->role !== 'Admin', fn ($c) => $c->where('pembina_id', $user->id))
            ->sortBy('nama_ekskul', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $todayDate = now('Asia/Jakarta')->toDateString();
        $yesterdayDate = now('Asia/Jakarta')->subDay()->toDateString();
        $selectedEkskulId = (string) $request->input('ekskul_id', $ekskuls->first()?->kegiatan_key ?? '');
        $selectedDate = $request->input('date', $todayDate);

        $selectedEkskul = null;
        $students = collect();
        $existingAbsensi = [];
        $yesterdayAbsensi = [];
        $jadwal = null;

        if ($selectedEkskulId !== '') {
            $parsed = KegiatanSupport::parseKey($selectedEkskulId);
            if (!$parsed) {
                abort(404);
            }

            $selectedEkskul = KegiatanSupport::findOrFail($parsed['type'], $parsed['id'], ['pembina']);
            $selectedEkskulId = $selectedEkskul->kegiatan_key;

            // Pastikan Pembina hanya bisa mengakses atau mengekspor absensi kegiatan miliknya sendiri
            if ($enforceOwnership && $user->role === 'Pembina' && $selectedEkskul->pembina_id !== $user->id) {
                abort(403, 'Unauthorized access.');
            }

            $studentIds = Pendaftaran::where($parsed['column'], $selectedEkskul->id)
                ->where('status', 'Diterima')
                ->pluck('siswa_id');

            $students = \App\Models\Siswa::whereIn('id', $studentIds)
                ->orderBy('name')
                ->get();

            $jadwal = Jadwal::where($parsed['column'], $selectedEkskul->id)->first();

            if ($jadwal) {
                $absensi = Absensi::where('jadwal_id', $jadwal->id)
                    ->whereDate('tanggal_absen', $selectedDate)
                    ->get();
                $existingAbsensi = $absensi->keyBy('siswa_id')->map->status->toArray();

                $yesterdayAbsensi = Absensi::where('jadwal_id', $jadwal->id)
                    ->whereDate('tanggal_absen', $yesterdayDate)
                    ->get()
                    ->keyBy('siswa_id')
                    ->map->status
                    ->toArray();
            }
        }

        $yesterdaySummary = $this->summarizeAttendance($students, $yesterdayAbsensi);

        return [
            'ekskuls' => $ekskuls,
            'selectedEkskul' => $selectedEkskul,
            'selectedEkskulId' => $selectedEkskulId,
            'selectedDate' => $selectedDate,
            'todayDate' => $todayDate,
            'yesterdayDate' => $yesterdayDate,
            'students' => $students,
            'existingAbsensi' => $existingAbsensi,
            'yesterdayAbsensi' => $yesterdayAbsensi,
            'yesterdaySummary' => $yesterdaySummary,
            'yesterdayHasRecords' => count($yesterdayAbsensi) > 0,
            'jadwal' => $jadwal,
        ];
    }

    /**
     * Menghitung ringkasan status absensi untuk daftar siswa tertentu.
     *
     * @return array<string, int>
     */
    private function summarizeAttendance(Collection $students, array $absensiMap): array
    {
        $summary = [
            'Hadir' => 0,
            'Izin' => 0,
            'Sakit' => 0,
            'Alpa' => 0,
            'Belum Diisi' => 0,
        ];

        foreach ($students as $student) {
            $status = $absensiMap[$student->id] ?? 'Belum Diisi';
            if (array_key_exists($status, $summary)) {
                $summary[$status]++;
            } else {
                $summary['Belum Diisi']++;
            }
        }

        return $summary;
    }

    /**
     * Menyimpan atau memperbarui data absensi siswa untuk kegiatan dan tanggal tertentu.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ekskul_id' => 'required|string',
            'date' => 'required|date',
            'attendance' => 'required|array',
        ]);

        $parsed = KegiatanSupport::parseKey((string) $request->ekskul_id);
        if (!$parsed) {
            abort(404);
        }

        $kegiatan = KegiatanSupport::findOrFail($parsed['type'], $parsed['id']);

        $user = Auth::user();
        if ($user->role === 'Pembina' && $kegiatan->pembina_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }

        $jadwal = Jadwal::where($parsed['column'], $kegiatan->id)->first();

        if (!$jadwal) {
            return back()->with('error', 'Tidak ada jadwal untuk kegiatan ini.');
        }

        foreach ($request->attendance as $siswa_id => $status) {
            if ($status) {
                Absensi::updateOrCreate(
                    [
                        'jadwal_id' => $jadwal->id,
                        'siswa_id' => $siswa_id,
                        'tanggal_absen' => $request->date,
                    ],
                    [
                        'status' => $status,
                    ]
                );
            }
        }

        return back()->with('success', 'Absensi berhasil disimpan!');
    }

    /**
     * Menampilkan riwayat dan persentase kehadiran pribadi untuk Siswa (dengan filter bulan & ekskul).
     */
    public function siswaIndex(Request $request): View
    {
        $user = Auth::user();

        $ekskuls = Pendaftaran::with(['ekstrakurikuler', 'senibudaya'])
            ->where('siswa_id', $user->id)
            ->where('status', 'Diterima')
            ->get()
            ->map(fn ($p) => $p->kegiatan ? KegiatanSupport::decorate($p->kegiatan) : null)
            ->filter()
            ->unique('kegiatan_key')
            ->sortBy('nama_ekskul', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $allAbsensi = $this->getSiswaAbsensi($user->id);

        $bulanNames = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
        ];

        $availableMonthKeys = $allAbsensi
            ->map(fn ($a) => $a->tanggal_absen->format('Y-m'))
            ->unique()
            ->sortDesc()
            ->values();

        $monthOptions = $availableMonthKeys->map(function ($ym) use ($bulanNames) {
            [$year, $month] = explode('-', $ym);
            return [
                'value' => $ym,
                'label' => ($bulanNames[$month] ?? $month) . ' ' . $year,
            ];
        })->values();

        // Tentukan bulan default: bulan berjalan jika ada datanya, atau bulan terbaru yang tersedia
        $currentYm = now('Asia/Jakarta')->format('Y-m');
        $defaultMonth = $availableMonthKeys->contains($currentYm)
            ? $currentYm
            : ($availableMonthKeys->first() ?? 'all');

        $selectedMonth = $request->input('month', $defaultMonth);
        if ($selectedMonth !== 'all' && !$availableMonthKeys->contains($selectedMonth)) {
            $selectedMonth = 'all';
        }

        $selectedEkskulId = (string) $request->input('ekskul_id', 'all');
        if ($selectedEkskulId !== 'all') {
            $parsedFilter = KegiatanSupport::parseKey($selectedEkskulId);
            $normalizedFilter = $parsedFilter
                ? (($parsedFilter['type'] === 'senibudaya' ? 'senibudaya:' : 'ekskul:') . $parsedFilter['id'])
                : null;
            if (!$normalizedFilter || !$ekskuls->contains(fn ($e) => $e->kegiatan_key === $normalizedFilter)) {
                $selectedEkskulId = 'all';
            } else {
                $selectedEkskulId = $normalizedFilter;
            }
        }

        $filteredAbsensi = $allAbsensi->filter(function ($a) use ($selectedEkskulId, $selectedMonth) {
            if ($selectedEkskulId !== 'all' && $a->jadwal->kegiatan_key !== $selectedEkskulId) {
                return false;
            }
            if ($selectedMonth !== 'all' && $a->tanggal_absen->format('Y-m') !== $selectedMonth) {
                return false;
            }
            return true;
        })->values();

        $summary = $this->summarizeAbsensi($filteredAbsensi);
        $hadirCount = $summary['hadirCount'];
        $tidakHadirCount = $summary['tidakHadirCount'];
        $izinCount = $summary['izinCount'];
        $totalSesi = $summary['totalSesi'];
        $persentase = $summary['persentase'];
        $memenuhiSyarat = $summary['memenuhiSyarat'];

        $attendanceRows = $filteredAbsensi
            ->map(fn ($a) => $this->formatAttendanceRow($a))
            ->values();

        return view('siswa.attendance', compact(
            'ekskuls',
            'monthOptions',
            'selectedEkskulId',
            'selectedMonth',
            'hadirCount',
            'tidakHadirCount',
            'izinCount',
            'totalSesi',
            'persentase',
            'memenuhiSyarat',
            'attendanceRows'
        ));
    }

    /**
     * Mengekspor seluruh riwayat kehadiran siswa yang sedang login ke format CSV.
     */
    public function siswaExport(): StreamedResponse
    {
        $user = Auth::user();
        $allAbsensi = $this->getSiswaAbsensi($user->id);
        $summary = $this->summarizeAbsensi($allAbsensi);
        $rows = $allAbsensi->map(fn ($a) => $this->formatAttendanceRow($a))->values();

        $slugName = Str::slug($user->name ?: 'siswa');
        $dateStamp = now('Asia/Jakarta')->format('Y-m-d');
        $filename = "kehadiran-siswa-{$slugName}-{$dateStamp}.csv";

        $kelasRombel = trim(($user->kelas ?? '') . ' ' . ($user->rombel ?? ''));
        $statusKetentuan = match (true) {
            $summary['totalSesi'] === 0 => 'Belum ada data kehadiran',
            $summary['memenuhiSyarat'] => 'Sesuai ketentuan minimal 75%',
            default => 'Di bawah ketentuan minimal 75%',
        };

        return response()->streamDownload(function () use ($user, $kelasRombel, $summary, $statusKetentuan, $rows) {
            $handle = fopen('php://output', 'w');
            // Tulis UTF-8 BOM agar Excel membaca karakter dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            $writeRow = function (array $cells) use ($handle) {
                fputcsv($handle, array_map([$this, 'sanitizeCsvCell'], $cells));
            };

            // Header informasi biodata siswa
            $writeRow(['Laporan Kehadiran Siswa EkstraKita']);
            $writeRow(['Nama Siswa', $user->name ?? '-']);
            $writeRow(['NIS', $user->nis ?: '-']);
            $writeRow(['Kelas / Rombel', $kelasRombel !== '' ? $kelasRombel : '-']);
            $writeRow(['Tanggal Export', now('Asia/Jakarta')->format('d M Y H:i') . ' WIB']);
            $writeRow([]);

            // Bagian ringkasan statistik kehadiran
            $writeRow(['Ringkasan Kehadiran']);
            $writeRow(['Hadir', $summary['hadirCount'] . ' Sesi']);
            $writeRow(['Tidak Hadir', $summary['tidakHadirCount'] . ' Sesi']);
            $writeRow(['Izin', $summary['izinCount'] . ' Sesi']);
            $writeRow(['Total Sesi', $summary['totalSesi'] . ' Sesi']);
            $writeRow(['Persentase Kehadiran', $summary['persentase'] . '%']);
            $writeRow(['Keterangan', $statusKetentuan]);
            $writeRow([]);

            // Tabel riwayat absensi per pertemuan
            $writeRow(['Tanggal', 'Nama Kegiatan', 'Kategori', 'Status']);
            foreach ($rows as $row) {
                $writeRow([
                    $row['tanggal'],
                    $row['nama_kegiatan'],
                    $row['kategori'],
                    $row['status_label'],
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Mengambil seluruh catatan absensi yang valid milik siswa, diurutkan dari yang terbaru.
     */
    private function getSiswaAbsensi(int $siswaId): Collection
    {
        return Absensi::with(['jadwal.ekstrakurikuler', 'jadwal.senibudaya'])
            ->where('siswa_id', $siswaId)
            ->orderByDesc('tanggal_absen')
            ->orderByDesc('id')
            ->get()
            ->filter(fn ($a) => $a->jadwal && $a->jadwal->kegiatan)
            ->values();
    }

    /**
     * Menghitung jumlah hadir/izin/alpa serta status pemenuhan syarat minimal kehadiran 75%.
     */
    private function summarizeAbsensi(Collection $absensi): array
    {
        $hadirCount = $absensi->where('status', 'Hadir')->count();
        $tidakHadirCount = $absensi->where('status', 'Alpa')->count();
        $izinCount = $absensi->whereIn('status', ['Izin', 'Sakit'])->count();
        $totalSesi = $hadirCount + $tidakHadirCount + $izinCount;
        $persentase = $totalSesi > 0 ? (int) round(($hadirCount / $totalSesi) * 100) : 0;

        return [
            'hadirCount' => $hadirCount,
            'tidakHadirCount' => $tidakHadirCount,
            'izinCount' => $izinCount,
            'totalSesi' => $totalSesi,
            'persentase' => $persentase,
            'memenuhiSyarat' => $totalSesi > 0 && $persentase >= 75,
        ];
    }

    /**
     * Memformat satu baris data absensi untuk ditampilkan di tabel maupun diekspor ke CSV.
     */
    private function formatAttendanceRow(Absensi $absensi): array
    {
        $shortMonths = [
            '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
            '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
            '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
        ];

        $m = $absensi->tanggal_absen->format('m');
        $tanggalFormatted = $absensi->tanggal_absen->format('d') . ' ' . ($shortMonths[$m] ?? $m) . ' ' . $absensi->tanggal_absen->format('Y');

        return [
            'tanggal' => $tanggalFormatted,
            'nama_kegiatan' => $absensi->jadwal->kegiatan_nama,
            'kategori' => $absensi->jadwal->kegiatan_kategori,
            'status_label' => match ($absensi->status) {
                'Hadir' => 'Hadir',
                'Alpa' => 'Tidak Hadir',
                default => 'Izin',
            },
            'status_type' => match ($absensi->status) {
                'Hadir' => 'hadir',
                'Alpa' => 'tidak_hadir',
                default => 'izin',
            },
        ];
    }

    /**
     * Menetralkan karakter pemicu rumus (=, +, -, @) di sel CSV untuk mencegah CSV Formula Injection.
     */
    private function sanitizeCsvCell(mixed $value): string
    {
        $str = (string) $value;
        if ($str !== '' && $str !== '-' && in_array($str[0], ['=', '+', '-', '@'], true)) {
            return "'" . $str;
        }

        return $str;
    }
}
