<?php
include 'includes/db.php';

echo "<h2>Starting Migration to Schema V3...</h2>";

// Disable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

$tables_to_backup = [
    'mata_pelajaran',
    'jam_pelajaran',
    'jadwal_kelas',
    'absensi',
    'poin_prestasi',
    'poin_pelanggaran',
    'poin_kategori'
];

foreach ($tables_to_backup as $table) {
    // Check if table exists
    $check = $conn->query("SHOW TABLES LIKE '$table'");
    if ($check->num_rows > 0) {
        $backup_name = $table . '_v2_backup_' . time();
        echo "Backing up $table to $backup_name...<br>";
        $conn->query("RENAME TABLE $table TO $backup_name");
    }
}

// Run schema_v3.sql
echo "Applying Schema V3...<br>";
$sql = file_get_contents('schema_v3.sql');

// Execute multi query
if ($conn->multi_query($sql)) {
    do {
        // consume results
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    echo "Schema V3 Applied Successfully.<br>";
} else {
    echo "Error applying schema: " . $conn->error . "<br>";
    exit;
}

// Re-enable checks
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

// Data Migration (Best Effort)

// 1. Migrate Mata Pelajaran (Basic info only)
// Find latest backup
$maps = $conn->query("SHOW TABLES LIKE 'mata_pelajaran_v2_backup_%'");
$latest_backup = null;
while ($row = $maps->fetch_array()) {
    $latest_backup = $row[0];
} // Get last one roughly

if ($latest_backup) {
    echo "Migrating Mata Pelajaran from $latest_backup...<br>";
    $query = "INSERT INTO mata_pelajaran (kode_mapel, nama_mapel, deskripsi) 
              SELECT kode_mapel, nama_pelajaran, deskripsi FROM $latest_backup";
    if ($conn->query($query)) {
        echo "Mata Pelajaran Migrated.<br>";
    } else {
        echo "Error migrating mapel: " . $conn->error . "<br>";
    }
}

// 2. Migrate Jam Pelajaran
// Find latest backup
$jams = $conn->query("SHOW TABLES LIKE 'jam_pelajaran_v2_backup_%'");
$latest_jam = null;
while ($row = $jams->fetch_array()) {
    $latest_jam = $row[0];
}

if ($latest_jam) {
    echo "Migrating Jam Pelajaran from $latest_jam...<br>";
    // V2 had nama_jam, jam_mulai, jam_selesai, is_istirahat
    // V3 has sesi, jam_mulai, jam_selesai, keterangan, jenis, hari, status
    // Mapping: nama_jam -> sesi, is_istirahat -> jenis

    // We can't direct insert easily because structure differs greatly.
    // Let's iterate.
    $res = $conn->query("SELECT * FROM $latest_jam");
    while ($row = $res->fetch_assoc()) {
        $jenis = ($row['is_istirahat']) ? 'Istirahat' : 'KBM';
        $sesi = $row['nama_jam']; // e.g. "Jam Ke-1"
        $mulai = $row['jam_mulai'];
        $selesai = $row['jam_selesai'];
        // V2 didn't have hari in table (removed), so we assume Generic or "Senin" default? 
        // Actually V2 refactoring REMOVED hari. So these are generic slots.
        // V3 ASKS FOR HARI. So we must duplicate for all days? Or assume 'Senin'?
        // The user wants 'hari' in JAM_PELAJARAN.

        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        foreach ($days as $day) {
            $stmt = $conn->prepare("INSERT INTO jam_pelajaran (sesi, jam_mulai, jam_selesai, jenis, hari) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $sesi, $mulai, $selesai, $jenis, $day);
            $stmt->execute();
        }
    }
    echo "Jam Pelajaran Migrated (Duplicated for Mon-Fri).<br>";
}

echo "<h3>Migration Complete. Please check database.</h3>";
