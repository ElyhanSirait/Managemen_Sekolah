<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (isset($_POST['add'])) {
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $jumlah = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $lokasi = $_POST['lokasi'];

    $stmt = $conn->prepare("INSERT INTO inventaris (kode_barang, nama_barang, kategori, jumlah, kondisi, lokasi) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiss", $kode_barang, $nama_barang, $kategori, $jumlah, $kondisi, $lokasi);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Barang berhasil ditambahkan ke inventaris!";
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menambahkan data: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'inventaris';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-boxes"></i> Tambah Barang Inventaris</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3><i class="fas fa-plus-circle"></i> Detail Barang</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="kode_barang">Kode Barang:</label>
                                <input type="text" name="kode_barang" id="kode_barang" placeholder="Contoh: BRG005" required>

                                <label for="nama_barang">Nama Barang:</label>
                                <input type="text" name="nama_barang" id="nama_barang" required>

                                <label for="kategori">Kategori:</label>
                                <select name="kategori" id="kategori" required>
                                    <option value="">Pilih Kategori</option>
                                    <option value="Mebel">Mebel</option>
                                    <option value="Elektronik">Elektronik</option>
                                    <option value="Alat Olahraga">Alat Olahraga</option>
                                    <option value="Buku/Pustaka">Buku/Pustaka</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label for="jumlah">Jumlah:</label>
                                <input type="number" name="jumlah" id="jumlah" min="0" required>

                                <label for="kondisi">Kondisi:</label>
                                <select name="kondisi" id="kondisi" required>
                                    <option value="Baik">Baik</option>
                                    <option value="Rusak Ringan">Rusak Ringan</option>
                                    <option value="Rusak Berat">Rusak Berat</option>
                                </select>

                                <label for="lokasi">Lokasi:</label>
                                <input type="text" name="lokasi" id="lokasi" required>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" name="add" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">Simpan Barang</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>