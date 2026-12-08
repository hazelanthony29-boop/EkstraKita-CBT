<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman utama & dashboard default (pengguna terverifikasi)
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Grup route khusus Admin: dashboard, action center, analitik, monitoring, dan ekspor laporan
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/admin/dashboard', [\App\Http\Controllers\AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/action-center', [\App\Http\Controllers\AdminDashboardController::class, 'actionCenter'])->name('admin.action-center');
    Route::get('/admin/analitik', [\App\Http\Controllers\AdminDashboardController::class, 'analitik'])->name('admin.analitik');
    Route::get('/admin/kegiatan', [\App\Http\Controllers\AdminDashboardController::class, 'kegiatan'])->name('admin.kegiatan');
    Route::get('/admin/pengumuman', [\App\Http\Controllers\AdminDashboardController::class, 'pengumuman'])->name('admin.pengumuman');
    Route::get('/admin/dashboard/export', [\App\Http\Controllers\AdminDashboardController::class, 'export'])->name('admin.export');
});

// Grup route bersama Admin & Pembina: pengajuan anggota, absensi, kelola kegiatan, ruangan, dan pengumuman
Route::middleware(['auth', 'role:Admin,Pembina'])->group(function () {
    Route::get('/pengajuan-anggota', [\App\Http\Controllers\PembinaDashboardController::class, 'index'])->name('pengajuan.index');
    Route::post('/pengajuan-anggota/{id}/approve', [\App\Http\Controllers\PembinaDashboardController::class, 'approve'])->name('pengajuan.approve');
    Route::post('/pengajuan-anggota/{id}/reject', [\App\Http\Controllers\PembinaDashboardController::class, 'reject'])->name('pengajuan.reject');

    Route::get('/attendance', [\App\Http\Controllers\AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/export', [\App\Http\Controllers\AttendanceController::class, 'export'])->name('attendance.export');
    Route::post('/attendance', [\App\Http\Controllers\AttendanceController::class, 'store'])->name('attendance.store');

    Route::get('/kelola-kegiatan', [\App\Http\Controllers\KelolaKegiatanController::class, 'index'])->name('kelola-kegiatan.index');
    Route::post('/kelola-kegiatan', [\App\Http\Controllers\KelolaKegiatanController::class, 'store'])->name('kelola-kegiatan.store');
    Route::put('/kelola-kegiatan/{id}', [\App\Http\Controllers\KelolaKegiatanController::class, 'update'])->name('kelola-kegiatan.update');
    Route::delete('/kelola-kegiatan/{id}', [\App\Http\Controllers\KelolaKegiatanController::class, 'destroy'])->name('kelola-kegiatan.destroy');

    Route::get('/ruangan', [\App\Http\Controllers\RuanganController::class, 'index'])->name('ruangan.index');
    Route::post('/ruangan', [\App\Http\Controllers\RuanganController::class, 'store'])->name('ruangan.store');
    Route::put('/ruangan/{id}', [\App\Http\Controllers\RuanganController::class, 'update'])->name('ruangan.update');
    Route::delete('/ruangan/{id}', [\App\Http\Controllers\RuanganController::class, 'destroy'])->name('ruangan.destroy');

    Route::get('/pengumuman', [\App\Http\Controllers\PengumumanController::class, 'index'])->name('pengumuman.index');
    Route::post('/pengumuman', [\App\Http\Controllers\PengumumanController::class, 'store'])->name('pengumuman.store');
    Route::put('/pengumuman/{id}', [\App\Http\Controllers\PengumumanController::class, 'update'])->name('pengumuman.update');
    Route::delete('/pengumuman/{id}', [\App\Http\Controllers\PengumumanController::class, 'destroy'])->name('pengumuman.destroy');
});

// Grup route khusus Pembina: dashboard pembina & persetujuan pendaftaran anggota
Route::middleware(['auth', 'role:Pembina'])->group(function () {
    Route::get('/pembina/dashboard', [\App\Http\Controllers\PembinaDashboardController::class, 'index'])->name('pembina.dashboard');
    Route::post('/pembina/pendaftaran/{id}/approve', [\App\Http\Controllers\PembinaDashboardController::class, 'approve'])->name('pembina.pendaftaran.approve');
    Route::post('/pembina/pendaftaran/{id}/reject', [\App\Http\Controllers\PembinaDashboardController::class, 'reject'])->name('pembina.pendaftaran.reject');
});

// Grup route khusus Siswa: dashboard siswa, eksplorasi ekskul, pendaftaran, absensi, dan jadwal
Route::middleware(['auth', 'role:Siswa'])->group(function () {
    Route::get('/siswa/dashboard', function () {
        $user = auth()->user();
        // Ambil seluruh pendaftaran siswa beserta relasi ekskul, jadwal, pembina, dan ruangan
        $pendaftarans = \App\Models\Pendaftaran::with([
            'ekstrakurikuler.jadwals.ruangan',
            'ekstrakurikuler.pembina',
            'ekstrakurikuler.ruangan',
        ])->where('siswa_id', $user->id)->get()->filter(fn ($p) => $p->ekstrakurikuler !== null);

        // Urutan dan pemetaan nama hari Inggris -> Indonesia (zona waktu WIB)
        $dayOrder = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5, 'Sabtu' => 6, 'Minggu' => 7];
        $dayMap = [
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu',
        ];
        $hariIni = $dayMap[now('Asia/Jakarta')->format('l')] ?? 'Senin';
        $todayIdx = $dayOrder[$hariIni] ?? 1;

        // Kumpulkan semua jadwal dari ekskul yang statusnya sudah Diterima dan tentukan lokasi tampilnya
        $allJadwals = $pendaftarans->where('status', 'Diterima')->flatMap(function ($p) {
            $ekskul = $p->ekstrakurikuler;
            return $ekskul->jadwals->map(function ($j) use ($ekskul) {
                $j->setRelation('ekstrakurikuler', $ekskul);
                // Prioritas lokasi: ruangan jadwal -> ruangan default ekskul -> fallback berdasarkan kategori ekskul
                $j->lokasi_display = $j->ruangan?->nama_ruangan
                    ?? $ekskul->ruangan?->nama_ruangan
                    ?? match (true) {
                        in_array($ekskul->nama_ekskul, ['Futsal', 'Basket', 'Bola Voli', 'Sepak Bola', 'Paskibra']) => 'Lapangan Olahraga Sekolah',
                        in_array($ekskul->nama_ekskul, ['Bulu Tangkis', 'Tenis Meja', 'Karate', 'Taekwondo', 'Pencak Silat']) => 'GOR / Aula Sekolah',
                        in_array($ekskul->nama_ekskul, ['Seni Tari', 'Seni Teater', 'Seni Suara', 'Angklung', 'Gamelan', 'Perkusi', 'Seni Musik Modern', 'Band']) => 'Ruang Seni & Budaya',
                        default => 'Ruang Kegiatan Sekolah',
                    };
                return $j;
            });
        })->values();

        $jadwalHariIni = $allJadwals->where('hari', $hariIni)->sortBy('jam_mulai')->values();

        // Cari kegiatan terdekat: utamakan jadwal hari ini, jika kosong cari jadwal hari berikutnya yang paling dekat
        $kegiatanBerikutnya = $jadwalHariIni->first() ?? $allJadwals->sortBy(function ($j) use ($dayOrder, $todayIdx) {
            $idx = $dayOrder[$j->hari] ?? 7;
            $diff = ($idx - $todayIdx + 7) % 7;
            return sprintf('%d-%s', $diff, $j->jam_mulai);
        })->first();

        // Ambil maksimal 5 pengumuman terbaru (pengumuman umum atau khusus ekskul yang diikuti siswa), urutkan prioritasnya
        $acceptedEkskulIds = $pendaftarans->where('status', 'Diterima')->pluck('ekskul_id')->filter()->values();
        $pengumumans = \App\Models\Pengumuman::with('ekstrakurikuler')
            ->where(function ($q) use ($acceptedEkskulIds) {
                $q->whereNull('ekskul_id');
                if ($acceptedEkskulIds->isNotEmpty()) {
                    $q->orWhereIn('ekskul_id', $acceptedEkskulIds);
                }
            })
            ->orderByRaw("CASE level WHEN 'Mendesak' THEN 1 WHEN 'Penting' THEN 2 ELSE 3 END")
            ->latest()
            ->take(5)
            ->get();

        return view('siswa.dashboard', compact('user', 'pendaftarans', 'jadwalHariIni', 'kegiatanBerikutnya', 'hariIni', 'pengumumans'));
    })->name('siswa.dashboard');
    
    Route::get('/siswa/explore', [\App\Http\Controllers\ExploreController::class, 'index'])->name('siswa.explore');
    Route::get('/siswa/explore/{id}', [\App\Http\Controllers\ExploreController::class, 'show'])->name('siswa.explore.show');
    
    Route::get('/siswa/pendaftaran', [\App\Http\Controllers\PendaftaranController::class, 'create'])->name('siswa.pendaftaran');
    Route::post('/siswa/pendaftaran', [\App\Http\Controllers\PendaftaranController::class, 'store'])->name('siswa.pendaftaran.store');
    Route::get('/siswa/attendance', [\App\Http\Controllers\AttendanceController::class, 'siswaIndex'])->name('siswa.attendance');
    Route::get('/siswa/attendance/export', [\App\Http\Controllers\AttendanceController::class, 'siswaExport'])->name('siswa.attendance.export');
    Route::get('/schedule', [\App\Http\Controllers\ScheduleController::class, 'index'])->name('schedule.index');
});

// Grup route profil & verifikasi data akun untuk semua pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/verify', [ProfileController::class, 'verify'])->name('profile.verify');
    Route::post('/profile/verify', [ProfileController::class, 'storeVerify'])->name('profile.verify.store');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route autentikasi bawaan Laravel Breeze
require __DIR__.'/auth.php';
