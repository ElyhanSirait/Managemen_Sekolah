<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru']);

$error = '';
$success = '';

// Get today's day name in Indonesian
$days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$today_day = $days[date('w')];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_attendance'])) {
    $jadwal_id = $_POST['jadwal_id'];
    $tanggal = $_POST['tanggal'];
    $status_data = $_POST['status']; // Array: [siswa_id => status]
    $keterangan_data = $_POST['keterangan']; // Array: [siswa_id => keterangan]

    // Get Jadwal Info for unique key
    $jinfo = $conn->query("SELECT mapel_id, sesi, guru_id FROM jadwal_kelas WHERE id = '$jadwal_id'")->fetch_assoc();
    $mapel_id = $jinfo['mapel_id'];
    $sesi = $jinfo['sesi'];
    $guru_id = $jinfo['guru_id'];

    $conn->begin_transaction();
    try {
        foreach ($status_data as $siswa_id => $status) {
            $ket = $keterangan_data[$siswa_id] ?? '';
            $waktu_masuk = ($status == 'Hadir') ? date('H:i:s') : NULL;
            $unique_absensi = "$siswa_id-$mapel_id-$tanggal-$sesi";

            $stmt = $conn->prepare("INSERT INTO absensi (jadwal_id, siswa_id, mapel_id, tanggal, sesi, waktu_masuk, status, keterangan, guru_id, unique_absensi) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?) 
                                   ON DUPLICATE KEY UPDATE status = VALUES(status), keterangan = VALUES(keterangan), waktu_masuk = VALUES(waktu_masuk)");
            $stmt->bind_param("iiisssssis", $jadwal_id, $siswa_id, $mapel_id, $tanggal, $sesi, $waktu_masuk, $status, $ket, $guru_id, $unique_absensi);
            $stmt->execute();
        }
        $conn->commit();
        header("Location: index.php?success=1");
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Gagal menyimpan presensi: " . $e->getMessage();
    }
}

// Fetch Schedules (Jadwal)
$sql_jadwal = "SELECT jk.id, jk.hari, jk.sesi, jk.ruangan, mp.nama_mapel, k.nama_kelas
               FROM jadwal_kelas jk
               JOIN mata_pelajaran mp ON jk.mapel_id = mp.id
               JOIN kelas k ON jk.kelas_id = k.id";
if ($_SESSION['role'] == 'guru') {
    $sql_jadwal .= " WHERE jk.guru_id = '{$_SESSION['user_id']}'";
}
$sql_jadwal .= " ORDER BY jk.hari, jk.sesi";
$jadwal_res = $conn->query($sql_jadwal);

// If Schedule is selected, fetch students
$selected_jadwal = $_GET['jadwal_id'] ?? '';
$students = [];
if ($selected_jadwal) {
    $students_sql = "SELECT s.id, s.nama_lengkap, s.nisn FROM siswa s
                     JOIN jadwal_kelas jk ON s.kelas_id = jk.kelas_id
                     WHERE jk.id = '$selected_jadwal'
                     ORDER BY s.nama_lengkap ASC";
    $students = $conn->query($students_sql);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Presensi - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'absensi';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-plus-circle"></i> Catat Presensi</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container" style="max-width: 1000px;">
                    <form method="GET" class="form" id="filterForm">
                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem;">
                            <div>
                                <label for="jadwal_id">Pilih Jadwal / Mata Pelajaran:</label>
                                <select name="jadwal_id" id="jadwal_id" onchange="this.form.submit()" required>
                                    <option value="">-- Pilih Jadwal --</option>
                                    <?php while ($j = $jadwal_res->fetch_assoc()): ?>
                                        <option value="<?php echo $j['id']; ?>" <?php echo ($selected_jadwal == $j['id']) ? 'selected' : ''; ?>>
                                            <?php echo "{$j['hari']} Sesi {$j['sesi']} - {$j['nama_mapel']} ({$j['nama_kelas']})"; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div>
                                <label>Tanggal:</label>
                                <input type="date" name="tanggal" value="<?php echo $_GET['tanggal'] ?? date('Y-m-d'); ?>" onchange="this.form.submit()">
                            </div>
                        </div>
                    </form>

                    <?php if ($selected_jadwal && $students && $students->num_rows > 0): ?>
                        <form method="POST" class="form" style="margin-top: 2rem;">
                            <input type="hidden" name="jadwal_id" value="<?php echo htmlspecialchars($selected_jadwal); ?>">
                            <input type="hidden" name="tanggal" value="<?php echo htmlspecialchars($_GET['tanggal'] ?? date('Y-m-d')); ?>">

                            <table style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>NISN</th>
                                        <th>Status Kehadiran</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    while ($s = $students->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><strong><?php echo $s['nama_lengkap']; ?></strong></td>
                                            <td><?php echo $s['nisn']; ?></td>
                                            <td>
                                                <div style="display: flex; gap: 0.5rem;">
                                                    <label style="display: flex; align-items: center; gap: 0.2rem; cursor: pointer;">
                                                        <input type="radio" name="status[<?php echo $s['id']; ?>]" value="Hadir" checked> H
                                                    </label>
                                                    <label style="display: flex; align-items: center; gap: 0.2rem; cursor: pointer;">
                                                        <input type="radio" name="status[<?php echo $s['id']; ?>]" value="Izin"> I
                                                    </label>
                                                    <label style="display: flex; align-items: center; gap: 0.2rem; cursor: pointer;">
                                                        <input type="radio" name="status[<?php echo $s['id']; ?>]" value="Sakit"> S
                                                    </label>
                                                    <label style="display: flex; align-items: center; gap: 0.2rem; cursor: pointer;">
                                                        <input type="radio" name="status[<?php echo $s['id']; ?>]" value="Alpa"> A
                                                    </label>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" name="keterangan[<?php echo $s['id']; ?>]" placeholder="..." style="padding: 0.3rem; border-radius: 4px; border: 1px solid #ddd; width: 100%;">
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>

                            <div class="form-actions" style="margin-top: 2rem;">
                                <button type="submit" name="save_attendance">Simpan Presensi</button>
                                <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                            </div>
                        </form>
                    <?php elseif ($selected_jadwal): ?>
                        <div style="text-align: center; padding: 2rem; color: #666;">
                            Tidak ada siswa di kelas ini.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>

</html>