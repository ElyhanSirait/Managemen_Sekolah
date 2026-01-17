<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru']);

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];
    $waktu_masuk = $_POST['waktu_masuk'] ?: NULL;
    $waktu_pulang = $_POST['waktu_pulang'] ?: NULL;

    $stmt = $conn->prepare("UPDATE absensi SET status=?, keterangan=?, waktu_masuk=?, waktu_pulang=? WHERE id=?");
    $stmt->bind_param("ssssi", $status, $keterangan, $waktu_masuk, $waktu_pulang, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengupdate presensi: " . $stmt->error;
    }
}

$sql = "SELECT a.*, s.nama_lengkap as nama_siswa, mp.nama_mapel, k.nama_kelas
        FROM absensi a
        JOIN siswa s ON a.siswa_id = s.id
        JOIN jadwal_kelas jk ON a.jadwal_id = jk.id
        JOIN kelas k ON jk.kelas_id = k.id
        JOIN mata_pelajaran mp ON jk.mapel_id = mp.id
        WHERE a.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Presensi - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-edit"></i> Edit Presensi</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container" style="max-width: 600px;">
                    <form method="POST" class="form">
                        <h3>Edit Presensi Siswa</h3>
                        <p><strong>Siswa:</strong> <?php echo $data['nama_siswa']; ?></p>
                        <p><strong>Pelajaran:</strong> <?php echo $data['nama_mapel']; ?> (<?php echo $data['nama_kelas']; ?>)</p>
                        <p><strong>Tanggal:</strong> <?php echo $data['tanggal']; ?></p>
                        <hr style="margin: 1rem 0;">

                        <?php if ($error): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <label for="status">Status Kehadiran:</label>
                        <select name="status" id="status" required>
                            <option value="Hadir" <?php echo ($data['status'] == 'Hadir') ? 'selected' : ''; ?>>Hadir</option>
                            <option value="Izin" <?php echo ($data['status'] == 'Izin') ? 'selected' : ''; ?>>Izin</option>
                            <option value="Sakit" <?php echo ($data['status'] == 'Sakit') ? 'selected' : ''; ?>>Sakit</option>
                            <option value="Alpa" <?php echo ($data['status'] == 'Alpa') ? 'selected' : ''; ?>>Alpa</option>
                        </select>

                        <label for="waktu_masuk">Waktu Masuk:</label>
                        <input type="time" name="waktu_masuk" id="waktu_masuk" value="<?php echo $data['waktu_masuk']; ?>">

                        <label for="waktu_pulang">Waktu Pulang:</label>
                        <input type="time" name="waktu_pulang" id="waktu_pulang" value="<?php echo $data['waktu_pulang']; ?>">

                        <label for="keterangan">Keterangan:</label>
                        <textarea name="keterangan" id="keterangan" rows="3"><?php echo htmlspecialchars($data['keterangan']); ?></textarea>

                        <div class="form-actions">
                            <button type="submit">Update Presensi</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>