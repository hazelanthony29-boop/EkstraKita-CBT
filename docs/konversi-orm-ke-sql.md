# Konversi ORM Laravel ke Query SQL Mentah

**Nama / Rombel:** ........................................

---

## Proses 1: ORM tanpa relasi

**Lokasi file dan method:** `app/Http/Controllers/KelolaKegiatanController.php`, method `index` (baris 54)

### Kode ORM
```php
$pembinas = User::whereIn('role', ['Pembina', 'Admin'])->orderBy('name')->get();
```

### Query SQL mentah
```sql
SELECT id, name, email, role, nip_nis, rombel
FROM users
WHERE role IN (?, ?)
ORDER BY name ASC;
```

### Implementasi di Laravel
```php
$pembinas = DB::select(
    'SELECT id, name, email, role, nip_nis, rombel
     FROM users
     WHERE role IN (?, ?)
     ORDER BY name ASC',
    ['Pembina', 'Admin']
);
```

**Penjelasan:** Query ini mengambil data pengguna dari satu tabel `users` yang memiliki `role` `Pembina` atau `Admin` menggunakan operator `IN (?, ?)` dengan parameter binding serta diurutkan berdasarkan `name` secara menaik (`ASC`). Hasil uji coba pada database `ekstrakita` mengembalikan 4 baris yang identik dengan Eloquent ORM.

---

## Proses 2: ORM dengan relasi

**Lokasi file dan method:** `app/Http/Controllers/PembinaDashboardController.php`, method `index` (baris 26–45)

### Kode ORM
```php
$pendaftarans = Pendaftaran::with(['siswa', 'ekstrakurikuler'])
    ->where('status', $statusFilter)
    ->latest()
    ->get();
```

### Query SQL mentah
```sql
SELECT
    pendaftaran.id,
    pendaftaran.siswa_id,
    pendaftaran.ekskul_id,
    pendaftaran.status,
    pendaftaran.tanggal_daftar,
    pendaftaran.created_at,
    users.name AS nama_siswa,
    users.nip_nis,
    users.rombel,
    ekstrakurikuler.nama_ekskul,
    ekstrakurikuler.kategori
FROM pendaftaran
INNER JOIN users ON users.id = pendaftaran.siswa_id
INNER JOIN ekstrakurikuler ON ekstrakurikuler.id = pendaftaran.ekskul_id
WHERE pendaftaran.status = ?
ORDER BY pendaftaran.created_at DESC;
```

### Implementasi di Laravel
```php
$pendaftarans = DB::select(
    'SELECT
        pendaftaran.id,
        pendaftaran.siswa_id,
        pendaftaran.ekskul_id,
        pendaftaran.status,
        pendaftaran.tanggal_daftar,
        pendaftaran.created_at,
        users.name AS nama_siswa,
        users.nip_nis,
        users.rombel,
        ekstrakurikuler.nama_ekskul,
        ekstrakurikuler.kategori
     FROM pendaftaran
     INNER JOIN users ON users.id = pendaftaran.siswa_id
     INNER JOIN ekstrakurikuler ON ekstrakurikuler.id = pendaftaran.ekskul_id
     WHERE pendaftaran.status = ?
     ORDER BY pendaftaran.created_at DESC',
    [$statusFilter]
);
```

**Penjelasan (jenis JOIN dan kolom penghubung):** Eloquent `with(['siswa', 'ekstrakurikuler'])` menjalankan query terpisah, sedangkan versi SQL mentah menggabungkannya dalam satu query menggunakan `INNER JOIN` ke tabel `users` pada kolom penghubung `users.id = pendaftaran.siswa_id` dan `INNER JOIN` ke tabel `ekstrakurikuler` pada kolom penghubung `ekstrakurikuler.id = pendaftaran.ekskul_id`. Hasil uji coba untuk status `'Diterima'` mengembalikan 18 baris yang identik dengan ORM.

---

## Proses 3: ORM dengan relasi

**Lokasi file dan method:** `app/Http/Controllers/ScheduleController.php`, method `index` (baris 27–30)

### Kode ORM
```php
$jadwals = Jadwal::with(['ekstrakurikuler.pembina', 'ekstrakurikuler.ruangan', 'ruangan'])
    ->whereIn('ekskul_id', $ekskulIds)
    ->orderBy('jam_mulai')
    ->get();
```

### Query SQL mentah
```sql
SELECT
    jadwal.id,
    jadwal.ekskul_id,
    jadwal.nama_kegiatan,
    jadwal.hari,
    jadwal.jam_mulai,
    jadwal.jam_selesai,
    ekstrakurikuler.nama_ekskul,
    users.name AS nama_pembina,
    r_jadwal.nama_ruangan AS ruangan_jadwal,
    r_ekskul.nama_ruangan AS ruangan_ekskul
FROM jadwal
INNER JOIN ekstrakurikuler ON ekstrakurikuler.id = jadwal.ekskul_id
LEFT JOIN users ON users.id = ekstrakurikuler.pembina_id
LEFT JOIN ruangan AS r_jadwal ON r_jadwal.id = jadwal.ruangan_id
LEFT JOIN ruangan AS r_ekskul ON r_ekskul.id = ekstrakurikuler.ruangan_id
WHERE jadwal.ekskul_id IN (?, ?, ?)
ORDER BY jadwal.jam_mulai ASC;
```

### Implementasi di Laravel
```php
$placeholders = implode(', ', array_fill(0, count($ekskulIds), '?'));
$jadwals = DB::select(
    "SELECT
        jadwal.id,
        jadwal.ekskul_id,
        jadwal.nama_kegiatan,
        jadwal.hari,
        jadwal.jam_mulai,
        jadwal.jam_selesai,
        ekstrakurikuler.nama_ekskul,
        users.name AS nama_pembina,
        r_jadwal.nama_ruangan AS ruangan_jadwal,
        r_ekskul.nama_ruangan AS ruangan_ekskul
     FROM jadwal
     INNER JOIN ekstrakurikuler ON ekstrakurikuler.id = jadwal.ekskul_id
     LEFT JOIN users ON users.id = ekstrakurikuler.pembina_id
     LEFT JOIN ruangan AS r_jadwal ON r_jadwal.id = jadwal.ruangan_id
     LEFT JOIN ruangan AS r_ekskul ON r_ekskul.id = ekstrakurikuler.ruangan_id
     WHERE jadwal.ekskul_id IN ($placeholders)
     ORDER BY jadwal.jam_mulai ASC",
    $ekskulIds
);
```

**Penjelasan (jenis JOIN dan kolom penghubung):** Query menggunakan `INNER JOIN` ke tabel `ekstrakurikuler` (`ekstrakurikuler.id = jadwal.ekskul_id`), serta `LEFT JOIN` ke `users` (`users.id = ekstrakurikuler.pembina_id`), `ruangan AS r_jadwal` (`r_jadwal.id = jadwal.ruangan_id`), dan `ruangan AS r_ekskul` (`r_ekskul.id = ekstrakurikuler.ruangan_id`) karena kolom `pembina_id` dan `ruangan_id` bersifat nullable. Hasil uji coba mengembalikan 40 baris jadwal yang identik dengan ORM.

---

## Proses 4: ORM dengan database transaction dan/atau trigger

**Lokasi file dan method:** `app/Http/Controllers/KelolaKegiatanController.php`, method `store` (baris 73–105)

### Kode ORM
```php
$ruangan = Ruangan::firstOrCreate(
    ['nama_ruangan' => $validated['lokasi']],
    ['kode_ruangan' => strtoupper(Str::slug($validated['lokasi'], '_')), 'lokasi' => $validated['lokasi']]
);

$ekskul = Ekstrakurikuler::create([
    'nama_ekskul' => $validated['nama_ekskul'],
    'kategori' => $validated['kategori'],
    'deskripsi' => $validated['deskripsi'] ?? ('Kegiatan ' . $validated['nama_ekskul']),
    'pembina_id' => $validated['pembina_id'] ?? auth()->id(),
    'ruangan_id' => $ruangan->id,
    'logo' => $logoPath,
]);

Jadwal::create([
    'ekskul_id' => $ekskul->id,
    'nama_kegiatan' => 'Latihan ' . $validated['nama_ekskul'],
    'hari' => $validated['hari'],
    'jam_mulai' => $validated['jam_mulai'] . ':00',
    'jam_selesai' => $validated['jam_selesai'] . ':00',
    'ruangan_id' => $ruangan->id,
]);
```

### Query SQL mentah
```sql
START TRANSACTION;

INSERT INTO ruangan (nama_ruangan, kode_ruangan, lokasi, created_at, updated_at)
VALUES (?, ?, ?, ?, ?);
SET @ruangan_id = LAST_INSERT_ID();

INSERT INTO ekstrakurikuler (nama_ekskul, kategori, deskripsi, pembina_id, ruangan_id, logo, created_at, updated_at)
VALUES (?, ?, ?, ?, @ruangan_id, ?, ?, ?);
SET @ekskul_id = LAST_INSERT_ID();

INSERT INTO jadwal (ekskul_id, nama_kegiatan, hari, jam_mulai, jam_selesai, ruangan_id, created_at, updated_at)
VALUES (@ekskul_id, ?, ?, ?, ?, @ruangan_id, ?, ?);

-- Jika seluruh operasi berhasil:
COMMIT;

-- Jika salah satu operasi gagal:
ROLLBACK;
```

### Implementasi di Laravel
```php
DB::beginTransaction();
try {
    $now = now()->toDateTimeString();

    DB::insert(
        'INSERT INTO ruangan (nama_ruangan, kode_ruangan, lokasi, created_at, updated_at) VALUES (?, ?, ?, ?, ?)',
        [$validated['lokasi'], strtoupper(Str::slug($validated['lokasi'], '_')), $validated['lokasi'], $now, $now]
    );
    $ruanganId = (int) DB::getPdo()->lastInsertId();

    DB::insert(
        'INSERT INTO ekstrakurikuler (nama_ekskul, kategori, deskripsi, pembina_id, ruangan_id, logo, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
        [
            $validated['nama_ekskul'],
            $validated['kategori'],
            $validated['deskripsi'] ?? ('Kegiatan ' . $validated['nama_ekskul']),
            $validated['pembina_id'] ?? auth()->id(),
            $ruanganId,
            $logoPath,
            $now,
            $now,
        ]
    );
    $ekskulId = (int) DB::getPdo()->lastInsertId();

    DB::insert(
        'INSERT INTO jadwal (ekskul_id, nama_kegiatan, hari, jam_mulai, jam_selesai, ruangan_id, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
        [
            $ekskulId,
            'Latihan ' . $validated['nama_ekskul'],
            $validated['hari'],
            $validated['jam_mulai'] . ':00',
            $validated['jam_selesai'] . ':00',
            $ruanganId,
            $now,
            $now,
        ]
    );

    DB::commit();
} catch (\Throwable $e) {
    DB::rollBack();
    throw $e;
}
```

**Penjelasan (urutan operasi dalam transaction / trigger yang terlibat):** Transaksi dimulai dengan `START TRANSACTION`, lalu secara berurutan menyisipkan data ke `ruangan`, menyisipkan data ke `ekstrakurikuler` menggunakan ID ruangan tersebut, dan menyisipkan jadwal latihan awal ke `jadwal` menggunakan ID ekstrakurikuler dan ID ruangan yang baru dibuat. Seluruh operasi harus berhasil bersama-sama sebelum `COMMIT`; apabila salah satu query gagal, `ROLLBACK` membatalkan semua perubahan agar tidak ada data kegiatan tanpa jadwal atau ruangan yatim.

---

## Proses 5: ORM agregasi atau operasi kompleks

**Lokasi file dan method:** `app/Http/Controllers/ExploreController.php`, method `index` (baris 12–33)

### Kode ORM
```php
$ekstrakurikulers = Ekstrakurikuler::with('jadwals')
    ->withCount(['pendaftarans' => fn ($q) => $q->where('status', 'Diterima')])
    ->orderBy('nama_ekskul', 'asc')
    ->get();
```

### Query SQL mentah
```sql
SELECT
    ekstrakurikuler.id,
    ekstrakurikuler.nama_ekskul,
    ekstrakurikuler.kategori,
    COUNT(pendaftaran.id) AS pendaftarans_count
FROM ekstrakurikuler
LEFT JOIN pendaftaran
    ON pendaftaran.ekskul_id = ekstrakurikuler.id
    AND pendaftaran.status = ?
GROUP BY ekstrakurikuler.id, ekstrakurikuler.nama_ekskul, ekstrakurikuler.kategori
ORDER BY ekstrakurikuler.nama_ekskul ASC;
```

*(Opsional: jika ingin memfilter ekstrakurikuler yang minimal memiliki sejumlah anggota diterima, tambahkan klausa `HAVING` setelah `GROUP BY`:)*
```sql
SELECT
    ekstrakurikuler.id,
    ekstrakurikuler.nama_ekskul,
    COUNT(pendaftaran.id) AS pendaftarans_count
FROM ekstrakurikuler
LEFT JOIN pendaftaran
    ON pendaftaran.ekskul_id = ekstrakurikuler.id
    AND pendaftaran.status = ?
GROUP BY ekstrakurikuler.id, ekstrakurikuler.nama_ekskul
HAVING COUNT(pendaftaran.id) >= ?
ORDER BY ekstrakurikuler.nama_ekskul ASC;
```

### Implementasi di Laravel
```php
$ekstrakurikulers = DB::select(
    'SELECT
        ekstrakurikuler.id,
        ekstrakurikuler.nama_ekskul,
        ekstrakurikuler.kategori,
        COUNT(pendaftaran.id) AS pendaftarans_count
     FROM ekstrakurikuler
     LEFT JOIN pendaftaran
        ON pendaftaran.ekskul_id = ekstrakurikuler.id
        AND pendaftaran.status = ?
     GROUP BY ekstrakurikuler.id, ekstrakurikuler.nama_ekskul, ekstrakurikuler.kategori
     ORDER BY ekstrakurikuler.nama_ekskul ASC',
    ['Diterima']
);
```

**Penjelasan (fungsi agregat dan kolom GROUP BY / HAVING yang dipakai):** Fungsi agregat `COUNT(pendaftaran.id)` menghitung jumlah anggota yang diterima pada setiap ekstrakurikuler, dikelompokkan berdasarkan `ekstrakurikuler.id, ekstrakurikuler.nama_ekskul, ekstrakurikuler.kategori` dengan `GROUP BY` (memakai `LEFT JOIN` agar ekstrakurikuler dengan 0 anggota tetap muncul), serta dapat difilter menggunakan `HAVING COUNT(pendaftaran.id) >= ?`. Hasil uji coba mengembalikan 24 baris yang identik dengan Eloquent `withCount()` (dan 13 baris saat difilter `HAVING COUNT(pendaftaran.id) >= 1`).
