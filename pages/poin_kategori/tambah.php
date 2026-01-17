<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (isset($_POST['add'])) {
    $jenis = $_POST['jenis'];
    $nama_kategori = $_POST['nama_kategori'];
    $deskripsi = $_POST['deskripsi'];
    $poin_min = $_POST['poin_min'];
    $poin_max = $_POST['poin_max'];
    $sanksi = $_POST['sanksi'];
    $penghargaan = $_POST['penghargaan'];
    $status = 'aktif';

    $stmt = $conn->prepare("INSERT INTO poin_kategori (jenis, nama_kategori, deskripsi, poin_min, poin_max, sanksi, penghargaan, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiisss", $jenis, $nama_kategori, $deskripsi, $poin_min, $poin_max, $sanksi, $penghargaan, $status);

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
    <title>Tambah Kategori Poin - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'poin';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-tag"></i> Tambah Kategori Poin</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3>Data Kategori Poin</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="jenis">Jenis Kategori:</label>
                                <select name="jenis" id="jenis" required>
                                    <option value="prestasi">Prestasi</option>
                                    <option value="pelanggaran">Pelanggaran</option>
                                </select>

                                <label for="nama_kategori">Nama Kategori:</label>
                                <input type="text" name="nama_kategori" id="nama_kategori" required placeholder="Contoh: Kedisiplinan, Kejuaraan Lomba">
                            </div>
                            <div>
                                <label for="poin_min">Poin Minimal (Saran):</label>
                                <input type="number" name="poin_min" id="poin_min" value="0">

                                <label for="poin_max">Poin Maksimal (Saran):</label>
                                <input type="number" name="poin_max" id="poin_max" value="100">
                            </div>
                        </div>

                        <label for="deskripsi">Deskripsi Kategori:</label>
                        <textarea name="deskripsi" id="deskripsi" rows="2" placeholder="Penjelasan singkat kategori ini"></textarea>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1rem;">
                            <div>
                                <label for="sanksi">Saran Sanksi (Untuk Pelanggaran):</label>
                                <textarea name="sanksi" id="sanksi" rows="3" placeholder="Jika jenis pelanggaran, apa sanksinya?"></textarea>
                            </div>
                            <div>
                                <label for="penghargaan">Saran Penghargaan (Untuk Prestasi):</label>
                                <textarea name="penghargaan" id="penghargaan" rows="3" placeholder="Jika jenis prestasi, apa penghargaannya?"></textarea>
                            </div>
                        </div>

                        <div class="form-actions" style="margin-top: 1.5rem;">
                            <button type="submit" name="add" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">Simpan Kategori</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>