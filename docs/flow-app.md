# Flow Aplikasi EkstraKita (Sesuai Implementasi Website)

Dokumen ini menggambarkan alur pengguna (*user flow*) dan alur proses utama pada website **EkstraKita** berdasarkan rute, controller, dan aturan validasi yang berjalan saat ini.

---

## 1. Alur Utama Aplikasi (End-to-End)

```mermaid
flowchart TD
    A["Pengunjung Buka Website (/)"] --> B{"Sudah Punya Akun?"}
    B -- "Belum" --> C["Register (/register) - Otomatis Role: Siswa"]
    B -- "Sudah" --> D["Login (/login)"]
    C --> E["Redirect ke /siswa/dashboard"]
    D --> F{"Cek Role User"}

    F -- "Siswa" --> E
    F -- "Pembina" --> G["Redirect ke /pembina/dashboard"]
    F -- "Admin" --> H["Redirect ke /admin/dashboard"]

    E --> E1["Alur Siswa"]
    G --> G1["Alur Pembina"]
    H --> H1["Alur Admin"]

    E1 -.-> P["Profil & Verifikasi Akun (/profile, /profile/verify)"]
    G1 -.-> P
    H1 -.-> P
```

---

## 2. Alur Role `Siswa`

```mermaid
flowchart TD
    S0["Dashboard Siswa (/siswa/dashboard)"] --> S1["Lihat Jadwal Hari Ini (WIB), Kegiatan Terdekat, dan 5 Pengumuman Terbaru"]
    S0 --> S2["Eksplorasi Ekskul (/siswa/explore)"]
    S2 --> S3["Detail Ekskul (/siswa/explore/{id})"]
    S3 --> S4["Form Pendaftaran (/siswa/pendaftaran)"]
    S0 --> S4

    S4 --> V1{"Validasi Aturan Bisnis"}
    V1 -- "Sudah daftar atau pernah Ditolak di ekskul yang sama" --> ERR1["Gagal: Kembali ke Form + Error"]
    V1 -- "Sudah ada ekskul Menunggu/Diterima di kategori yang sama" --> ERR2["Gagal: Maks 1 Ekskul dan 1 Seni & Budaya"]
    V1 -- "Hari jadwal bentrok dengan kegiatan Menunggu/Diterima" --> ERR3["Gagal: Jadwal Bentrok"]
    V1 -- "Lolos Semua Validasi" --> OK["Simpan Pendaftaran (Status: Menunggu)"]

    OK --> WAIT["Menunggu Persetujuan Pembina"]
    WAIT -- "Disetujui (Diterima)" --> ACC["Resmi Jadi Anggota"]
    WAIT -- "Ditolak" --> REJ["Status Ditolak (Tidak Bisa Daftar Ulang di Ekskul Ini)"]

    ACC --> S5["Lihat Jadwal Mingguan (/schedule)"]
    ACC --> S6["Lihat Riwayat Absensi (/siswa/attendance)"]
    S6 --> S7["Export Absensi Pribadi CSV (/siswa/attendance/export)"]
```

### Ringkasan Rute Siswa
- **Dashboard**: `/siswa/dashboard` (jadwal hari ini, kegiatan berikutnya, pengumuman umum + ekskul yang diterima).
- **Eksplorasi**: `/siswa/explore` dan `/siswa/explore/{id}`.
- **Pendaftaran**: `/siswa/pendaftaran` (`GET` & `POST`), dibatasi maksimal 1 *Ekstrakurikuler* dan 1 *Seni & Budaya*, tanpa bentrok hari, dan tidak bisa daftar ulang jika sebelumnya `Ditolak`.
- **Jadwal & Absensi**: `/schedule`, `/siswa/attendance`, dan `/siswa/attendance/export`.

---

## 3. Alur Role `Pembina` (dan Fitur Bersama `Admin,Pembina`)

```mermaid
flowchart TD
    P0["Dashboard Pembina (/pembina/dashboard) atau /pengajuan-anggota"] --> P1["Filter Status (Menunggu/Diterima/Ditolak/Semua), Ekskul, Cari Nama/NIS"]
    P1 --> P2{"Keputusan Pengajuan"}
    P2 -- "Approve" --> P3["Status Pendaftaran -> Diterima"]
    P2 -- "Reject" --> P4["Status Pendaftaran -> Ditolak"]

    P0 --> A1["Input Absensi (/attendance)"]
    A1 --> A2["Pilih Ekskul & Tanggal"]
    A2 --> A3["Isi Status Siswa Diterima (Hadir / Izin / Sakit / Alpa)"]
    A3 --> A4["Simpan Absensi (POST /attendance)"]
    A1 --> A5["Export Rekap Absensi CSV (/attendance/export)"]

    P0 --> M1["Kelola Kegiatan & Jadwal (/kelola-kegiatan - CRUD)"]
    P0 --> M2["Kelola Ruangan (/ruangan - CRUD)"]
    P0 --> M3["Kelola Pengumuman (/pengumuman - CRUD)"]
```

---

## 4. Alur Role `Admin`

```mermaid
flowchart TD
    AD0["Dashboard Admin (/admin/dashboard)"] --> AD1["Ringkasan KPI Sekolah (Total Ekskul, Total Siswa, % Partisipasi)"]
    AD0 --> AD2["Action Center (/admin/action-center) - Bentrok Ruangan, Ekskul Tanpa Pembina/Jadwal, Antrean"]
    AD0 --> AD3["Analitik (/admin/analitik) - Grafik Partisipasi & Kehadiran"]
    AD0 --> AD4["Monitoring Read-Only (/admin/kegiatan & /admin/pengumuman)"]
    AD0 --> AD5["Export Laporan Sekolah CSV (/admin/dashboard/export)"]
    AD0 --> AD6["Akses Penuh Fitur Bersama (/pengajuan-anggota, /attendance, /kelola-kegiatan, /ruangan, /pengumuman)"]
```

---

## 5. Alur Profil & Verifikasi Akun (Semua Role)

1. Pengguna membuka `/profile` untuk melihat ringkasan akun (khusus `Siswa` menampilkan daftar ekskul `Diterima` dan total kehadiran `Hadir`).
2. Pengguna dapat mengubah nama/email melalui `/profile/edit` (`PATCH /profile`), atau menghapus akun (`DELETE /profile`).
3. Pengguna dapat melakukan verifikasi ulang data identitas (`name`, `nip_nis`, `rombel`, `kelas`) melalui `/profile/verify` (`POST /profile/verify`).
