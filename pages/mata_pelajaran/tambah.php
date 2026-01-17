<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (isset($_POST['add'])) {
    $kode_mapel = $_POST['kode_mapel'];
    $nama_mapel = $_POST['nama_mapel'];
    $kategori = $_POST['kategori'];
    $tingkat = $_POST['tingkat'];
    $deskripsi = $_POST['deskripsi'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO mata_pelajaran (kode_mapel, nama_mapel, kategori, tingkat, deskripsi, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $kode_mapel, $nama_mapel, $kategori, $tingkat, $deskripsi, $status);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menambah data: " . $stmt->error;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mata Pelajaran - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'mata_pelajaran';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-book"></i> Tambah Mata Pelajaran</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3>Mata Pelajaran Baru</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div>
                                <label for="kode_mapel">Kode Mapel:</label>
                                <input type="text" name="kode_mapel" id="kode_mapel" required placeholder="Contoh: MAT-10">

                                <label for="nama_mapel">Nama Mata Pelajaran:</label>
                                <input type="text" name="nama_mapel" id="nama_mapel" required placeholder="Contoh: Matematika">

                                <label for="kategori">Kategori:</label>
                                <select name="kategori" id="kategori" required>
                                    <option value="Wajib">Wajib</option>
                                    <option value="Peminatan">Peminatan</option>
                                    <option value="Muatan Lokal">Muatan Lokal</option>
                                </select>
                            </div>
                            <div>
                                <label for="tingkat">Tingkat Kelas:</label>
                                <select name="tingkat" id="tingkat" required>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="12">12</option>
                                </select>

                                <label for="status">Status:</label>
                                <select name="status" id="status" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>

                                <label for="deskripsi">Deskripsi:</label>
                                <textarea name="deskripsi" id="deskripsi" rows="2" placeholder="Keterangan tambahan..."></textarea>
                            </div>
                        </div>

                        <div class="form-actions" style="margin-top: 1rem;">
                            <button type="submit" name="add">Simpan</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>