<?php
include 'includes/db.php';

echo "Start fixing data...\n";

// 1. Fix Missing Students
$q = $conn->query("SELECT id, username, nama_lengkap, email, no_hp FROM users WHERE role='siswa' AND id NOT IN (SELECT user_id FROM siswa)");
$count = 0;
while ($u = $q->fetch_assoc()) {
    $uid = $u['id'];
    $nama = $u['nama_lengkap'];
    $nis = 'NIS' . rand(1000, 9999);
    $nisn = '00' . rand(10000000, 99999999);
    $email = $u['email'] ?: 'siswa' . $uid . '@sekolah.sch.id';
    $hp = $u['no_hp'] ?: '08' . rand(1000000000, 9999999999);

    // Assign to random class
    $kelas_res = $conn->query("SELECT id FROM kelas ORDER BY RAND() LIMIT 1");
    $kelas_id = ($kelas_res->num_rows > 0) ? $kelas_res->fetch_assoc()['id'] : 1;

    $stmt = $conn->prepare("INSERT INTO siswa (user_id, nis, nisn, nama_lengkap, email, no_hp, kelas_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'aktif')");
    $stmt->bind_param("isssssi", $uid, $nis, $nisn, $nama, $email, $hp, $kelas_id);
    if ($stmt->execute()) {
        echo "Created Siswa profile for: $nama\n";
        $count++;
    } else {
        echo "Failed for $nama: " . $stmt->error . "\n";
    }
}
echo "Fixed $count missing student profiles.\n";

// 2. Add More Teachers (Target: 5 teachers)
$current_teachers = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='guru'")->fetch_assoc()['c'];
$needed = 5 - $current_teachers;
if ($needed > 0) {
    echo "Adding $needed new teachers...\n";
    $pass = password_hash('password', PASSWORD_DEFAULT);
    for ($i = 1; $i <= $needed; $i++) {
        $num = $current_teachers + $i;
        $uname = "guru" . $num;
        $nama = "Guru Baru " . $num;
        $email = "guru" . $num . "@sekolah.sch.id";
        $conn->query("INSERT INTO users (username, password, role, nama_lengkap, email, status) VALUES ('$uname', '$pass', 'guru', '$nama', '$email', 'aktif')");
        echo "Added teacher: $nama ($uname)\n";
    }
}

// 3. Reset & Populate Jam Pelajaran (Mon-Sat, 07:00 - 14:00)
$conn->query("TRUNCATE TABLE jam_pelajaran"); // Reset slots
$days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$slots = [
    ['07:00', '07:45'], // 1
    ['07:45', '08:30'], // 2
    ['08:30', '09:15'], // 3
    ['09:15', '10:00'], // 4
    ['10:00', '10:15'], // Istirahat
    ['10:15', '11:00'], // 5
    ['11:00', '11:45'], // 6
    ['11:45', '12:30'], // 7 (Istirahat Jumat usually longer, but simplifying)
    ['12:30', '13:15'], // 8
    ['13:15', '14:00']  // 9
];

echo "Generating Schedule Slots (Mon-Sat)...\n";
foreach ($days as $day) {
    $sesi = 1;
    foreach ($slots as $idx => $time) {
        $start = $time[0];
        $end = $time[1];

        // Skip Istirahat logic for simplicity or mark as break?
        // User asked for "filled schedule", so let's treat gaps as breaks but only insert class slots
        if ($idx == 4) continue; // Skip 10:00 break

        // Limit Friday? User said "limit to 14:00", so we follow the slots.
        if ($day == 'Jumat' && $start >= '11:45') continue; // Stop early on Friday

        $stmt = $conn->prepare("INSERT INTO jam_pelajaran (hari, sesi, jam_mulai, jam_selesai) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siss", $day, $sesi, $start, $end);
        $stmt->execute();
        $sesi++;
    }
}

// 4. Fill Jadwal Kelas (Optional: Assign random subjects)
echo "Populating Class Schedules...\n";
// Clear old schedule to avoid conflicts
$conn->query("DELETE FROM jadwal_kelas");

$classes = $conn->query("SELECT id FROM kelas")->fetch_all(MYSQLI_ASSOC);
$subjects = $conn->query("SELECT id FROM mata_pelajaran")->fetch_all(MYSQLI_ASSOC);
$teachers = $conn->query("SELECT id FROM users WHERE role='guru'")->fetch_all(MYSQLI_ASSOC);

if (!empty($classes) && !empty($subjects) && !empty($teachers)) {
    $slots = $conn->query("SELECT hari, sesi FROM jam_pelajaran")->fetch_all(MYSQLI_ASSOC);

    foreach ($classes as $cls) {
        foreach ($slots as $slot) {
            // 70% chance to have a class
            if (rand(1, 10) > 3) {
                $mapel = $subjects[array_rand($subjects)]['id'];
                $guru = $teachers[array_rand($teachers)]['id'];
                $ruang = "R." . rand(101, 110);

                $stmt = $conn->prepare("INSERT INTO jadwal_kelas (hari, sesi, kelas_id, mapel_id, guru_id, ruangan) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssiiis", $slot['hari'], $slot['sesi'], $cls['id'], $mapel, $guru, $ruang);
                $stmt->execute();
            }
        }
    }
}

echo "Done!\n";
