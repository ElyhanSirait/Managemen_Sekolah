<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$item = $conn->query("SELECT * FROM inventaris WHERE id = $id")->fetch_assoc();

if (isset($_POST['edit'])) {
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $jumlah = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $lokasi = $_POST['lokasi'];

    $stmt = $conn->prepare("UPDATE inventaris SET kode_barang = ?, nama_barang = ?, kategori = ?, jumlah = ?, kondisi = ?, lokasi = ? WHERE id = ?");
    $stmt->bind_param("sssissi", $kode_barang, $nama_barang, $kategori, $jumlah, $kondisi, $lokasi, $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Data barang berhasil diperbarui!";
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal memperbarui data: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-edit"></i> Edit Barang Inventaris</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3><i class="fas fa-pencil-alt"></i> Update Data Barang</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="kode_barang">Kode Barang:</label>
                                <input type="text" name="kode_barang" id="kode_barang" value="<?php echo htmlspecialchars($item['kode_barang']); ?>" required>

                                <label for="nama_barang">Nama Barang:</label>
                                <input type="text" name="nama_barang" id="nama_barang" value="<?php echo htmlspecialchars($item['nama_barang']); ?>" required>

                                <label for="kategori">Kategori:</label>
                                <select name="kategori" id="kategori" required>
                                    <option value="Mebel" <?php echo $item['kategori'] == 'Mebel' ? 'selected' : ''; ?>>Mebel</option>
                                    <option value="Elektronik" <?php echo $item['kategori'] == 'Elektronik' ? 'selected' : ''; ?>>Elektronik</option>
                                    <option value="Alat Olahraga" <?php echo $item['kategori'] == 'Alat Olahraga' ? 'selected' : ''; ?>>Alat Olahraga</option>
                                    <option value="Buku/Pustaka" <?php echo $item['kategori'] == 'Buku/Pustaka' ? 'selected' : ''; ?>>Buku/Pustaka</option>
                                    <option value="Lainnya" <?php echo $item['kategori'] == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label for="jumlah">Jumlah:</label>
                                <input type="number" name="jumlah" id="jumlah" value="<?php echo $item['jumlah']; ?>" min="0" required>

                                <label for="kondisi">Kondisi:</label>
                                <select name="kondisi" id="kondisi" required>
                                    <option value="Baik" <?php echo $item['kondisi'] == 'Baik' ? 'selected' : ''; ?>>Baik</option>
                                    <option value="Rusak Ringan" <?php echo $item['kondisi'] == 'Rusak Ringan' ? 'selected' : ''; ?>>Rusak Ringan</option>
                                    <option value="Rusak Berat" <?php echo $item['kondisi'] == 'Rusak Berat' ? 'selected' : ''; ?>>Rusak Berat</option>
                                </select>

                                <label for="lokasi">Lokasi:</label>
                                <input type="text" name="lokasi" id="lokasi" value="<?php echo htmlspecialchars($item['lokasi']); ?>" required>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" name="edit" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">Update Barang</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>