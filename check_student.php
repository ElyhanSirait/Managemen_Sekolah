<?php
include 'includes/db.php';

$res = $conn->query("SELECT u.id as uid, u.username, u.nama_lengkap as uname, s.id as sid, s.nama_lengkap as sname 
                     FROM users u 
                     LEFT JOIN siswa s ON u.id = s.user_id 
                     WHERE u.username = 'siswa1'");

if ($row = $res->fetch_assoc()) {
    echo "User found: " . print_r($row, true);
    if (!$row['sid']) {
        echo "WARNING: No linked siswa record found!\n";
    } else {
        echo "OK: Linked to siswa ID " . $row['sid'] . "\n";
    }
} else {
    echo "User 'siswa1' not found.\n";
}
