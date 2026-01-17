<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (isset($_POST['add'])) {
    $nama_kelas = $_POST['nama_kelas'];
    $tingkat = $_POST['tingkat'];
    $jurusan = $_POST['jurusan'];
    $wali_kelas_id = !empty($_POST['wali_kelas_id']) ? $_POST['wali_kelas_id'] : NULL;
    $kapasitas = !empty($_POST['kapasitas']) ? $_POST['kapasitas'] : 30;
    $tahun_ajaran_id = $_POST['tahun_ajaran_id'];
    $status = 'aktif';

    $stmt = $conn->prepare("INSERT INTO kelas (nama_kelas, tingkat, jurusan, wali_kelas_id, kapasitas, tahun_ajaran_id, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiiss", $nama_kelas, $tingkat, $jurusan, $wali_kelas_id, $kapasitas, $tahun_ajaran_id, $status);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menambah data: " . $stmt->error;
    }
    $stmt->close();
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
    <title>Tambah Kelas - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-chalkboard"></i> Tambah Kelas</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3><i class="fas fa-plus-circle"></i> Data Kelas Baru</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="nama_kelas">Nama Kelas:</label>
                                <input type="text" name="nama_kelas" id="nama_kelas" required placeholder="Contoh: X IPA 1">

                                <label for="tingkat">Tingkat:</label>
                                <select name="tingkat" id="tingkat" required>
                                    <option value="">Pilih Tingkat</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="12">12</option>
                                </select>

                                <label for="jurusan">Jurusan:</label>
                                <input type="text" name="jurusan" id="jurusan" placeholder="Contoh: IPA, IPS, RPL">
                            </div>
                            <div>
                                <label for="wali_kelas_id">Wali Kelas:</label>
                                <select name="wali_kelas_id" id="wali_kelas_id">
                                    <option value="">-- Pilih Wali Kelas --</option>
                                    <?php while ($t = $teachers->fetch_assoc()): ?>
                                        <option value="<?php echo $t['id']; ?>"><?php echo $t['nama_lengkap']; ?></option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="kapasitas">Kapasitas Siswa:</label>
                                <input type="number" name="kapasitas" id="kapasitas" value="30">

                                <label for="tahun_ajaran_id">Tahun Ajaran:</label>
                                <select name="tahun_ajaran_id" id="tahun_ajaran_id" required>
                                    <?php while ($ta = $tahun_ajaran->fetch_assoc()): ?>
                                        <option value="<?php echo $ta['id']; ?>" <?php echo $ta['status'] == 'aktif' ? 'selected' : ''; ?>>
                                            <?php echo $ta['tahun_ajaran']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-actions" style="margin-top: 1rem;">
                            <button type="submit" name="add" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">Simpan Kelas</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>