<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;
use App\Models\Jadwal;
use App\Models\Absensi;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        
        // Admin sees all activities; Pembina sees only activities they manage
        $ekskuls = $user->role === 'Admin'
            ? Ekstrakurikuler::orderBy('nama_ekskul')->get()
            : Ekstrakurikuler::where('pembina_id', $user->id)->orderBy('nama_ekskul')->get();
        
        // Defaults
        $selectedEkskulId = $request->input('ekskul_id', $ekskuls->first()->id ?? null);
        $selectedDate = $request->input('date', date('Y-m-d'));

        $students = collect();
        $existingAbsensi = [];
        $jadwal = null;
        
        if ($selectedEkskulId) {
            // Get students enrolled in this extracurricular
            $pendaftarans = Pendaftaran::where('ekskul_id', $selectedEkskulId)
                                ->where('status', 'Diterima')
                                ->get();
                                
            $studentIds = $pendaftarans->pluck('siswa_id');
            $students = \App\Models\User::whereIn('id', $studentIds)->get();

            // For simplicity, we grab the first schedule of this extracurricular
            $jadwal = Jadwal::where('ekskul_id', $selectedEkskulId)->first();

            if ($jadwal) {
                // Get existing attendance for this date
                $absensi = Absensi::where('jadwal_id', $jadwal->id)
                                  ->where('tanggal_absen', $selectedDate)
                                  ->get();
                $existingAbsensi = $absensi->keyBy('siswa_id')->map->status->toArray();
            }
        }

        return view('attendance.index', compact('ekskuls', 'selectedEkskulId', 'selectedDate', 'students', 'existingAbsensi', 'jadwal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ekskul_id' => 'required|exists:ekstrakurikuler,id',
            'date' => 'required|date',
            'attendance' => 'required|array'
        ]);

        $user = Auth::user();
        if ($user->role === 'Pembina') {
            $ekskul = Ekstrakurikuler::findOrFail($request->ekskul_id);
            if ($ekskul->pembina_id !== $user->id) {
                abort(403, 'Unauthorized access.');
            }
        }

        $jadwal = Jadwal::where('ekskul_id', $request->ekskul_id)->first();

        if (!$jadwal) {
            return back()->with('error', 'Tidak ada jadwal untuk ekstrakurikuler ini.');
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

    public function siswaIndex(Request $request): View
    {
        $user = Auth::user();

        $ekskuls = Pendaftaran::with('ekstrakurikuler')
            ->where('siswa_id', $user->id)
            ->where('status', 'Diterima')
            ->get()
            ->pluck('ekstrakurikuler')
            ->filter()
            ->unique('id')
            ->sortBy('nama_ekskul')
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

        $currentYm = now('Asia/Jakarta')->format('Y-m');
        $defaultMonth = $availableMonthKeys->contains($currentYm)
            ? $currentYm
            : ($availableMonthKeys->first() ?? 'all');

        $selectedMonth = $request->input('month', $defaultMonth);
        if ($selectedMonth !== 'all' && !$availableMonthKeys->contains($selectedMonth)) {
            $selectedMonth = 'all';
        }

        $selectedEkskulId = (string) $request->input('ekskul_id', 'all');
        if ($selectedEkskulId !== 'all' && !$ekskuls->contains(fn ($e) => (string) $e->id === $selectedEkskulId)) {
            $selectedEkskulId = 'all';
        }

        $filteredAbsensi = $allAbsensi->filter(function ($a) use ($selectedEkskulId, $selectedMonth) {
            if ($selectedEkskulId !== 'all' && (string) $a->jadwal->ekskul_id !== $selectedEkskulId) {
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
     * Export all attendance records for the authenticated student as a CSV file.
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
            // Write UTF-8 BOM so Excel recognizes UTF-8 characters cleanly
            fwrite($handle, "\xEF\xBB\xBF");

            $writeRow = function (array $cells) use ($handle) {
                fputcsv($handle, array_map([$this, 'sanitizeCsvCell'], $cells));
            };

            // Student info header
            $writeRow(['Laporan Kehadiran Siswa EkstraKita']);
            $writeRow(['Nama Siswa', $user->name ?? '-']);
            $writeRow(['NIS', $user->nip_nis ?: '-']);
            $writeRow(['Kelas / Rombel', $kelasRombel !== '' ? $kelasRombel : '-']);
            $writeRow(['Tanggal Export', now('Asia/Jakarta')->format('d M Y H:i') . ' WIB']);
            $writeRow([]);

            // Summary section
            $writeRow(['Ringkasan Kehadiran']);
            $writeRow(['Hadir', $summary['hadirCount'] . ' Sesi']);
            $writeRow(['Tidak Hadir', $summary['tidakHadirCount'] . ' Sesi']);
            $writeRow(['Izin', $summary['izinCount'] . ' Sesi']);
            $writeRow(['Total Sesi', $summary['totalSesi'] . ' Sesi']);
            $writeRow(['Persentase Kehadiran', $summary['persentase'] . '%']);
            $writeRow(['Keterangan', $statusKetentuan]);
            $writeRow([]);

            // Attendance history table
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
     * Fetch all valid attendance records for a student ordered newest first.
     */
    private function getSiswaAbsensi(int $siswaId): Collection
    {
        return Absensi::with(['jadwal.ekstrakurikuler'])
            ->where('siswa_id', $siswaId)
            ->orderByDesc('tanggal_absen')
            ->orderByDesc('id')
            ->get()
            ->filter(fn ($a) => $a->jadwal && $a->jadwal->ekstrakurikuler)
            ->values();
    }

    /**
     * Compute attendance counts and 75% threshold compliance from a collection of records.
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
     * Format a single attendance record for display and CSV export.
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
            'nama_kegiatan' => $absensi->jadwal->ekstrakurikuler->nama_ekskul,
            'kategori' => $absensi->jadwal->ekstrakurikuler->kategori,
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
     * Prefix spreadsheet formula-triggering characters to prevent CSV formula injection.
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
