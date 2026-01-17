-- Database Schema V2
SET FOREIGN_KEY_CHECKS = 0;
-- 1. USERS
-- Consolidates Admin, Guru, and Staff. Students might log in here too if they have roles.
CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L', 'P'),
    nip VARCHAR(20),
    -- For teachers/staff
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    alamat TEXT,
    no_telepon VARCHAR(20),
    email VARCHAR(100) UNIQUE,
    role ENUM('admin', 'guru', 'siswa', 'staff') NOT NULL DEFAULT 'siswa',
    jabatan VARCHAR(50),
    -- For staff structure
    bidang_studi VARCHAR(50),
    -- For teachers
    foto VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- 2. KELAS
CREATE TABLE IF NOT EXISTS kelas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_kelas VARCHAR(20) NOT NULL UNIQUE,
    nama_kelas VARCHAR(50) NOT NULL,
    tingkat VARCHAR(10),
    -- 10, 11, 12
    jurusan VARCHAR(50),
    -- IPA, IPS, DLL
    wali_kelas_id BIGINT UNSIGNED,
    kapasitas INT DEFAULT 30,
    ruangan VARCHAR(50),
    tahun_ajaran VARCHAR(20),
    semester VARCHAR(10),
    -- Ganjil/Genap
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (wali_kelas_id) REFERENCES users(id) ON DELETE
    SET NULL
);
-- 3. SISWA
-- Detailed student profile
CREATE TABLE IF NOT EXISTS siswa (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED UNIQUE,
    -- Link to users table for login
    nis VARCHAR(20) UNIQUE,
    nisn VARCHAR(20) UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L', 'P'),
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    agama VARCHAR(20),
    rt_rw VARCHAR(20),
    kelurahan VARCHAR(50),
    kecamatan VARCHAR(50),
    kota VARCHAR(50),
    provinsi VARCHAR(50),
    kode_pos VARCHAR(10),
    no_telepon VARCHAR(20),
    email VARCHAR(100),
    nama_ayah VARCHAR(100),
    nama_ibu VARCHAR(100),
    pekerjaan_ayah VARCHAR(50),
    pekerjaan_ibu VARCHAR(50),
    no_telepon_ortu VARCHAR(20),
    kelas_id BIGINT UNSIGNED,
    foto VARCHAR(255),
    status ENUM('aktif', 'lulus', 'pindah', 'keluar') DEFAULT 'aktif',
    tahun_masuk YEAR,
    tahun_keluar YEAR,
    total_poin_prestasi INT DEFAULT 0,
    total_poin_pelanggaran INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE
    SET NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE
    SET NULL
);
-- 4. MATA PELAJARAN
CREATE TABLE IF NOT EXISTS mata_pelajaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_mapel VARCHAR(20) UNIQUE,
    nama_pelajaran VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    kkcm INT DEFAULT 75,
    -- Kriteria Ketuntasan Minimal
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- 5. JAM PELAJARAN
CREATE TABLE IF NOT EXISTS jam_pelajaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_jam VARCHAR(50),
    -- e.g. "Jam Ke-1"
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    is_istirahat BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- 6. JADWAL KELAS
CREATE TABLE IF NOT EXISTS jadwal_kelas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kelas_id BIGINT UNSIGNED NOT NULL,
    mata_pelajaran_id BIGINT UNSIGNED NOT NULL,
    guru_id BIGINT UNSIGNED NOT NULL,
    jam_pelajaran_id BIGINT UNSIGNED NOT NULL,
    hari ENUM(
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu'
    ) NOT NULL,
    semester VARCHAR(10),
    tahun_ajaran VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
    FOREIGN KEY (mata_pelajaran_id) REFERENCES mata_pelajaran(id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (jam_pelajaran_id) REFERENCES jam_pelajaran(id) ON DELETE CASCADE
);
-- 7. ABSENSI
CREATE TABLE IF NOT EXISTS absensi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED NOT NULL,
    kelas_id BIGINT UNSIGNED NOT NULL,
    tanggal DATE NOT NULL,
    status ENUM('Hadir', 'Sakit', 'Izin', 'Alpa') NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE
);
-- 10. POIN KATEGORI
CREATE TABLE IF NOT EXISTS poin_kategori (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    -- e.g., "Kedisiplinan", "Akademik"
    jenis ENUM('prestasi', 'pelanggaran') NOT NULL,
    poin_default INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- 8. POIN PRESTASI
CREATE TABLE IF NOT EXISTS poin_prestasi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED NOT NULL,
    kategori_id BIGINT UNSIGNED,
    judul VARCHAR(100) NOT NULL,
    keterangan TEXT,
    poin INT NOT NULL,
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_id) REFERENCES poin_kategori(id) ON DELETE
    SET NULL
);
-- 9. POIN PELANGGARAN
CREATE TABLE IF NOT EXISTS poin_pelanggaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED NOT NULL,
    kategori_id BIGINT UNSIGNED,
    judul VARCHAR(100) NOT NULL,
    keterangan TEXT,
    poin INT NOT NULL,
    -- Ensure this is treated as negative impact or just magnitude usually
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_id) REFERENCES poin_kategori(id) ON DELETE
    SET NULL
);
-- 11. SEMESTER
CREATE TABLE IF NOT EXISTS semester (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_semester VARCHAR(20) NOT NULL,
    -- 'Ganjil', 'Genap'
    status ENUM('aktif', 'nonaktif') DEFAULT 'nonaktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- 12. TAHUN AJARAN
CREATE TABLE IF NOT EXISTS tahun_ajaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_tahun VARCHAR(20) NOT NULL,
    -- '2023/2024'
    status ENUM('aktif', 'nonaktif') DEFAULT 'nonaktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- 13. AKTIVITAS SISWA (Ekstrakurikuler etc)
CREATE TABLE IF NOT EXISTS aktivitas_siswa (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_aktivitas VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    pembina_id BIGINT UNSIGNED,
    hari VARCHAR(20),
    jam_mulai TIME,
    jam_selesai TIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (pembina_id) REFERENCES users(id) ON DELETE
    SET NULL
);
-- 14. SETTINGS
CREATE TABLE IF NOT EXISTS settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) NOT NULL UNIQUE,
    setting_value TEXT,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- 15. ACTIVITY LOGS
CREATE TABLE IF NOT EXISTS activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    action VARCHAR(50) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE
    SET NULL
);
-- 16. NOTIFICATIONS
CREATE TABLE IF NOT EXISTS notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
SET FOREIGN_KEY_CHECKS = 1;