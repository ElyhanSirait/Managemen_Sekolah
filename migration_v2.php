<?php
include 'includes/db.php';

echo "Starting Migration V2...\n";

// Disable foreign key checks to allow table manipulation
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

// --- Helper function to check if table exists ---
function tableExists($conn, $table)
{
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    return $result->num_rows > 0;
}

// Use the timestamp from the first run if available, or generate new.
// We'll search for existing backups first.
function findBackupTable($conn, $original)
{
    $res = $conn->query("SHOW TABLES LIKE '{$original}_old_%'");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_row();
        return $row[0]; // Return the first match found
    }
    return null;
}

// 1. Rename old tables to backup
$backup_suffix = '_old_' . time();

// List of old functional tables (to be replaced)
$tables_to_replace = ['kelas', 'siswa', 'mata_pelajaran', 'jam_pelajaran', 'jadwal_kelas', 'poin_prestasi', 'poin_pelanggaran'];

foreach ($tables_to_replace as $tbl) {
    if (tableExists($conn, $tbl)) {
        // Table exists, rename it
        $rename_query = "RENAME TABLE $tbl TO {$tbl}{$backup_suffix}";
        if ($conn->query($rename_query)) {
            echo "Backed up $tbl to {$tbl}{$backup_suffix}\n";
        } else {
            echo "Error backing up $tbl: " . $conn->error . "\n";
        }
    }
}

// 2. Run schema_v2.sql
echo "Applying new schema...\n";
$schema = file_get_contents('schema_v2.sql');
if ($conn->multi_query($schema)) {
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->next_result());
    echo "Schema V2 applied successfully.\n";
} else {
    echo "Error applying schema: " . $conn->error . "\n";
    exit;
}

// Re-enable FK checks temporarily? No, wait until data is in.
// actually let's keep them off during migration inserts.

// 3. Migrate Data

// --- A. Migrate Admin -> Users ---
echo "Migrating Admins...\n";
if (tableExists($conn, 'admin')) {
    $res = $conn->query("SELECT * FROM admin");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $username = $row['username'];
            $password = $row['password'];
            $nama = $row['nama'];

            // Use INSERT IGNORE to skip if already migrated
            $stmt = $conn->prepare("INSERT IGNORE INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, 'admin')");
            $stmt->bind_param("sss", $username, $password, $nama);
            $stmt->execute();
        }
        echo "Admins migrated.\n";
    }
}

// --- B. Migrate Guru -> Users ---
echo "Migrating Guru...\n";
$guru_map = []; // Old ID -> New ID
if (tableExists($conn, 'guru')) {
    $res = $conn->query("SELECT * FROM guru");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $username = $row['email'];
            $password = $row['password'] ?? password_hash('123456', PASSWORD_DEFAULT);
            $nama = $row['nama'];
            $email = $row['email'];
            $telepon = $row['telepon'];
            $mapel_id_old = $row['mata_pelajaran_id'];
            $bidang_studi = "Mapel ID: $mapel_id_old";

            $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, email, no_telepon, role, bidang_studi) VALUES (?, ?, ?, ?, ?, 'guru', ?) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)");
            $stmt->bind_param("ssssss", $username, $password, $nama, $email, $telepon, $bidang_studi);
            $stmt->execute();
            $guru_map[$row['id']] = $conn->insert_id;
        }
        echo "Gurus migrated.\n";
    }
}

// --- C. Migrate Kelas ---
echo "Migrating Kelas...\n";
$kelas_map = [];
$kelas_old_t = findBackupTable($conn, 'kelas');
if ($kelas_old_t) {
    echo "Reading from $kelas_old_t...\n";
    $res = $conn->query("SELECT * FROM $kelas_old_t");
    while ($row = $res->fetch_assoc()) {
        $nama_kelas = $row['nama_kelas'];
        $tingkat = $row['tingkat'];
        $tahun_ajaran = $row['tahun_ajaran'];
        $kode_kelas = str_replace(' ', '-', $nama_kelas);

        // INSERT IGNORE
        $stmt = $conn->prepare("INSERT IGNORE INTO kelas (kode_kelas, nama_kelas, tingkat, tahun_ajaran) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $kode_kelas, $nama_kelas, $tingkat, $tahun_ajaran);
        $stmt->execute();

        // Retrieve ID
        $id_check = $conn->query("SELECT id FROM kelas WHERE kode_kelas = '$kode_kelas'");
        if ($id_check->num_rows > 0) {
            $kelas_map[$row['id']] = $id_check->fetch_assoc()['id'];
        }
    }
    echo "Kelas migrated.\n";
}

// --- D. Migrate Siswa -> Users AND Siswa Profile ---
echo "Migrating Siswa...\n";
$siswa_map = []; // Old ID -> New ID (Profile ID)
$siswa_old_t = findBackupTable($conn, 'siswa');
if ($siswa_old_t) {
    $res = $conn->query("SELECT * FROM $siswa_old_t");
    while ($row = $res->fetch_assoc()) {
        // 1. Create User
        $username = $row['email'] ?: strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $row['nama'])) . rand(100, 999);
        $password = $row['password'] ?? password_hash('123456', PASSWORD_DEFAULT);
        $nama = $row['nama'];
        $email = $row['email'];
        $telepon = $row['telepon'];

        $stmt_u = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, email, no_telepon, role) VALUES (?, ?, ?, ?, ?, 'siswa') ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)");
        $stmt_u->bind_param("sssss", $username, $password, $nama, $email, $telepon);
        $stmt_u->execute();
        $new_user_id = $conn->insert_id;

        // 2. Create Siswa Profile
        $old_kelas_id = $row['kelas_id'];
        $new_kelas_id = $kelas_map[$old_kelas_id] ?? null;
        $tanggal_lahir = $row['tanggal_lahir'];

        $stmt_s = $conn->prepare("INSERT INTO siswa (user_id, nama_lengkap, email, no_telepon, kelas_id, tanggal_lahir) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)");
        $stmt_s->bind_param("isssis", $new_user_id, $nama, $email, $telepon, $new_kelas_id, $tanggal_lahir);
        $stmt_s->execute();
        $siswa_map[$row['id']] = $conn->insert_id;
    }
    echo "Siswa migrated.\n";
}

// --- E. Migrate Mata Pelajaran ---
echo "Migrating Mata Pelajaran...\n";
$mapel_map = [];
$mapel_old_t = findBackupTable($conn, 'mata_pelajaran');
if ($mapel_old_t) {
    $res = $conn->query("SELECT * FROM $mapel_old_t");
    while ($row = $res->fetch_assoc()) {
        $nama = $row['nama_pelajaran'];
        $deskripsi = $row['deskripsi'];

        // Handle Duplicate Code
        $base_kode = strtoupper(substr($nama, 0, 3));
        $kode = $base_kode;
        $counter = 1;
        while (true) {
            $check = $conn->query("SELECT id FROM mata_pelajaran WHERE kode_mapel = '$kode'");
            if ($check->num_rows == 0) break;
            $kode = $base_kode . $counter;
            $counter++;
        }

        $stmt = $conn->prepare("INSERT INTO mata_pelajaran (kode_mapel, nama_pelajaran, deskripsi) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)");
        $stmt->bind_param("sss", $kode, $nama, $deskripsi);
        $stmt->execute();
        $mapel_map[$row['id']] = $conn->insert_id;
    }
}

// --- F. Migrate Jam Pelajaran ---
echo "Migrating Jam Pelajaran...\n";
$jam_map = [];
$jam_old_t = findBackupTable($conn, 'jam_pelajaran');
if ($jam_old_t) {
    $res = $conn->query("SELECT * FROM $jam_old_t");
    while ($row = $res->fetch_assoc()) {
        $jam_mulai = $row['jam_mulai'];
        $jam_selesai = $row['jam_selesai'];

        $check = $conn->query("SELECT id FROM jam_pelajaran WHERE jam_mulai = '$jam_mulai' AND jam_selesai = '$jam_selesai'");
        if ($check->num_rows > 0) {
            $jam_map[$row['id']] = $check->fetch_assoc()['id'];
        } else {
            $stmt = $conn->prepare("INSERT INTO jam_pelajaran (jam_mulai, jam_selesai) VALUES (?, ?)");
            $stmt->bind_param("ss", $jam_mulai, $jam_selesai);
            $stmt->execute();
            $jam_map[$row['id']] = $conn->insert_id;
        }
    }
}

// --- G. Migrate Jadwal Kelas ---
echo "Migrating Jadwal Kelas...\n";
$jadwal_old_t = findBackupTable($conn, 'jadwal_kelas');
// We need 'hari' from 'jam_pelajaran_old'.
$jam_old_t_real = findBackupTable($conn, 'jam_pelajaran'); // Should match above

if ($jadwal_old_t && $jam_old_t_real) {
    $res = $conn->query("SELECT jk.*, jp.hari FROM $jadwal_old_t jk JOIN $jam_old_t_real jp ON jk.jam_pelajaran_id = jp.id");
    while ($row = $res->fetch_assoc()) {
        $new_kelas_id = $kelas_map[$row['kelas_id']] ?? null;
        $new_mapel_id = $mapel_map[$row['mata_pelajaran_id']] ?? null;
        $new_guru_id = $guru_map[$row['guru_id']] ?? null;
        $new_jam_id = $jam_map[$row['jam_pelajaran_id']] ?? null;
        $hari = $row['hari'];

        if ($new_kelas_id && $new_mapel_id && $new_guru_id && $new_jam_id) {
            $stmt = $conn->prepare("INSERT IGNORE INTO jadwal_kelas (kelas_id, mata_pelajaran_id, guru_id, jam_pelajaran_id, hari) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iiiis", $new_kelas_id, $new_mapel_id, $new_guru_id, $new_jam_id, $hari);
            $stmt->execute();
        }
    }
}

$conn->query("SET FOREIGN_KEY_CHECKS = 1");
echo "Migration V2 Complete.\n";
