<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru']);

if (isset($_POST['add'])) {
    $judul = $_POST['judul'];
    $konten = $_POST['konten'];
    $target_role = $_POST['target_role'];
    $penulis_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO pengumuman (judul, konten, target_role, penulis_id, status) VALUES (?, ?, ?, ?, 'aktif')");
    $stmt->bind_param("sssi", $judul, $konten, $target_role, $penulis_id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Pengumuman berhasil diterbitkan!";
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menerbitkan pengumuman: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengumuman - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-bullhorn"></i> Buat Pengumuman</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3><i class="fas fa-paper-plane"></i> Publikasi Baru</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="margin-bottom: 1.5rem;">
                            <label for="judul">Judul Pengumuman:</label>
                            <input type="text" name="judul" id="judul" required placeholder="Contoh: Jadwal Ujian Akhir Semester">

                            <label for="target_role">Ditujukan Kepada:</label>
                            <select name="target_role" id="target_role" required>
                                <option value="semua">Semua (Admin, Guru, Siswa)</option>
                                <option value="guru">Hanya Guru</option>
                                <option value="siswa">Hanya Siswa</option>
                                <option value="admin">Hanya Admin</option>
                            </select>

                            <label for="konten">Isi Pengumuman:</label>
                            <textarea name="konten" id="konten" rows="8" required placeholder="Tuliskan detail pengumuman di sini..."></textarea>
                        </div>

                        <div class="form-actions">
                            <button type="submit" name="add" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">Terbitkan Sekarang</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>