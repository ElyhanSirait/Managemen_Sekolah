# Sistem Manajemen Sekolah

Aplikasi berbasis web untuk manajemen sekolah yang mencakup pengelolaan siswa, guru, kelas, mata pelajaran, jadwal, dan poin prestasi/pelanggaran.

## Fitur

- **Dashboard**: Ringkasan statistik data sekolah.
- **Manajemen Siswa**: CRUD data siswa.
- **Manajemen Guru**: CRUD data guru.
- **Manajemen Kelas**: CRUD data kelas.
- **Manajemen Mata Pelajaran**: CRUD mata pelajaran.
- **Jadwal Pelajaran**: Pengelolaan jadwal kelas.
- **Poin Siswa**: Pencatatan poin prestasi dan pelanggaran siswa.
- **Laporan**: Pembuatan laporan yang dapat dicetak (Siswa, Guru, Jadwal, Poin).

## Persyaratan

- Web Server (Apache/Nginx)
- PHP (v7.4 atau lebih baru)
- MySQL/MariaDB

## Instalasi

1. **Clone Repositori** atau ekstrak file source code ke direktori root web server (misalnya `htdocs`).
2. **Setup Database**:
    - Buat database baru bernama `managemen_sekolah`.
    - Import file `schema.sql` ke dalam database tersebut.
3. **Konfigurasi Koneksi**:
    - Buka file `includes/db.php`.
    - Sesuaikan konfigurasi database jika diperlukan (default: host=`localhost`, user=`root`, password=``, db=`managemen_sekolah`).

## Penggunaan

1. Buka browser dan akses `http://localhost/managemen_sekolah`.
2. Halaman Dashboard akan muncul.
3. Gunakan sidebar untuk navigasi ke berbagai modul.
4. Untuk mencetak laporan, buka menu **Laporan**, pilih jenis laporan, dan klik tombol "Cetak Laporan".

## Struktur Folder

- `css/`: File stylesheet (`style.css`).
- `includes/`: File konfigurasi database (`db.php`).
- `pages/`: Halaman-halaman modul (CRUD).
- `index.php`: Halaman utama dan dashboard.
- `laporan.php`: Halaman laporan.
- `schema.sql`: Skema database.
