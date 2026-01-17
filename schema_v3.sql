-- Database Schema V3
SET FOREIGN_KEY_CHECKS = 0;
-- Keep core tables from V2 that were not requested to change, but user said "rubah database menjadi seperti ini" for specific tables.
-- I will assume USERS, KELAS, SISWA remain as base, but will re-create requested tables.
-- MATA_PELAJARAN
DROP TABLE IF EXISTS mata_pelajaran;
CREATE TABLE mata_pelajaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_mapel VARCHAR(50),
    nama_mapel VARCHAR(100) NOT NULL,
    kategori VARCHAR(50),
    -- e.g. Muatan Nasional, Muatan Kewilayahan
    tingkat INT,
    -- 10, 11, 12
    jurusan VARCHAR(50),
    -- IPA, IPS
    guru_id BIGINT UNSIGNED,
    kelas_id BIGINT UNSIGNED,
    semester VARCHAR(20),
    -- Ganjil/Genap
    tahun_ajaran VARCHAR(20),
    -- 2023/2024
    jam_per_minggu INT,
    deskripsi TEXT,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (guru_id) REFERENCES users(id) ON DELETE
    SET NULL,
        FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE
    SET NULL
);
-- JAM_PELAJARAN
DROP TABLE IF EXISTS jam_pelajaran;
CREATE TABLE jam_pelajaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sesi VARCHAR(20),
    -- "1", "2", "Istirahat"
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    keterangan VARCHAR(255),
    jenis ENUM('KBM', 'Istirahat', 'Upacara', 'Lainnya') DEFAULT 'KBM',
    hari VARCHAR(20),
    -- Senin, Selasa...
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- JADWAL_KELAS
DROP TABLE IF EXISTS jadwal_kelas;
CREATE TABLE jadwal_kelas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hari VARCHAR(20),
    sesi VARCHAR(20),
    -- Link to jam_pelajaran.sesi? Or just a label.
    mapel_id BIGINT UNSIGNED,
    kelas_id BIGINT UNSIGNED,
    guru_id BIGINT UNSIGNED,
    ruangan VARCHAR(50),
    tahun_ajaran VARCHAR(20),
    semester VARCHAR(20),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    unique_jadwal VARCHAR(255) UNIQUE,
    -- Constraint string e.g. "Senin-1-KelasA-2024"
    FOREIGN KEY (mapel_id) REFERENCES mata_pelajaran(id) ON DELETE CASCADE,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES users(id) ON DELETE CASCADE
);
-- ABSENSI
DROP TABLE IF EXISTS absensi;
CREATE TABLE absensi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED,
    mapel_id BIGINT UNSIGNED,
    tanggal DATE,
    sesi VARCHAR(20),
    status ENUM('Hadir', 'Sakit', 'Izin', 'Alpa', 'Terlambat'),
    keterangan TEXT,
    waktu_absen DATETIME,
    guru_id BIGINT UNSIGNED,
    metode_absen VARCHAR(50),
    -- QR Code, Manual, FaceID
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    bukti_izin VARCHAR(255),
    -- File path
    verified_by BIGINT UNSIGNED,
    verified_at DATETIME,
    unique_absensi VARCHAR(255) UNIQUE,
    -- e.g. "SiswaID-MapelID-Tanggal-Sesi"
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (mapel_id) REFERENCES mata_pelajaran(id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES users(id) ON DELETE
    SET NULL,
        FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE
    SET NULL
);
-- POIN_KATEGORI
DROP TABLE IF EXISTS poin_kategori;
CREATE TABLE poin_kategori (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jenis ENUM('prestasi', 'pelanggaran'),
    nama_kategori VARCHAR(100),
    deskripsi TEXT,
    poin_min INT DEFAULT 0,
    poin_max INT DEFAULT 100,
    sanksi TEXT,
    -- Suggestion
    penghargaan TEXT,
    -- Suggestion
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- POIN_PRESTASI
DROP TABLE IF EXISTS poin_prestasi;
CREATE TABLE poin_prestasi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED,
    jenis_prestasi VARCHAR(100),
    -- Akademik/Non-Akademik
    kategori BIGINT UNSIGNED,
    -- FK to poin_kategori
    nama_prestasi VARCHAR(100),
    deskripsi TEXT,
    tingkat VARCHAR(50),
    -- Lokal, Nasional, Internasional
    peringkat VARCHAR(50),
    -- Juara 1, 2, 3
    poin INT,
    tanggal DATE,
    penyelenggara VARCHAR(100),
    lokasi VARCHAR(100),
    keterangan TEXT,
    dokumen VARCHAR(255),
    -- Certificate path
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
-- POIN_PELANGGARAN
DROP TABLE IF EXISTS poin_pelanggaran;
CREATE TABLE poin_pelanggaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED,
    jenis_pelanggaran VARCHAR(100),
    -- Ringan/Sedang/Berat
    kategori_pelanggaran BIGINT UNSIGNED,
    -- FK to poin_kategori
    deskripsi TEXT,
    poin INT,
    -- Value (usually negative logic handled by app, or positive accumulation)
    tanggal DATE,
    sanksi TEXT,
    -- Actual given sanction
    lokasi VARCHAR(100),
    saksi VARCHAR(255),
    ditindak_oleh BIGINT UNSIGNED,
    -- Guru/Staff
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
-- SEMESTER
DROP TABLE IF EXISTS semester;
CREATE TABLE semester (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tahun_ajaran VARCHAR(20),
    semester VARCHAR(20),
    -- Ganjil/Genap
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    status ENUM('aktif', 'nonaktif') DEFAULT 'nonaktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    unique_semester VARCHAR(255) UNIQUE -- e.g. "2024-Ganjil"
);
-- TAHUN_AJARAN
DROP TABLE IF EXISTS tahun_ajaran;
CREATE TABLE tahun_ajaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tahun_ajaran VARCHAR(20),
    -- e.g. "2023/2024"
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    status ENUM('aktif', 'nonaktif') DEFAULT 'nonaktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- AKTIVITAS_SISWA
DROP TABLE IF EXISTS aktivitas_siswa;
CREATE TABLE aktivitas_siswa (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED,
    jenis_aktivitas VARCHAR(50),
    -- Login, Absen, Prestasi
    deskripsi TEXT,
    tanggal DATE,
    waktu TIME,
    created_by BIGINT UNSIGNED,
    referensi_id BIGINT UNSIGNED,
    referensi_tabel VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE
    SET NULL
);
-- SETTINGS
DROP TABLE IF EXISTS settings;
CREATE TABLE settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE,
    setting_value TEXT,
    setting_group VARCHAR(50),
    -- General, App, Email
    setting_type VARCHAR(20),
    -- text, number, boolean, json
    label VARCHAR(100),
    description TEXT,
    options TEXT,
    -- JSON options for select
    is_publis BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- ACTIVITY_LOGS
DROP TABLE IF EXISTS activity_logs;
CREATE TABLE activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    activity VARCHAR(255),
    module VARCHAR(50),
    action VARCHAR(50),
    -- Create, Read, Update, Delete
    details TEXT,
    -- JSON diff or details
    ip_address VARCHAR(45),
    user_agent TEXT,
    referrer TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE
    SET NULL
);
-- NOTIFICATIONS
DROP TABLE IF EXISTS notifications;
CREATE TABLE notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    title VARCHAR(100),
    message TEXT,
    type VARCHAR(50),
    -- info, warning, success, error
    is_read BOOLEAN DEFAULT 0,
    link VARCHAR(255),
    data TEXT,
    -- JSON extra data
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
-- SEED DATA
-- Disable checks just in case
SET FOREIGN_KEY_CHECKS = 0;
-- TAHUN_AJARAN
INSERT INTO tahun_ajaran (
        tahun_ajaran,
        tanggal_mulai,
        tanggal_selesai,
        status
    )
VALUES (
        '2023/2024',
        '2023-07-15',
        '2024-06-20',
        'nonaktif'
    ),
    ('2024/2025', '2024-07-15', '2025-06-20', 'aktif'),
    (
        '2025/2026',
        '2025-07-15',
        '2026-06-20',
        'nonaktif'
    );
-- SEMESTER
INSERT INTO semester (
        tahun_ajaran,
        semester,
        tanggal_mulai,
        tanggal_selesai,
        status,
        unique_semester
    )
VALUES (
        '2024/2025',
        'Ganjil',
        '2024-07-15',
        '2024-12-20',
        'nonaktif',
        '2024-Ganjil'
    ),
    (
        '2024/2025',
        'Genap',
        '2025-01-06',
        '2025-06-20',
        'aktif',
        '2024-Genap'
    ),
    (
        '2023/2024',
        'Genap',
        '2024-01-06',
        '2024-06-20',
        'nonaktif',
        '2023-Genap'
    );
-- SETTINGS
INSERT INTO settings (
        setting_key,
        setting_value,
        setting_group,
        setting_type,
        label,
        description
    )
VALUES (
        'app_name',
        'Manajemen Sekolah V3',
        'General',
        'text',
        'Nama Aplikasi',
        'Nama aplikasi yang muncul di header'
    ),
    (
        'school_name',
        'SMA Negeri 1 Contoh',
        'General',
        'text',
        'Nama Sekolah',
        'Nama resmi sekolah'
    ),
    (
        'maintenance_mode',
        '0',
        'App',
        'boolean',
        'Mode Maintenance',
        'Aktifkan jika sedang perbaikan'
    );
-- POIN_KATEGORI
INSERT INTO poin_kategori (
        jenis,
        nama_kategori,
        deskripsi,
        poin_min,
        poin_max
    )
VALUES (
        'prestasi',
        'Akademik',
        'Prestasi di bidang mata pelajaran/olimpiade',
        10,
        100
    ),
    (
        'prestasi',
        'Non-Akademik',
        'Seni, Olahraga, dll',
        5,
        50
    ),
    (
        'pelanggaran',
        'Kedisiplinan',
        'Terlambat, seragam, dll',
        5,
        20
    ),
    (
        'pelanggaran',
        'Berat',
        'Berkelahi, merokok, dll',
        50,
        100
    );
-- MATA_PELAJARAN (Assuming guru_id 1,2,3 and kelas_id 1,2,3 exist or generic)
INSERT INTO mata_pelajaran (
        kode_mapel,
        nama_mapel,
        kategori,
        tingkat,
        jurusan,
        guru_id,
        kelas_id,
        semester,
        tahun_ajaran,
        jam_per_minggu
    )
VALUES (
        'MTK10',
        'Matematika Wajib',
        'Muatan Nasional',
        10,
        'IPA',
        1,
        1,
        'Genap',
        '2024/2025',
        4
    ),
    (
        'BIO11',
        'Biologi',
        'Peminatan',
        11,
        'IPA',
        1,
        2,
        'Genap',
        '2024/2025',
        3
    ),
    (
        'BInd12',
        'Bahasa Indonesia',
        'Muatan Nasional',
        12,
        'IPS',
        1,
        3,
        'Genap',
        '2024/2025',
        4
    );
-- JAM_PELAJARAN
INSERT INTO jam_pelajaran (
        sesi,
        jam_mulai,
        jam_selesai,
        jenis,
        hari,
        status
    )
VALUES (
        '1',
        '07:00:00',
        '07:45:00',
        'KBM',
        'Senin',
        'aktif'
    ),
    (
        '2',
        '07:45:00',
        '08:30:00',
        'KBM',
        'Senin',
        'aktif'
    ),
    (
        'Istirahat',
        '09:15:00',
        '09:45:00',
        'Istirahat',
        'Senin',
        'aktif'
    ),
    (
        '1',
        '07:00:00',
        '07:45:00',
        'KBM',
        'Selasa',
        'aktif'
    );
-- JADWAL_KELAS
INSERT INTO jadwal_kelas (
        hari,
        sesi,
        mapel_id,
        kelas_id,
        guru_id,
        ruangan,
        tahun_ajaran,
        semester
    )
VALUES (
        'Senin',
        '1',
        1,
        1,
        1,
        'R.101',
        '2024/2025',
        'Genap'
    ),
    (
        'Senin',
        '2',
        1,
        1,
        1,
        'R.101',
        '2024/2025',
        'Genap'
    ),
    (
        'Selasa',
        '1',
        2,
        2,
        1,
        'Lab Bio',
        '2024/2025',
        'Genap'
    );
-- ABSENSI
INSERT INTO absensi (
        siswa_id,
        mapel_id,
        tanggal,
        sesi,
        status,
        keterangan,
        guru_id
    )
VALUES (
        1,
        1,
        '2024-01-15',
        '1',
        'Hadir',
        'Tepat waktu',
        1
    ),
    (
        2,
        1,
        '2024-01-15',
        '1',
        'Sakit',
        'Surat dokter',
        1
    ),
    (1, 2, '2024-01-16', '1', 'Hadir', '', 1);
-- POIN_PRESTASI
INSERT INTO poin_prestasi (
        siswa_id,
        jenis_prestasi,
        kategori,
        nama_prestasi,
        peringkat,
        poin,
        tanggal
    )
VALUES (
        1,
        'Akademik',
        1,
        'Juara 1 Olimpiade Matematika',
        'Juara 1',
        50,
        '2024-01-10'
    ),
    (
        2,
        'Non-Akademik',
        2,
        'Juara 2 Lomba Lari',
        'Juara 2',
        30,
        '2024-01-12'
    ),
    (
        1,
        'Akademik',
        1,
        'Peserta Seminar Nasional',
        'Peserta',
        10,
        '2024-01-14'
    );
-- POIN_PELANGGARAN
INSERT INTO poin_pelanggaran (
        siswa_id,
        jenis_pelanggaran,
        kategori_pelanggaran,
        deskripsi,
        poin,
        tanggal
    )
VALUES (
        3,
        'Ringan',
        3,
        'Terlambat sekolah',
        5,
        '2024-01-10'
    ),
    (
        3,
        'Ringan',
        3,
        'Tidak memakai dasi',
        5,
        '2024-01-11'
    ),
    (
        2,
        'Berat',
        4,
        'Merokok di kantin',
        50,
        '2024-01-15'
    );
-- NOTIFICATIONS
INSERT INTO notifications (user_id, title, message, type)
VALUES (
        1,
        'Selamat Datang',
        'Selamat datang di aplikasi baru',
        'info'
    ),
    (
        1,
        'Jadwal Baru',
        'Jadwal semester genap telah rilis',
        'success'
    ),
    (
        2,
        'Peringatan Absensi',
        'Absensi belum diisi',
        'warning'
    );
-- ACTIVITY_LOGS
INSERT INTO activity_logs (user_id, activity, module, action)
VALUES (1, 'User logged in', 'Auth', 'Login'),
    (1, 'Updated Settings', 'Settings', 'Update'),
    (1, 'Added Mata Pelajaran', 'Mapel', 'Create');
-- AKTIVITAS_SISWA
INSERT INTO aktivitas_siswa (
        siswa_id,
        jenis_aktivitas,
        deskripsi,
        tanggal,
        waktu
    )
VALUES (
        1,
        'Login',
        'Login via Web',
        '2024-01-15',
        '07:00:00'
    ),
    (
        1,
        'Absen',
        'Absen Mapel MTK',
        '2024-01-15',
        '07:05:00'
    ),
    (
        2,
        'Prestasi',
        'Input Prestasi Baru',
        '2024-01-12',
        '10:00:00'
    );
SET FOREIGN_KEY_CHECKS = 1;