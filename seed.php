<?php
include 'includes/db.php';

echo "Start seeding...\n";

// 1. KELAS
echo "Seeding Kelas...\n";
$kelas_data = [
    ['X IPA 1', '10', '2023/2024'],
    ['XI IPS 1', '11', '2023/2024'],
    ['XII Bahasa 1', '12', '2023/2024']
];

$kelas_ids = [];
foreach ($kelas_data as $k) {
    $check = $conn->query("SELECT id FROM kelas WHERE nama_kelas = '{$k[0]}'");
    if ($check->num_rows > 0) {
        $kelas_ids[] = $check->fetch_assoc()['id'];
        echo "Kelas {$k[0]} already exists.\n";
    } else {
        $stmt = $conn->prepare("INSERT INTO kelas (nama_kelas, tingkat, tahun_ajaran) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $k[0], $k[1], $k[2]);
        $stmt->execute();
        $kelas_ids[] = $conn->insert_id;
        echo "Inserted Kelas: {$k[0]}\n";
    }
}

// 2. MATA PELAJARAN
echo "Seeding Mata Pelajaran...\n";
$mapel_data = [
    ['Matematika', 'Pelajaran Wajib'],
    ['Bahasa Indonesia', 'Pelajaran Wajib'],
    ['Bahasa Inggris', 'Pelajaran Wajib']
];

$mapel_ids = [];
foreach ($mapel_data as $m) {
    $check = $conn->query("SELECT id FROM mata_pelajaran WHERE nama_pelajaran = '{$m[0]}'");
    if ($check->num_rows > 0) {
        $mapel_ids[] = $check->fetch_assoc()['id'];
        echo "Mapel {$m[0]} already exists.\n";
    } else {
        $stmt = $conn->prepare("INSERT INTO mata_pelajaran (nama_pelajaran, deskripsi) VALUES (?, ?)");
        $stmt->bind_param("ss", $m[0], $m[1]);
        $stmt->execute();
        $mapel_ids[] = $conn->insert_id;
        echo "Inserted Mapel: {$m[0]}\n";
    }
}

// 3. JAM PELAJARAN
echo "Seeding Jam Pelajaran...\n";
$jam_data = [
    ['Senin', '07:00:00', '08:30:00'],
    ['Senin', '08:45:00', '10:15:00'],
    ['Selasa', '07:00:00', '08:30:00']
];

$jam_ids = [];
foreach ($jam_data as $j) {
    $check = $conn->query("SELECT id FROM jam_pelajaran WHERE hari = '{$j[0]}' AND jam_mulai = '{$j[1]}'");
    if ($check->num_rows > 0) {
        $jam_ids[] = $check->fetch_assoc()['id'];
        echo "Jam {$j[0]} {$j[1]} already exists.\n";
    } else {
        $stmt = $conn->prepare("INSERT INTO jam_pelajaran (hari, jam_mulai, jam_selesai) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $j[0], $j[1], $j[2]);
        $stmt->execute();
        $jam_ids[] = $conn->insert_id;
        echo "Inserted Jam: {$j[0]} {$j[1]}\n";
    }
}

// 4. GURU
echo "Seeding Guru...\n";
$guru_data = [
    ['Budi Santoso', 'budi@sekolah.com', '081234567890'],
    ['Siti Aminah', 'siti@sekolah.com', '081234567891'],
    ['John Doe', 'john@sekolah.com', '081234567892']
];

$guru_ids = [];
foreach ($guru_data as $index => $g) {
    $mapel_id = $mapel_ids[$index % count($mapel_ids)];

    $check = $conn->query("SELECT id FROM guru WHERE email = '{$g[1]}'");
    if ($check->num_rows > 0) {
        $guru_ids[] = $check->fetch_assoc()['id'];
        echo "Guru {$g[0]} already exists.\n";
    } else {
        $default_pass = password_hash('123456', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO guru (nama, mata_pelajaran_id, email, telepon, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sisss", $g[0], $mapel_id, $g[1], $g[2], $default_pass);
        $stmt->execute();
        $guru_ids[] = $conn->insert_id;
        echo "Inserted Guru: {$g[0]}\n";
    }
}

// 5. SISWA
echo "Seeding Siswa...\n";
$siswa_data = [
    ['Ahmad Rizki', '2005-01-01', 'Jl. Merdeka 1', 'ahmad@siswa.com', '085123456789'],
    ['Sarah Putri', '2005-02-02', 'Jl. Sudirman 2', 'sarah@siswa.com', '085123456790'],
    ['Doni Pratama', '2005-03-03', 'Jl. Gatot Subroto 3', 'doni@siswa.com', '085123456791']
];

$siswa_ids = [];
foreach ($siswa_data as $index => $s) {
    $kelas_id = $kelas_ids[$index % count($kelas_ids)];

    $check = $conn->query("SELECT id FROM siswa WHERE email = '{$s[3]}'");
    if ($check->num_rows > 0) {
        $siswa_ids[] = $check->fetch_assoc()['id'];
        echo "Siswa {$s[0]} already exists.\n";
    } else {
        $default_pass = password_hash('123456', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO siswa (nama, kelas_id, tanggal_lahir, alamat, email, telepon, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sisssss", $s[0], $kelas_id, $s[1], $s[2], $s[3], $s[4], $default_pass);
        $stmt->execute();
        $siswa_ids[] = $conn->insert_id;
        echo "Inserted Siswa: {$s[0]}\n";
    }
}

// 6. JADWAL KELAS
echo "Seeding Jadwal Kelas...\n";
if (!empty($kelas_ids) && !empty($mapel_ids) && !empty($guru_ids) && !empty($jam_ids)) {
    for ($i = 0; $i < 3; $i++) {
        $k_id = $kelas_ids[$i % count($kelas_ids)];
        $m_id = $mapel_ids[$i % count($mapel_ids)];
        $g_id = $guru_ids[$i % count($guru_ids)];
        $j_id = $jam_ids[$i % count($jam_ids)];

        // Check for duplicates slightly strictly to avoid clutter
        $check = $conn->query("SELECT id FROM jadwal_kelas WHERE kelas_id=$k_id AND jam_pelajaran_id=$j_id");
        if ($check->num_rows > 0) {
            echo "Jadwal slot occupied.\n";
        } else {
            $stmt = $conn->prepare("INSERT INTO jadwal_kelas (kelas_id, mata_pelajaran_id, guru_id, jam_pelajaran_id) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiii", $k_id, $m_id, $g_id, $j_id);
            $stmt->execute();
            echo "Inserted Jadwal #" . ($i + 1) . "\n";
        }
    }
} else {
    echo "Skipping Jadwal: Prerequisites missing.\n";
}

// 7. POIN
echo "Seeding Poin...\n";
if (!empty($siswa_ids)) {
    // Prestasi
    $prestasi_data = [
        [$siswa_ids[0], 10, 'Juara 1 Lomba Matematika', date('Y-m-d')],
        [$siswa_ids[1], 5, 'Kebersihan Kelas', date('Y-m-d')],
        [$siswa_ids[2], 20, 'Juara Pidato', date('Y-m-d')]
    ];
    foreach ($prestasi_data as $p) {
        $stmt = $conn->prepare("INSERT INTO poin_prestasi (siswa_id, poin, keterangan, tanggal) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $p[0], $p[1], $p[2], $p[3]);
        $stmt->execute();
        echo "Inserted Prestasi for ID {$p[0]}\n";
    }

    // Pelanggaran
    $pelanggaran_data = [
        [$siswa_ids[0], 5, 'Terlambat Masuk', date('Y-m-d')],
        [$siswa_ids[1], 10, 'Tidak Mengerjakan PR', date('Y-m-d')],
        [$siswa_ids[2], 15, 'Bolos Jam Pelajaran', date('Y-m-d')]
    ];
    foreach ($pelanggaran_data as $p) {
        $stmt = $conn->prepare("INSERT INTO poin_pelanggaran (siswa_id, poin, keterangan, tanggal) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $p[0], $p[1], $p[2], $p[3]);
        $stmt->execute();
        echo "Inserted Pelanggaran for ID {$p[0]}\n";
    }
} else {
    echo "Skipping Poin: No students.\n";
}

echo "Seeding Complete.\n";
