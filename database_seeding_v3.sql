-- Database Initialization Script for Schema V3
-- Includes: users, tahun_ajaran, semester, kelas, siswa, poin_kategori, 
--           poin_pelanggaran, poin_prestasi, mata_pelajaran, jam_pelajaran,
--           jadwal_kelas, absensi, aktivitas_siswa, settings, activity_logs, notifications
SET FOREIGN_KEY_CHECKS = 0;
-- Cleanup Legacy & Backup Tables (from previous migrations/versions)
DROP TABLE IF EXISTS admin,
guru,
absensi_v2_backup_1768051808,
jadwal_kelas_old_1768047491,
jadwal_kelas_old_1768047944,
jadwal_kelas_v2_backup_1768051808,
jam_pelajaran_old_1768047491,
jam_pelajaran_old_1768047944,
jam_pelajaran_v2_backup_1768051808,
kelas_old_1768047491,
kelas_old_1768047944;
-- 1. USERS
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'guru', 'siswa') NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    no_hp VARCHAR(20),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
INSERT INTO users (
        username,
        password,
        role,
        nama_lengkap,
        email,
        no_hp,
        status,
        last_login
    )
VALUES (
        'zulkifli.admin',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
        'admin',
        'Zulkifli Mansur, S.Kom',
        'zulkifli.m@sekolah.sch.id',
        '081198765432',
        'aktif',
        '2024-09-05 08:30:00'
    ),
    (
        'ahmad.subardjo',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
        'guru',
        'Drs. H. Ahmad Subardjo, M.Pd',
        'ahmad.subardjo@sekolah.sch.id',
        '081211223344',
        'aktif',
        '2024-09-05 07:15:00'
    ),
    (
        'siti.fatimah',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
        'guru',
        'Hj. Siti Fatimah, S.Pd, M.Si',
        'siti.fatimah@sekolah.sch.id',
        '081322334455',
        'aktif',
        '2024-09-05 07:45:00'
    ),
    (
        'bambang.wijaya',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
        'guru',
        'Ir. Bambang Wijaya, M.T',
        'bambang.wijaya@sekolah.sch.id',
        '081233445566',
        'aktif',
        '2024-09-04 14:20:00'
    ),
    (
        'putu.ratnasari',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
        'guru',
        'Luh Putu Ratnasari, M.Pd',
        'putu.ratnasari@sekolah.sch.id',
        '081244556677',
        'aktif',
        '2024-09-05 07:30:00'
    ),
    (
        'haikal.arsyad',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
        'guru',
        'M. Haikal Arsyad, S.Ag',
        'haikal.arsyad@sekolah.sch.id',
        '081255667788',
        'aktif',
        '2024-09-05 08:00:00'
    ),
    (
        'dewi.puspa',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
        'guru',
        'Dewi Puspa, S.Pd, M.Hum',
        'dewi.puspa@sekolah.sch.id',
        '085299887766',
        'aktif',
        '2024-09-05 07:50:00'
    ),
    (
        'rizky.syahputra',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
        'siswa',
        'Muhammad Rizky Syahputra',
        'rizky.syahputra@student.sch.id',
        '081266778899',
        'aktif',
        '2024-09-05 07:00:00'
    ),
    (
        'ananda.putri',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
        'siswa',
        'Ananda Putri Maharani',
        'ananda.putri@student.sch.id',
        '081277889900',
        'aktif',
        '2024-09-04 16:30:00'
    );
-- 2. TAHUN_AJARAN
DROP TABLE IF EXISTS tahun_ajaran;
CREATE TABLE tahun_ajaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tahun_ajaran VARCHAR(20) NOT NULL,
    status ENUM('aktif', 'nonaktif') DEFAULT 'nonaktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
INSERT INTO tahun_ajaran (tahun_ajaran, status)
VALUES ('2020/2021', 'nonaktif'),
    ('2021/2022', 'nonaktif'),
    ('2022/2023', 'nonaktif'),
    ('2023/2024', 'nonaktif'),
    ('2024/2025', 'aktif');
-- 3. SEMESTER
DROP TABLE IF EXISTS semester;
CREATE TABLE semester (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tahun_ajaran_id BIGINT UNSIGNED,
    semester ENUM('Ganjil', 'Genap') NOT NULL,
    status ENUM('aktif', 'nonaktif') DEFAULT 'nonaktif',
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tahun_ajaran_id) REFERENCES tahun_ajaran(id) ON DELETE CASCADE
);
INSERT INTO semester (
        tahun_ajaran_id,
        semester,
        status,
        tanggal_mulai,
        tanggal_selesai
    )
VALUES (5, 'Ganjil', 'aktif', '2024-07-01', '2024-12-31'),
    (
        5,
        'Genap',
        'nonaktif',
        '2025-01-01',
        '2025-06-30'
    ),
    (
        4,
        'Ganjil',
        'nonaktif',
        '2023-07-01',
        '2023-12-31'
    ),
    (
        4,
        'Genap',
        'nonaktif',
        '2024-01-01',
        '2024-06-30'
    ),
    (
        3,
        'Ganjil',
        'nonaktif',
        '2022-07-01',
        '2022-12-31'
    );
-- 4. KELAS
DROP TABLE IF EXISTS kelas;
CREATE TABLE kelas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(50) NOT NULL,
    wali_kelas_id BIGINT UNSIGNED,
    tingkat ENUM('10', '11', '12') NOT NULL,
    jurusan VARCHAR(50),
    kapasitas INT,
    tahun_ajaran_id BIGINT UNSIGNED,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (wali_kelas_id) REFERENCES users(id) ON DELETE
    SET NULL,
        FOREIGN KEY (tahun_ajaran_id) REFERENCES tahun_ajaran(id) ON DELETE
    SET NULL
);
INSERT INTO kelas (
        nama_kelas,
        wali_kelas_id,
        tingkat,
        jurusan,
        kapasitas,
        tahun_ajaran_id
    )
VALUES ('X IPA 1', 2, '10', 'IPA', 36, 5),
    ('X IPS 1', 3, '10', 'IPS', 36, 5),
    ('XI IPA 1', 2, '11', 'IPA', 36, 5),
    ('XI IPS 1', 3, '11', 'IPS', 36, 5),
    ('XII IPA 1', 2, '12', 'IPA', 36, 5);
-- 5. SISWA
DROP TABLE IF EXISTS siswa;
CREATE TABLE siswa (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    nis VARCHAR(20) UNIQUE,
    nisn VARCHAR(20) UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L', 'P'),
    tempat_lahir VARCHAR(100),
    tanggal_lahir DATE,
    alamat TEXT,
    no_hp VARCHAR(20),
    email VARCHAR(100),
    kelas_id BIGINT UNSIGNED,
    foto VARCHAR(255),
    status ENUM('aktif', 'lulus', 'pindah', 'keluar') DEFAULT 'aktif',
    total_poin_prestasi INT DEFAULT 0,
    total_poin_pelanggaran INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE
    SET NULL
);
INSERT INTO siswa (
        user_id,
        nis,
        nisn,
        nama_lengkap,
        tempat_lahir,
        tanggal_lahir,
        jenis_kelamin,
        alamat,
        no_hp,
        email,
        kelas_id,
        status
    )
VALUES (
        8,
        '2023001',
        '0012345678',
        'Muhammad Rizky Syahputra',
        'Jakarta',
        '2008-05-15',
        'L',
        'Jl. Merdeka No. 10, Jakarta Pusat',
        '081266778899',
        'rizky.syahputra@student.sch.id',
        1,
        'aktif'
    ),
    (
        9,
        '2023002',
        '0023456789',
        'Ananda Putri Maharani',
        'Bandung',
        '2008-08-20',
        'P',
        'Jl. Cikutra No. 45, Bandung',
        '081277889900',
        'ananda.putri@student.sch.id',
        1,
        'aktif'
    ),
    (
        NULL,
        '2425003',
        '0012345680',
        'Bagus Setiawan',
        'Surabaya',
        '2008-02-10',
        'L',
        'Jl. Pemuda No. 88, Surabaya',
        NULL,
        NULL,
        1,
        'aktif'
    ),
    (
        NULL,
        '2425004',
        '0012345681',
        'Citra Lestari',
        'Yogyakarta',
        '2008-11-25',
        'P',
        'Jl. Malioboro No. 5, Yogyakarta',
        NULL,
        NULL,
        1,
        'aktif'
    ),
    (
        NULL,
        '2425005',
        '0012345682',
        'Dimas Anggara',
        'Semarang',
        '2008-03-05',
        'L',
        'Jl. Pandanaran No. 101, Semarang',
        NULL,
        NULL,
        2,
        'aktif'
    ),
    (
        NULL,
        '2425006',
        '0012345683',
        'Elisa Putri',
        'Bogor',
        '2008-12-12',
        'P',
        'Jl. Pajajaran No. 30, Bogor',
        NULL,
        NULL,
        2,
        'aktif'
    ),
    (
        NULL,
        '2425007',
        '0012345684',
        'Farhan Ramadhan',
        'Jakarta',
        '2008-07-07',
        'L',
        'Jl. Antasari No. 22, Jakarta Selatan',
        NULL,
        NULL,
        3,
        'aktif'
    ),
    (
        NULL,
        '2425008',
        '0012345685',
        'Giska Amelia',
        'Solo',
        '2008-09-09',
        'P',
        'Jl. Slamet Riyadi No. 45, Solo',
        NULL,
        NULL,
        3,
        'aktif'
    ),
    (
        NULL,
        '2425009',
        '0012345686',
        'Hendra Wijaya',
        'Malang',
        '2008-04-21',
        'L',
        'Jl. Ijen No. 14, Malang',
        NULL,
        NULL,
        4,
        'aktif'
    ),
    (
        NULL,
        '2425010',
        '0012345687',
        'Intan Permata',
        'Medan',
        '2008-01-30',
        'P',
        'Jl. Sisingamangaraja No. 7, Medan',
        NULL,
        NULL,
        4,
        'aktif'
    );
-- 6. POIN_KATEGORI
DROP TABLE IF EXISTS poin_kategori;
CREATE TABLE poin_kategori (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jenis ENUM('prestasi', 'pelanggaran') NOT NULL,
    nama_kategori VARCHAR(100) NOT NULL,
    poin_min INT,
    poin_max INT,
    sanksi TEXT,
    penghargaan TEXT,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
INSERT INTO poin_kategori (
        jenis,
        nama_kategori,
        poin_min,
        poin_max,
        sanksi,
        penghargaan
    )
VALUES (
        'prestasi',
        'Akademik Internasional',
        50,
        100,
        NULL,
        'Sertifikat & Beasiswa'
    ),
    (
        'prestasi',
        'Akademik Nasional',
        25,
        50,
        NULL,
        'Sertifikat'
    ),
    (
        'pelanggaran',
        'Kedisiplinan Ringan',
        5,
        20,
        'Teguran Lisan',
        NULL
    ),
    (
        'pelanggaran',
        'Kedisiplinan Sedang',
        21,
        50,
        'Skorsing 3 Hari',
        NULL
    ),
    (
        'pelanggaran',
        'Kedisiplinan Berat',
        51,
        100,
        'Drop Out',
        NULL
    );
-- 7. POIN_PELANGGARAN
DROP TABLE IF EXISTS poin_pelanggaran;
CREATE TABLE poin_pelanggaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED,
    jenis_pelanggaran VARCHAR(100),
    kategori_pelanggaran BIGINT UNSIGNED,
    deskripsi TEXT,
    poin INT,
    tanggal DATE,
    sanksi TEXT,
    lokasi VARCHAR(100),
    saksi VARCHAR(255),
    ditindak_oleh BIGINT UNSIGNED,
    status ENUM('open', 'investigation', 'resolved', 'closed') DEFAULT 'open',
    tindak_lanjut TEXT,
    follow_up_by BIGINT UNSIGNED,
    follow_up_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_pelanggaran) REFERENCES poin_kategori(id) ON DELETE
    SET NULL,
        FOREIGN KEY (ditindak_oleh) REFERENCES users(id) ON DELETE
    SET NULL,
        FOREIGN KEY (follow_up_by) REFERENCES users(id) ON DELETE
    SET NULL
);
INSERT INTO poin_pelanggaran (
        siswa_id,
        jenis_pelanggaran,
        kategori_pelanggaran,
        deskripsi,
        poin,
        tanggal,
        lokasi,
        ditindak_oleh,
        status
    )
VALUES (
        8,
        'Ringan',
        3,
        'Terlambat masuk sekolah (lebih dari 15 menit)',
        5,
        '2024-09-01',
        'Gerbang Utama',
        2,
        'resolved'
    ),
    (
        9,
        'Ringan',
        3,
        'Tidak memakai dasi dan sabuk saat upacara',
        5,
        '2024-09-02',
        'Lapangan Upacara',
        2,
        'resolved'
    ),
    (
        8,
        'Sedang',
        2,
        'Rambut gondrong/tidak rapi sesuai aturan',
        15,
        '2024-09-03',
        'R. Kelas 10-A',
        5,
        'pending'
    );
INSERT INTO poin_pelanggaran (
        siswa_id,
        jenis_pelanggaran,
        kategori_pelanggaran,
        deskripsi,
        poin,
        tanggal,
        lokasi,
        ditindak_oleh,
        status
    )
VALUES (
        3,
        'Sedang',
        4,
        'Bolos jam pelajaran',
        25,
        '2024-09-05',
        'Kantin',
        3,
        'open'
    ),
    (
        4,
        'Ringan',
        3,
        'Membuang sampah sembarangan',
        5,
        '2024-09-06',
        'Koridor',
        2,
        'resolved'
    ),
    (
        5,
        'Berat',
        5,
        'Berkelahi di lingkungan sekolah',
        75,
        '2024-09-10',
        'Halaman Belakang',
        3,
        'investigation'
    );
-- 8. POIN_PRESTASI
DROP TABLE IF EXISTS poin_prestasi;
CREATE TABLE poin_prestasi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED,
    jenis_prestasi VARCHAR(100),
    kategori BIGINT UNSIGNED,
    nama_prestasi VARCHAR(100),
    deskripsi TEXT,
    tingkat VARCHAR(50),
    peringkat VARCHAR(50),
    poin INT,
    tanggal DATE,
    penyelenggara VARCHAR(100),
    lokasi VARCHAR(100),
    keterangan TEXT,
    dokumen VARCHAR(255),
    foto VARCHAR(255),
    created_by BIGINT UNSIGNED,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    approved_by BIGINT UNSIGNED,
    approved_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori) REFERENCES poin_kategori(id) ON DELETE
    SET NULL,
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE
    SET NULL,
        FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE
    SET NULL
);
INSERT INTO poin_prestasi (
        siswa_id,
        jenis_prestasi,
        kategori,
        nama_prestasi,
        deskripsi,
        tingkat,
        peringkat,
        poin,
        tanggal,
        penyelenggara,
        status,
        approved_by,
        approved_at
    )
VALUES (
        1,
        'Akademik',
        1,
        'Olimpiade Matematika Internasional',
        'Juara 1 Lomba Matematika',
        'Internasional',
        '1',
        100,
        '2024-08-15',
        'UNESCO',
        'approved',
        1,
        '2024-08-20'
    ),
    (
        2,
        'Non-Akademik',
        2,
        'Lomba Lukis Nasional',
        'Harapan 1 Melukis',
        'Nasional',
        'Harapan 1',
        30,
        '2024-08-10',
        'Kemendikbud',
        'approved',
        1,
        '2024-08-12'
    ),
    (
        3,
        'Akademik',
        2,
        'Lomba Debat Bahasa Inggris',
        'Finalis Debat',
        'Nasional',
        'Finalis',
        25,
        '2024-08-25',
        'Universitas Indonesia',
        'pending',
        NULL,
        NULL
    ),
    (
        4,
        'Non-Akademik',
        2,
        'Turnamen Futsal Regional',
        'Juara 3 Futsal',
        'Provinsi',
        '3',
        20,
        '2024-09-01',
        'Dispora',
        'approved',
        1,
        '2024-09-05'
    ),
    (
        5,
        'Akademik',
        2,
        'Lomba Karya Ilmiah',
        'Peserta LKTIN',
        'Nasional',
        'Peserta',
        10,
        '2024-09-03',
        'LIPI',
        'rejected',
        1,
        '2024-09-04'
    );
-- 9. MATA_PELAJARAN
DROP TABLE IF EXISTS mata_pelajaran;
CREATE TABLE mata_pelajaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_mapel VARCHAR(20) UNIQUE,
    nama_mapel VARCHAR(100) NOT NULL,
    kategori VARCHAR(50),
    tingkat ENUM('10', '11', '12'),
    deskripsi TEXT,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
INSERT INTO mata_pelajaran (
        kode_mapel,
        nama_mapel,
        kategori,
        tingkat,
        status
    )
VALUES ('MAT-10', 'Matematika', 'Wajib', '10', 'aktif'),
    ('BIO-10', 'Biologi', 'Peminatan', '10', 'aktif'),
    ('FIS-10', 'Fisika', 'Peminatan', '10', 'aktif'),
    ('KIM-10', 'Kimia', 'Peminatan', '10', 'aktif'),
    (
        'BIND-10',
        'Bahasa Indonesia',
        'Wajib',
        '10',
        'aktif'
    );
-- 10. JAM_PELAJARAN
DROP TABLE IF EXISTS jam_pelajaran;
CREATE TABLE jam_pelajaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sesi INT NOT NULL,
    hari ENUM(
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu'
    ),
    jam_mulai TIME,
    jam_selesai TIME,
    keterangan VARCHAR(100),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
INSERT INTO jam_pelajaran (sesi, hari, jam_mulai, jam_selesai, keterangan)
VALUES (1, 'Senin', '07:30:00', '09:00:00', 'Sesi 1'),
    (2, 'Senin', '09:15:00', '10:45:00', 'Sesi 2'),
    (3, 'Senin', '11:00:00', '12:30:00', 'Sesi 3'),
    (4, 'Senin', '13:30:00', '15:00:00', 'Sesi 4'),
    (1, 'Selasa', '07:30:00', '09:00:00', 'Sesi 1'),
    (2, 'Selasa', '09:15:00', '10:45:00', 'Sesi 2'),
    (3, 'Selasa', '11:00:00', '12:30:00', 'Sesi 3'),
    (4, 'Selasa', '13:30:00', '15:00:00', 'Sesi 4'),
    (1, 'Rabu', '07:30:00', '09:00:00', 'Sesi 1'),
    (2, 'Rabu', '09:15:00', '10:45:00', 'Sesi 2'),
    (3, 'Rabu', '11:00:00', '12:30:00', 'Sesi 3'),
    (4, 'Rabu', '13:30:00', '15:00:00', 'Sesi 4'),
    (1, 'Kamis', '07:30:00', '09:00:00', 'Sesi 1'),
    (2, 'Kamis', '09:15:00', '10:45:00', 'Sesi 2'),
    (3, 'Kamis', '11:00:00', '12:30:00', 'Sesi 3'),
    (4, 'Kamis', '13:30:00', '15:00:00', 'Sesi 4'),
    (1, 'Jumat', '07:30:00', '09:00:00', 'Sesi 1'),
    (2, 'Jumat', '09:30:00', '11:00:00', 'Sesi 2'),
    (3, 'Sabtu', '07:30:00', '09:00:00', 'Sesi 1'),
    (4, 'Sabtu', '09:15:00', '10:45:00', 'Sesi 2');
-- 11. JADWAL_KELAS
DROP TABLE IF EXISTS jadwal_kelas;
CREATE TABLE jadwal_kelas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kelas_id BIGINT UNSIGNED,
    mapel_id BIGINT UNSIGNED,
    guru_id BIGINT UNSIGNED,
    hari ENUM(
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu'
    ),
    sesi INT,
    ruangan VARCHAR(50),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
    FOREIGN KEY (mapel_id) REFERENCES mata_pelajaran(id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES users(id) ON DELETE CASCADE
);
INSERT INTO jadwal_kelas (kelas_id, mapel_id, guru_id, hari, sesi, ruangan)
VALUES (1, 1, 2, 'Senin', 1, 'R.101'),
    -- Math: Ahmad Subardjo
    (1, 1, 2, 'Senin', 2, 'R.101'),
    (1, 2, 3, 'Senin', 3, 'Lab Bio'),
    -- Bio: Siti Fatimah
    (1, 4, 5, 'Senin', 4, 'Lab Kim'),
    -- Chem: Luh Putu
    (1, 5, 4, 'Selasa', 1, 'R.101'),
    -- B. Indo: Bambang
    (1, 6, 6, 'Selasa', 2, 'Lap. Olahraga'),
    -- Penjas: Haikal
    (1, 1, 2, 'Selasa', 3, 'R.101'),
    (2, 1, 2, 'Rabu', 1, 'R.201'),
    (2, 2, 3, 'Rabu', 2, 'Lab Bio'),
    (2, 3, 3, 'Rabu', 3, 'R.201'),
    (3, 4, 5, 'Kamis', 1, 'Lab Kim'),
    (3, 7, 7, 'Kamis', 2, 'Studio Seni'),
    -- Seni: Dewi Puspa
    (4, 1, 2, 'Jumat', 1, 'R.301'),
    (5, 5, 4, 'Sabtu', 1, 'R.401');
-- 12. ABSENSI
DROP TABLE IF EXISTS absensi;
CREATE TABLE absensi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED,
    kelas_id BIGINT UNSIGNED,
    mapel_id BIGINT UNSIGNED,
    tanggal DATE,
    jam TIME,
    status ENUM('Hadir', 'Sakit', 'Izin', 'Alpa') NOT NULL,
    keterangan TEXT,
    created_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
    FOREIGN KEY (mapel_id) REFERENCES mata_pelajaran(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE
    SET NULL
);
INSERT INTO absensi (
        siswa_id,
        kelas_id,
        mapel_id,
        tanggal,
        jam,
        status,
        created_by
    )
VALUES (1, 1, 1, '2024-09-02', '07:05:00', 'Hadir', 2),
    (2, 1, 1, '2024-09-02', '07:08:00', 'Hadir', 2),
    (3, 1, 1, '2024-09-02', '07:15:00', 'Hadir', 2),
    (4, 2, 1, '2024-09-02', '07:30:00', 'Sakit', 3),
    (5, 2, 1, '2024-09-02', '07:35:00', 'Izin', 3);
-- 13. AKTIVITAS_SISWA
DROP TABLE IF EXISTS aktivitas_siswa;
CREATE TABLE aktivitas_siswa (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED,
    jenis_aktivitas VARCHAR(100),
    deskripsi TEXT,
    tanggal DATE,
    poin INT,
    status VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
);
INSERT INTO aktivitas_siswa (
        siswa_id,
        jenis_aktivitas,
        deskripsi,
        tanggal,
        poin,
        status
    )
VALUES (
        1,
        'Eskul',
        'Latihan Basket - Persiapan DBL',
        '2024-09-01',
        2,
        'Selesai'
    ),
    (
        2,
        'Eskul',
        'Latihan Tari Tradisional',
        '2024-09-01',
        2,
        'Selesai'
    ),
    (
        3,
        'Organisasi',
        'Rapat Koordinasi OSIS',
        '2024-09-02',
        3,
        'Selesai'
    ),
    (
        4,
        'Sosial',
        'Bakti Sosial Panti Asuhan',
        '2024-09-03',
        5,
        'Selesai'
    ),
    (
        5,
        'Eskul',
        'Latihan Pramuka Mingguan',
        '2024-09-04',
        2,
        'Selesai'
    ),
    (
        6,
        'Eskul',
        'Latihan Futsal',
        '2024-09-05',
        2,
        'Selesai'
    ),
    (
        7,
        'Organisasi',
        'PMR - Pelatihan P3K',
        '2024-09-06',
        3,
        'Selesai'
    );
-- 14. SETTINGS
DROP TABLE IF EXISTS settings;
CREATE TABLE settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    meta_key VARCHAR(100) UNIQUE NOT NULL,
    meta_value TEXT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
INSERT INTO settings (meta_key, meta_value, description)
VALUES (
        'school_name',
        'SMA Negeri 1 Maju Jaya',
        'Nama Sekolah'
    ),
    (
        'school_address',
        'Jl. Pendidikan No. 123',
        'Alamat Sekolah'
    ),
    (
        'academic_year',
        '2024/2025',
        'Tahun Ajaran Aktif'
    ),
    (
        'headmaster_name',
        'Drs. H. Mulyono',
        'Nama Kepala Sekolah'
    ),
    ('school_logo', 'logo.png', 'Logo Sekolah');
-- 15. ACTIVITY_LOGS
DROP TABLE IF EXISTS activity_logs;
CREATE TABLE activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    action VARCHAR(100),
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE
    SET NULL
);
INSERT INTO activity_logs (user_id, action, description, ip_address)
VALUES (
        1,
        'login',
        'Zulkifli Mansur (Admin) login ke sistem',
        '192.168.1.10'
    ),
    (
        2,
        'login',
        'Drs. H. Ahmad Subardjo (Guru) login ke sistem',
        '192.168.1.25'
    ),
    (
        2,
        'input_nilai',
        'Drs. H. Ahmad Subardjo menginput nilai Matematika Kelas 10-A',
        '192.168.1.25'
    ),
    (
        3,
        'login',
        'Hj. Siti Fatimah (Guru) login ke sistem',
        '192.168.1.42'
    ),
    (
        3,
        'absen_siswa',
        'Hj. Siti Fatimah melakukan absensi untuk Kelas 10-B',
        '192.168.1.42'
    ),
    (
        1,
        'update_settings',
        'Admin memperbarui konfigurasi tahun ajaran 2024/2025',
        '192.168.1.10'
    ),
    (
        7,
        'login',
        'Muhammad Rizky Syahputra (Siswa) melihat rapor semester ganjil',
        '192.168.1.105'
    );
-- 16. NOTIFICATIONS
DROP TABLE IF EXISTS notifications;
CREATE TABLE notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    title VARCHAR(100),
    message TEXT,
    status ENUM('unread', 'read') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
INSERT INTO notifications (user_id, title, message, status)
VALUES (
        4,
        'Poin Baru',
        'Anda mendapatkan 100 poin dari prestasi Matematika',
        'unread'
    ),
    (
        5,
        'Absensi',
        'Anda tercatat Izin hari ini',
        'unread'
    ),
    (
        1,
        'System',
        'Backup database berhasil dilakukan',
        'read'
    ),
    (
        2,
        'Jadwal',
        'Perubahan jadwal mengajar hari Senin',
        'unread'
    ),
    (
        4,
        'Pelanggaran',
        'Anda mendapatkan 5 poin pelanggaran (Terlambat)',
        'unread'
    );
-- 17. EKSTRAKURIKULER
DROP TABLE IF EXISTS ekstrakurikuler;
CREATE TABLE ekstrakurikuler (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_ekskul VARCHAR(100) NOT NULL,
    pembina_id BIGINT UNSIGNED,
    jadwal_hari VARCHAR(50),
    waktu TIME,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pembina_id) REFERENCES users(id) ON DELETE
    SET NULL
);
INSERT INTO ekstrakurikuler (nama_ekskul, pembina_id, jadwal_hari, waktu)
VALUES ('Pramuka', 3, 'Jumat', '15:00:00'),
    ('PMR', 5, 'Sabtu', '08:00:00'),
    ('Paskibra', 4, 'Sabtu', '10:00:00'),
    ('Karya Ilmiah Remaja', 6, 'Kamis', '15:30:00');
-- 18. INVENTARIS
DROP TABLE IF EXISTS inventaris;
CREATE TABLE inventaris (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) UNIQUE NOT NULL,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(50),
    jumlah INT DEFAULT 0,
    kondisi ENUM('Baik', 'Rusak Ringan', 'Rusak Berat') DEFAULT 'Baik',
    lokasi VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO inventaris (
        kode_barang,
        nama_barang,
        kategori,
        jumlah,
        kondisi,
        lokasi
    )
VALUES (
        'BRG001',
        'Kursi Guru',
        'Mebel',
        30,
        'Baik',
        'Gudang Utama'
    ),
    (
        'BRG002',
        'Meja Siswa',
        'Mebel',
        200,
        'Baik',
        'Ruang Kelas'
    ),
    (
        'BRG003',
        'Proyektor Epson',
        'Elektronik',
        10,
        'Rusak Ringan',
        'Laboratorium'
    ),
    (
        'BRG004',
        'Papan Tulis Whiteboard',
        'Mebel',
        15,
        'Baik',
        'Ruang Kelas'
    );
-- 19. PENGUMUMAN
DROP TABLE IF EXISTS pengumuman;
CREATE TABLE pengumuman (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    konten TEXT NOT NULL,
    target_role ENUM('semua', 'admin', 'guru', 'siswa') DEFAULT 'semua',
    penulis_id BIGINT UNSIGNED,
    status ENUM('aktif', 'arsip') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (penulis_id) REFERENCES users(id) ON DELETE
    SET NULL
);
INSERT INTO pengumuman (judul, konten, target_role, penulis_id)
VALUES (
        'Libur Semester Ganjil',
        'Libur semester ganjil dimulai tanggal 22 Desember 2024.',
        'semua',
        1
    ),
    (
        'Rapat Guru Bulanan',
        'Rapat koordinasi guru akan dilaksanakan pada Sabtu ini.',
        'guru',
        1
    ),
    (
        'Pelajaran Tambahan Kelas XII',
        'Siswa kelas XII diharapkan mengikuti pendalaman materi.',
        'siswa',
        4
    );
-- 20. PEMBAYARAN SPP
DROP TABLE IF EXISTS pembayaran_spp;
CREATE TABLE pembayaran_spp (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED NOT NULL,
    semester_id BIGINT UNSIGNED NOT NULL,
    bulan VARCHAR(20) NOT NULL,
    jumlah_bayar DECIMAL(12, 2) NOT NULL,
    tanggal_bayar DATE,
    status ENUM('Lunas', 'Belum Lunas') DEFAULT 'Belum Lunas',
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (semester_id) REFERENCES semester(id) ON DELETE CASCADE
);
INSERT INTO pembayaran_spp (
        siswa_id,
        semester_id,
        bulan,
        jumlah_bayar,
        tanggal_bayar,
        status
    )
VALUES (1, 5, 'Juli', 500000, '2024-07-10', 'Lunas'),
    (1, 5, 'Agustus', 500000, '2024-08-05', 'Lunas'),
    (2, 5, 'Juli', 500000, '2024-07-12', 'Lunas'),
    (2, 5, 'Agustus', 500000, NULL, 'Belum Lunas');
SET FOREIGN_KEY_CHECKS = 1;
-- Refresh Student Total Points (calculated from prestasi/pelanggaran)
UPDATE siswa s
SET total_poin_prestasi = (
        SELECT IFNULL(SUM(poin), 0)
        FROM poin_prestasi
        WHERE siswa_id = s.id
            AND status = 'approved'
    );
UPDATE siswa s
SET total_poin_pelanggaran = (
        SELECT IFNULL(SUM(poin), 0)
        FROM poin_pelanggaran
        WHERE siswa_id = s.id
    );