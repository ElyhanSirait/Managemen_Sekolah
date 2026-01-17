<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru']);

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Security check: Only author or admin can edit
$announcement = $conn->query("SELECT * FROM pengumuman WHERE id = $id")->fetch_assoc();
if (!$announcement || ($role != 'admin' && $announcement['penulis_id'] != $user_id)) {
    $_SESSION['error'] = "Anda tidak memiliki akses untuk mengedit pengumuman ini.";
    header("Location: index.php");
    exit;
}

if (isset($_POST['edit'])) {
    $judul = $_POST['judul'];
    $konten = $_POST['konten'];
    $target_role = $_POST['target_role'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE pengumuman SET judul = ?, konten = ?, target_role = ?, status = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $judul, $konten, $target_role, $status, $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Pengumuman berhasil diperbarui!";
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal memperbarui pengumuman: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengumuman - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'pengumuman';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-edit"></i> Edit Pengumuman</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3><i class="fas fa-pencil-alt"></i> Update Publikasi</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="margin-bottom: 1.5rem;">
                            <label for="judul">Judul Pengumuman:</label>
                            <input type="text" name="judul" id="judul" value="<?php echo htmlspecialchars($announcement['judul']); ?>" required>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <div>
                                    <label for="target_role">Ditujukan Kepada:</label>
                                    <select name="target_role" id="target_role" required>
                                        <option value="semua" <?php echo $announcement['target_role'] == 'semua' ? 'selected' : ''; ?>>Semua</option>
                                        <option value="guru" <?php echo $announcement['target_role'] == 'guru' ? 'selected' : ''; ?>>Hanya Guru</option>
                                        <option value="siswa" <?php echo $announcement['target_role'] == 'siswa' ? 'selected' : ''; ?>>Hanya Siswa</option>
                                        <option value="admin" <?php echo $announcement['target_role'] == 'admin' ? 'selected' : ''; ?>>Hanya Admin</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="status">Status:</label>
                                    <select name="status" id="status" required>
                                        <option value="aktif" <?php echo $announcement['status'] == 'aktif' ? 'selected' : ''; ?>>Aktif (Tampil)</option>
                                        <option value="arsip" <?php echo $announcement['status'] == 'arsip' ? 'selected' : ''; ?>>Arsip (Sembunyi)</option>
                                    </select>
                                </div>
                            </div>

                            <label for="konten">Isi Pengumuman:</label>
                            <textarea name="konten" id="konten" rows="8" required><?php echo htmlspecialchars($announcement['konten']); ?></textarea>
                        </div>

                        <div class="form-actions">
                            <button type="submit" name="edit" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">Simpan Perubahan</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>