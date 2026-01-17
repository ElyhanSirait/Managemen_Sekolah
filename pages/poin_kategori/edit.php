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
    $jenis = $_POST['jenis'];
    $nama_kategori = $_POST['nama_kategori'];
    $deskripsi = $_POST['deskripsi'];
    $poin_min = $_POST['poin_min'];
    $poin_max = $_POST['poin_max'];
    $sanksi = $_POST['sanksi'];
    $penghargaan = $_POST['penghargaan'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE poin_kategori SET jenis=?, nama_kategori=?, deskripsi=?, poin_min=?, poin_max=?, sanksi=?, penghargaan=?, status=? WHERE id=?");
    $stmt->bind_param("sssiisssi", $jenis, $nama_kategori, $deskripsi, $poin_min, $poin_max, $sanksi, $penghargaan, $status, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengupdate data: " . $stmt->error;
    }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM poin_kategori WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$category = $stmt->get_result()->fetch_assoc();

if (!$category) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori Poin - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-edit"></i> Edit Kategori Poin</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3>Edit Kategori Poin</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="jenis">Jenis Kategori:</label>
                                <select name="jenis" id="jenis" required>
                                    <option value="prestasi" <?php echo ($category['jenis'] == 'prestasi') ? 'selected' : ''; ?>>Prestasi</option>
                                    <option value="pelanggaran" <?php echo ($category['jenis'] == 'pelanggaran') ? 'selected' : ''; ?>>Pelanggaran</option>
                                </select>

                                <label for="nama_kategori">Nama Kategori:</label>
                                <input type="text" name="nama_kategori" id="nama_kategori" value="<?php echo htmlspecialchars($category['nama_kategori']); ?>" required>

                                <label for="status">Status:</label>
                                <select name="status" id="status" required>
                                    <option value="aktif" <?php echo ($category['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="nonaktif" <?php echo ($category['status'] == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                                </select>
                            </div>
                            <div>
                                <label for="poin_min">Poin Minimal:</label>
                                <input type="number" name="poin_min" id="poin_min" value="<?php echo $category['poin_min']; ?>">

                                <label for="poin_max">Poin Maksimal:</label>
                                <input type="number" name="poin_max" id="poin_max" value="<?php echo $category['poin_max']; ?>">
                            </div>
                        </div>

                        <label for="deskripsi">Deskripsi:</label>
                        <textarea name="deskripsi" id="deskripsi" rows="2"><?php echo htmlspecialchars($category['deskripsi']); ?></textarea>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1rem;">
                            <div>
                                <label for="sanksi">Saran Sanksi:</label>
                                <textarea name="sanksi" id="sanksi" rows="3"><?php echo htmlspecialchars($category['sanksi']); ?></textarea>
                            </div>
                            <div>
                                <label for="penghargaan">Saran Penghargaan:</label>
                                <textarea name="penghargaan" id="penghargaan" rows="3"><?php echo htmlspecialchars($category['penghargaan']); ?></textarea>
                            </div>
                        </div>

                        <div class="form-actions" style="margin-top: 1.5rem;">
                            <button type="submit" name="edit" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">Update Kategori</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>