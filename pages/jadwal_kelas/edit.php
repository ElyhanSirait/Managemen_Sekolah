<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mapel_id = $_POST['mapel_id'];
    $kelas_id = $_POST['kelas_id'];
    $guru_id = $_POST['guru_id'];
    $hari = $_POST['hari'];
    $sesi = $_POST['sesi'];
    $ruangan = $_POST['ruangan'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE jadwal_kelas SET kelas_id=?, mapel_id=?, guru_id=?, hari=?, sesi=?, ruangan=?, status=? WHERE id=?");
    $stmt->bind_param("iiisissi", $kelas_id, $mapel_id, $guru_id, $hari, $sesi, $ruangan, $status, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengupdate data: " . $stmt->error;
    }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM jadwal_kelas WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$schedule = $stmt->get_result()->fetch_assoc();

if (!$schedule) {
    header("Location: index.php");
    exit;
}

// Get dropdown data
$classes = $conn->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
$subjects = $conn->query("SELECT id, nama_mapel, kode_mapel FROM mata_pelajaran ORDER BY nama_mapel ASC");
$teachers = $conn->query("SELECT id, nama_lengkap FROM users WHERE role = 'guru' ORDER BY nama_lengkap ASC");
$sessions = $conn->query("SELECT DISTINCT sesi FROM jam_pelajaran ORDER BY sesi ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal Kelas - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'jadwal_kelas';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-edit"></i> Edit Jadwal Kelas</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3>Edit Jadwal Kelas</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div>
                                <label for="kelas_id">Kelas:</label>
                                <select name="kelas_id" id="kelas_id" required>
                                    <?php while ($class = $classes->fetch_assoc()): ?>
                                        <option value="<?php echo $class['id']; ?>" <?php echo ($class['id'] == $schedule['kelas_id']) ? 'selected' : ''; ?>>
                                            <?php echo $class['nama_kelas']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="mapel_id">Mata Pelajaran:</label>
                                <select name="mapel_id" id="mapel_id" required>
                                    <?php while ($subject = $subjects->fetch_assoc()): ?>
                                        <option value="<?php echo $subject['id']; ?>" <?php echo ($subject['id'] == $schedule['mapel_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($subject['nama_mapel']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="guru_id">Guru Pengampu:</label>
                                <select name="guru_id" id="guru_id" required>
                                    <?php while ($teacher = $teachers->fetch_assoc()): ?>
                                        <option value="<?php echo $teacher['id']; ?>" <?php echo ($teacher['id'] == $schedule['guru_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($teacher['nama_lengkap']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div>
                                <label for="hari">Hari:</label>
                                <select name="hari" id="hari" required>
                                    <?php $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']; ?>
                                    <?php foreach ($days as $day): ?>
                                        <option value="<?php echo $day; ?>" <?php echo $schedule['hari'] == $day ? 'selected' : ''; ?>><?php echo $day; ?></option>
                                    <?php endforeach; ?>
                                </select>

                                <label for="sesi">Sesi Jam:</label>
                                <select name="sesi" id="sesi" required>
                                    <?php while ($s = $sessions->fetch_assoc()): ?>
                                        <option value="<?php echo $s['sesi']; ?>" <?php echo ($s['sesi'] == $schedule['sesi']) ? 'selected' : ''; ?>>
                                            <?php echo $s['sesi']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="ruangan">Ruangan:</label>
                                <input type="text" name="ruangan" id="ruangan" value="<?php echo htmlspecialchars($schedule['ruangan']); ?>" required>

                                <label for="status">Status:</label>
                                <select name="status" id="status" required>
                                    <option value="aktif" <?php echo ($schedule['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="nonaktif" <?php echo ($schedule['status'] == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-actions" style="margin-top: 1rem;">
                            <button type="submit" name="edit">Update Jadwal</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>