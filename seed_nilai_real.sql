-- Table Structure for 'nilai'
DROP TABLE IF EXISTS nilai;
CREATE TABLE nilai (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED,
    mapel_id BIGINT UNSIGNED,
    semester_id BIGINT UNSIGNED,
    tugas FLOAT DEFAULT 0,
    uts FLOAT DEFAULT 0,
    uas FLOAT DEFAULT 0,
    nilai_akhir FLOAT DEFAULT 0,
    grade CHAR(2),
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (mapel_id) REFERENCES mata_pelajaran(id) ON DELETE CASCADE,
    FOREIGN KEY (semester_id) REFERENCES semester(id) ON DELETE CASCADE
);
-- Realistic Data Seeding for Active Semester (ID: 5 - 2024/2025 Ganjil)
-- 1. Muhammad Rizky Syahputra (Siswa ID: 1) - High Achiever
INSERT INTO nilai (
        siswa_id,
        mapel_id,
        semester_id,
        tugas,
        uts,
        uas,
        nilai_akhir,
        grade,
        deskripsi
    )
VALUES (
        1,
        1,
        5,
        95,
        90,
        92,
        92.3,
        'A',
        'Sangat kompeten dalam memahami konsep matematika lanjut.'
    ),
    (
        1,
        2,
        5,
        88,
        85,
        87,
        86.7,
        'A',
        'Mampu menjelaskan proses biologis dengan baik.'
    ),
    (
        1,
        3,
        5,
        90,
        92,
        88,
        89.8,
        'A',
        'Sangat baik dalam praktikum dan teori fisika.'
    ),
    (
        1,
        4,
        5,
        85,
        88,
        90,
        88.0,
        'A',
        'Pemahaman reaksi kimia sangat baik.'
    ),
    (
        1,
        5,
        5,
        80,
        82,
        85,
        82.6,
        'B',
        'Perlu meningkatkan perbendaharaan kata dalam menulis.'
    );
-- 2. Ananda Putri Maharani (Siswa ID: 2) - Average/Good
INSERT INTO nilai (
        siswa_id,
        mapel_id,
        semester_id,
        tugas,
        uts,
        uas,
        nilai_akhir,
        grade,
        deskripsi
    )
VALUES (
        2,
        1,
        5,
        75,
        78,
        80,
        78.0,
        'B',
        'Cukup baik, perlu latihan soal cerita.'
    ),
    (
        2,
        2,
        5,
        82,
        80,
        85,
        82.6,
        'B',
        'Baik dalam hafalan istilah biologi.'
    ),
    (
        2,
        3,
        5,
        70,
        75,
        72,
        72.3,
        'C',
        'Perlu bimbingan tambahan pada hukum Newton.'
    ),
    (
        2,
        4,
        5,
        88,
        85,
        90,
        88.0,
        'A',
        'Sangat menyukai eksperimen kimia.'
    ),
    (
        2,
        5,
        5,
        92,
        90,
        92,
        91.4,
        'A',
        'Sangat berbakat dalam menulis puisi dan cerpen.'
    );
-- 3. Bagus Setiawan (Siswa ID: 3) - Average Achievement
INSERT INTO nilai (
        siswa_id,
        mapel_id,
        semester_id,
        tugas,
        uts,
        uas,
        nilai_akhir,
        grade,
        deskripsi
    )
VALUES (
        3,
        1,
        5,
        60,
        65,
        60,
        61.5,
        'C',
        'Perlu remedial untuk materi aljabar.'
    ),
    (
        3,
        2,
        5,
        70,
        72,
        75,
        72.6,
        'C',
        'Cukup memahami materi dasar.'
    ),
    (
        3,
        3,
        5,
        65,
        60,
        58,
        60.7,
        'C',
        'Kesulitan dalam penerapan rumus.'
    ),
    (
        3,
        4,
        5,
        68,
        70,
        65,
        67.4,
        'C',
        'Perlu lebih teliti dalam menghitung stoikiometri.'
    ),
    (
        3,
        5,
        5,
        85,
        88,
        85,
        85.9,
        'B',
        'Komunikasi lisan sangat baik.'
    );
-- 4. Citra Lestari (Siswa ID: 4)
-- Mapel 1 (Matematika) and 5 (Bahasa Indonesia) are Wajib (Common)
INSERT INTO nilai (
        siswa_id,
        mapel_id,
        semester_id,
        tugas,
        uts,
        uas,
        nilai_akhir,
        grade,
        deskripsi
    )
VALUES (
        4,
        1,
        5,
        88,
        90,
        90,
        89.4,
        'A',
        'Sangat teliti dalam perhitungan.'
    ),
    (
        4,
        5,
        5,
        85,
        85,
        88,
        86.2,
        'A',
        'Penulisan esai sangat struktur dan rapi.'
    );
-- 5. Dimas Anggara (Siswa ID: 5)
INSERT INTO nilai (
        siswa_id,
        mapel_id,
        semester_id,
        tugas,
        uts,
        uas,
        nilai_akhir,
        grade,
        deskripsi
    )
VALUES (
        5,
        1,
        5,
        75,
        70,
        72,
        72.3,
        'C',
        'Perlu banyak latihan soal.'
    ),
    (
        5,
        5,
        5,
        80,
        82,
        80,
        80.6,
        'B',
        'Mampu mengungkapkan pendapat dengan baik.'
    );