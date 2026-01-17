<?php
include 'includes/db.php';
$tables = ['siswa', 'users', 'kelas', 'mata_pelajaran', 'jam_pelajaran', 'jadwal_kelas'];
foreach ($tables as $table) {
    echo "--- $table ---\n";
    $res = $conn->query("DESCRIBE $table");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            echo "{$row['Field']} - {$row['Type']}\n";
        }
    } else {
        echo "Error: " . $conn->error . "\n";
    }
    echo "\n";
}
