<?php
include '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $siswa_id = $_POST['siswa_id'];
    $kategori_id = $_POST['kategori_id'];
    $jenis_pelanggaran = $_POST['jenis_pelanggaran'];
    $deskripsi = $_POST['deskripsi'];
    $poin = $_POST['poin'];
    $tanggal = $_POST['tanggal'];
    $sanksi = $_POST['sanksi'];
    $lokasi = $_POST['lokasi'];
    $saksi = $_POST['saksi'];
    $ditindak_oleh = $_SESSION['user_id'] ?? 1;

    $stmt = $conn->prepare("INSERT INTO poin_pelanggaran (siswa_id, kategori_pelanggaran, jenis_pelanggaran, deskripsi, poin, tanggal, sanksi, lokasi, saksi, ditindak_oleh, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'open')");
    $stmt->bind_param("iisssssssi", $siswa_id, $kategori_id, $jenis_pelanggaran, $deskripsi, $poin, $tanggal, $sanksi, $lokasi, $saksi, $ditindak_oleh);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menambah data: " . $stmt->error;
    }
    $stmt->close();
}

$students = $conn->query("SELECT id, nama_lengkap FROM siswa ORDER BY nama_lengkap ASC");
$categories = $conn->query("SELECT id, nama_kategori FROM poin_kategori WHERE jenis = 'pelanggaran' AND status = 'aktif'");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggaran - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-exclamation-triangle"></i> Tambah Pelanggaran</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3>Tambah Poin Pelanggaran</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div>
                                <label for="siswa_id">Siswa:</label>
                                <select name="siswa_id" id="siswa_id" required>
                                    <option value="">Pilih Siswa</option>
                                    <?php while ($student = $students->fetch_assoc()): ?>
                                        <option value="<?php echo $student['id']; ?>"><?php echo $student['nama_lengkap']; ?></option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="jenis_pelanggaran">Jenis Pelanggaran:</label>
                                <select name="jenis_pelanggaran" id="jenis_pelanggaran" required>
                                    <option value="Ringan">Ringan</option>
                                    <option value="Sedang">Sedang</option>
                                    <option value="Berat">Berat</option>
                                </select>

                                <label for="kategori_id">Kategori Pelanggaran:</label>
                                <select name="kategori_id" id="kategori_id" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php while ($cat = $categories->fetch_assoc()): ?>
                                        <option value="<?php echo $cat['id']; ?>"><?php echo $cat['nama_kategori']; ?></option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="poin">Poin (Minus):</label>
                                <input type="number" name="poin" id="poin" placeholder="Contoh: 10" required>
                            </div>
                            <div>
                                <label for="tanggal">Tanggal:</label>
                                <input type="date" name="tanggal" id="tanggal" value="<?php echo date('Y-m-d'); ?>" required>

                                <label for="lokasi">Lokasi Kejadian:</label>
                                <input type="text" name="lokasi" id="lokasi" placeholder="Contoh: Kantin, Kelas, Luar Sekolah">

                                <label for="saksi">Saksi:</label>
                                <input type="text" name="saksi" id="saksi" placeholder="Nama saksi jika ada">

                                <label for="sanksi">Sanksi (Diberikan):</label>
                                <input type="text" name="sanksi" id="sanksi" placeholder="Contoh: Teguran Lisan, Pembersihan Halaman">
                            </div>
                        </div>

                        <label for="deskripsi">Deskripsi Pelanggaran:</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3" placeholder="Detail kejadian..."></textarea>

                        <div class="form-actions">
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