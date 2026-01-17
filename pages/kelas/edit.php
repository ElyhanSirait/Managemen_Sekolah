<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

if (isset($_POST['edit'])) {
    $nama_kelas = $_POST['nama_kelas'];
    $tingkat = $_POST['tingkat'];
    $jurusan = $_POST['jurusan'];
    $wali_kelas_id = !empty($_POST['wali_kelas_id']) ? $_POST['wali_kelas_id'] : NULL;
    $kapasitas = !empty($_POST['kapasitas']) ? $_POST['kapasitas'] : 30;
    $tahun_ajaran_id = $_POST['tahun_ajaran_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE kelas SET nama_kelas=?, tingkat=?, jurusan=?, wali_kelas_id=?, kapasitas=?, tahun_ajaran_id=?, status=? WHERE id=?");
    $stmt->bind_param("sssiissi", $nama_kelas, $tingkat, $jurusan, $wali_kelas_id, $kapasitas, $tahun_ajaran_id, $status, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengupdate data: " . $stmt->error;
    }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM kelas WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$class = $stmt->get_result()->fetch_assoc();

if (!$class) {
    header("Location: index.php");
    exit;
}

// Fetch teachers
$teachers = $conn->query("SELECT * FROM users WHERE role = 'guru' ORDER BY nama_lengkap ASC");
// Fetch Tahun Ajaran
$tahun_ajaran = $conn->query("SELECT * FROM tahun_ajaran ORDER BY tahun_ajaran DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kelas - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'kelas';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-edit"></i> Edit Kelas</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3><i class="fas fa-edit"></i> Edit Data Kelas</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="nama_kelas">Nama Kelas:</label>
                                <input type="text" name="nama_kelas" id="nama_kelas" value="<?php echo htmlspecialchars($class['nama_kelas']); ?>" required>

                                <label for="tingkat">Tingkat:</label>
                                <select name="tingkat" id="tingkat" required>
                                    <option value="10" <?php echo ($class['tingkat'] == '10') ? 'selected' : ''; ?>>10</option>
                                    <option value="11" <?php echo ($class['tingkat'] == '11') ? 'selected' : ''; ?>>11</option>
                                    <option value="12" <?php echo ($class['tingkat'] == '12') ? 'selected' : ''; ?>>12</option>
                                </select>

                                <label for="jurusan">Jurusan:</label>
                                <input type="text" name="jurusan" id="jurusan" value="<?php echo htmlspecialchars($class['jurusan']); ?>">
                            </div>
                            <div>
                                <label for="wali_kelas_id">Wali Kelas:</label>
                                <select name="wali_kelas_id" id="wali_kelas_id">
                                    <option value="">-- Pilih Wali Kelas --</option>
                                    <?php while ($t = $teachers->fetch_assoc()): ?>
                                        <option value="<?php echo $t['id']; ?>" <?php echo ($class['wali_kelas_id'] == $t['id']) ? 'selected' : ''; ?>>
                                            <?php echo $t['nama_lengkap']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="kapasitas">Kapasitas Siswa:</label>
                                <input type="number" name="kapasitas" id="kapasitas" value="<?php echo $class['kapasitas']; ?>">

                                <label for="tahun_ajaran_id">Tahun Ajaran:</label>
                                <select name="tahun_ajaran_id" id="tahun_ajaran_id" required>
                                    <?php while ($ta = $tahun_ajaran->fetch_assoc()): ?>
                                        <option value="<?php echo $ta['id']; ?>" <?php echo ($class['tahun_ajaran_id'] == $ta['id']) ? 'selected' : ''; ?>>
                                            <?php echo $ta['tahun_ajaran']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label for="status">Status:</label>
                            <select name="status" id="status" required>
                                <option value="aktif" <?php echo ($class['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                                <option value="nonaktif" <?php echo ($class['status'] == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                            </select>
                        </div>

                        <div class="form-actions" style="margin-top: 1rem;">
                            <button type="submit" name="edit" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">Update Kelas</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>