<?php

/**
 * SMART CLEANUP SCRIPT (Sorted Cleaning)
 * This script will:
 * 1. Identify all tables in the database.
 * 2. Compare them against a Whitelist of core V3 tables.
 * 3. Drop only the tables that are NOT on the whitelist (orphans, backups, old versions).
 */

include 'includes/db.php';

// Suppress errors for dropping non-existent tables
mysqli_report(MYSQLI_REPORT_OFF);

echo "<!DOCTYPE html><html><head><title>Smart Database Cleanup</title>";
echo "<style>body{font-family:sans-serif;line-height:1.6;padding:20px;max-width:900px;margin:0 auto;background:#f4f4f9;}";
echo ".log{background:#fff;padding:15px;border-radius:8px;border:1px solid #ddd;max-height:500px;overflow-y:auto;margin-bottom:20px;}";
echo ".success{color:green;font-weight:bold;}.error{color:red;font-weight:bold;}.warning{color:orange;font-weight:bold;}.trash{color:#d9534f;}</style>";
echo "</head><body>";
echo "<h1>🧹 Smart Database Cleanup (Sorted)</h1>";
echo "<p>Identifying and removing legacy/backup tables while preserving core V3 data...</p>";
echo "<div class='log'>";

// 1. Define Whitelist of Core V3 Tables
$whitelist = [
    'users',
    'tahun_ajaran',
    'semester',
    'kelas',
    'siswa',
    'poin_kategori',
    'poin_pelanggaran',
    'poin_prestasi',
    'mata_pelajaran',
    'jam_pelajaran',
    'jadwal_kelas',
    'absensi',
    'aktivitas_siswa',
    'settings',
    'activity_logs',
    'notifications',
    'nilai' // Grade module table
];

// 2. Scan all current tables
$all_tables = [];
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_array()) {
    $all_tables[] = $row[0];
}

$trash_tables = [];
$core_tables = [];

foreach ($all_tables as $table) {
    if (in_array($table, $whitelist)) {
        $core_tables[] = $table;
    } else {
        $trash_tables[] = $table;
    }
}

// 3. Display Findings
echo "<b>System Overview:</b><br>";
echo " - Core Tables Detected: <span class='success'>" . count($core_tables) . "</span><br>";
echo " - Unused/Trash Tables Detected: <span class='trash'>" . count($trash_tables) . "</span><br><br>";

if (!empty($trash_tables)) {
    echo "<b>Tables to be removed:</b><br>";
    echo "<ul>";
    foreach ($trash_tables as $t) {
        echo "<li class='trash'><code>$t</code></li>";
    }
    echo "</ul>";

    // 4. Execution
    echo "<h3>Executing Cleanup...</h3>";
    $conn->query("SET FOREIGN_KEY_CHECKS = 0");

    foreach ($trash_tables as $table) {
        if ($conn->query("DROP TABLE IF EXISTS `$table`")) {
            echo " - <span class='success'>Successfully removed:</span> <code>$table</code><br>";
        } else {
            echo " - <span class='error'>Failed to remove:</span> <code>$table</code> (" . $conn->error . ")<br>";
        }
    }

    $conn->query("SET FOREIGN_KEY_CHECKS = 1");
    echo "<br><span class='warning'>[INFO] Final foreign key checks re-enabled.</span><br>";
} else {
    echo "<h2>🎉 Everything looks clean!</h2>";
    echo "<p>No trash tables were found. Your database is perfectly sorted.</p>";
}

echo "</div>";
echo "<div style='text-align:center;'>";
echo "<h2>✅ CLEANUP FINISHED!</h2>";
echo "<p>Your core school data has been preserved.</p>";
echo "<a href='index.php' style='display:inline-block;padding:10px 20px;background:#28a745;color:#fff;text-decoration:none;border-radius:5px;'>BACK TO DASHBOARD</a><br><br>";
echo "<small style='color:#666;'>You can now delete <code>clean_database.php</code> and <code>reset_database.php</code>.</small>";
echo "</div>";

echo "</body></html>";
