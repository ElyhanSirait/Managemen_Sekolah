-- Database schema for School Management Application
CREATE DATABASE IF NOT EXISTS managemen_sekolah;
USE managemen_sekolah;
-- Table for Classes
CREATE TABLE kelas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(50) NOT NULL,
    tingkat VARCHAR(20) NOT NULL,
    tahun_ajaran VARCHAR(20) NOT NULL
);
-- Table for Subjects
CREATE TABLE mata_pelajaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelajaran VARCHAR(100) NOT NULL,
    deskripsi TEXT
);
-- Table for Teachers
CREATE TABLE guru (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    mata_pelajaran_id INT,
    email VARCHAR(100),
    telepon VARCHAR(20),
    password VARCHAR(255),
    FOREIGN KEY (mata_pelajaran_id) REFERENCES mata_pelajaran (id) ON DELETE
    SET NULL
);
-- Table for Students
CREATE TABLE siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kelas_id INT,
    tanggal_lahir DATE,
    alamat TEXT,
    email VARCHAR(100),
    telepon VARCHAR(20),
    password VARCHAR(255),
    FOREIGN KEY (kelas_id) REFERENCES kelas (id) ON DELETE
    SET NULL
);
-- Table for Lesson Times
CREATE TABLE jam_pelajaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hari ENUM(
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu'
    ) NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL
);
-- Table for Class Schedules
CREATE TABLE jadwal_kelas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kelas_id INT NOT NULL,
    mata_pelajaran_id INT NOT NULL,
    guru_id INT NOT NULL,
    jam_pelajaran_id INT NOT NULL,
    FOREIGN KEY (kelas_id) REFERENCES kelas (id) ON DELETE CASCADE,
    FOREIGN KEY (mata_pelajaran_id) REFERENCES mata_pelajaran (id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES guru (id) ON DELETE CASCADE,
    FOREIGN KEY (jam_pelajaran_id) REFERENCES jam_pelajaran (id) ON DELETE CASCADE
);
-- Table for Achievement Points
CREATE TABLE poin_prestasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT NOT NULL,
    poin INT NOT NULL,
    keterangan TEXT,
    tanggal DATE NOT NULL,
    FOREIGN KEY (siswa_id) REFERENCES siswa (id) ON DELETE CASCADE
);
-- Table for Violation Points
CREATE TABLE poin_pelanggaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT NOT NULL,
    poin INT NOT NULL,
    keterangan TEXT,
    tanggal DATE NOT NULL,
    FOREIGN KEY (siswa_id) REFERENCES siswa (id) ON DELETE CASCADE
);
-- Table for Admin (Added for Auth)
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL
);