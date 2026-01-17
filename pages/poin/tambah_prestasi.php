<?php
include '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $siswa_id = $_POST['siswa_id'];
    $kategori_id = $_POST['kategori_id'];
    $jenis_prestasi = $_POST['jenis_prestasi'];
    $nama_prestasi = $_POST['nama_prestasi'];
    $deskripsi = $_POST['deskripsi'];
    $tingkat = $_POST['tingkat'];
    $peringkat = $_POST['peringkat'];
    $poin = $_POST['poin'];
    $tanggal = $_POST['tanggal'];
    $penyelenggara = $_POST['penyelenggara'];
    $lokasi = $_POST['lokasi'];
    $keterangan = $_POST['keterangan'];
    $created_by = $_SESSION['user_id'] ?? 1;

    // File handling
    $dokumen = '';
    $foto = '';

    if (!empty($_FILES['dokumen']['name'])) {
        $target_dir = "../../uploads/prestasi/dokumen/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $dokumen = time() . "_" . basename($_FILES["dokumen"]["name"]);
        move_uploaded_file($_FILES["dokumen"]["tmp_name"], $target_dir . $dokumen);
    }

    if (!empty($_FILES['foto']['name'])) {
        $target_dir = "../../uploads/prestasi/foto/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $foto = time() . "_" . basename($_FILES["foto"]["name"]);
        move_uploaded_file($_FILES["foto"]["tmp_name"], $target_dir . $foto);
    }

    $stmt = $conn->prepare("INSERT INTO poin_prestasi (siswa_id, jenis_prestasi, kategori, nama_prestasi, deskripsi, tingkat, peringkat, poin, tanggal, penyelenggara, lokasi, keterangan, dokumen, foto, created_by, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("isissssissssssi", $siswa_id, $jenis_prestasi, $kategori_id, $nama_prestasi, $deskripsi, $tingkat, $peringkat, $poin, $tanggal, $penyelenggara, $lokasi, $keterangan, $dokumen, $foto, $created_by);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menambah data: " . $stmt->error;
    }
    $stmt->close();
}

$students = $conn->query("SELECT id, nama_lengkap FROM siswa ORDER BY nama_lengkap ASC");
$categories = $conn->query("SELECT id, nama_kategori FROM poin_kategori WHERE jenis = 'prestasi' AND status = 'aktif'");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Prestasi - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-trophy"></i> Tambah Prestasi</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form" enctype="multipart/form-data">
                        <h3>Tambah Poin Prestasi</h3>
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

                                <label for="jenis_prestasi">Jenis Prestasi:</label>
                                <select name="jenis_prestasi" id="jenis_prestasi" required>
                                    <option value="Akademik">Akademik</option>
                                    <option value="Non-Akademik">Non-Akademik</option>
                                </select>

                                <label for="kategori_id">Kategori Prestasi:</label>
                                <select name="kategori_id" id="kategori_id" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php while ($cat = $categories->fetch_assoc()): ?>
                                        <option value="<?php echo $cat['id']; ?>"><?php echo $cat['nama_kategori']; ?></option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="nama_prestasi">Nama Prestasi:</label>
                                <input type="text" name="nama_prestasi" id="nama_prestasi" placeholder="Contoh: Juara 1 Lomba Matematika" required>

                                <label for="tingkat">Tingkat:</label>
                                <select name="tingkat" id="tingkat" required>
                                    <option value="Sekolah">Sekolah</option>
                                    <option value="Kecamatan">Kecamatan</option>
                                    <option value="Kabupaten/Kota">Kabupaten/Kota</option>
                                    <option value="Provinsi">Provinsi</option>
                                    <option value="Nasional">Nasional</option>
                                    <option value="Internasional">Internasional</option>
                                </select>

                                <label for="peringkat">Peringkat:</label>
                                <input type="text" name="peringkat" id="peringkat" placeholder="Contoh: Juara 1, Harapan 2" required>
                            </div>
                            <div>
                                <label for="poin">Poin:</label>
                                <input type="number" name="poin" id="poin" required>

                                <label for="tanggal">Tanggal:</label>
                                <input type="date" name="tanggal" id="tanggal" value="<?php echo date('Y-m-d'); ?>" required>

                                <label for="penyelenggara">Penyelenggara:</label>
                                <input type="text" name="penyelenggara" id="penyelenggara" placeholder="Contoh: UNESA">

                                <label for="lokasi">Lokasi:</label>
                                <input type="text" name="lokasi" id="lokasi" placeholder="Contoh: Surabaya">

                                <label for="dokumen">Dokumen Sertifikat:</label>
                                <input type="file" name="dokumen" id="dokumen">

                                <label for="foto">Foto:</label>
                                <input type="file" name="foto" id="foto">
                            </div>
                        </div>

                        <label for="deskripsi">Deskripsi Singkat:</label>
                        <textarea name="deskripsi" id="deskripsi" rows="2" placeholder="Detail singkat prestasi..."></textarea>

                        <label for="keterangan">Keterangan Tambahan:</label>
                        <textarea name="keterangan" id="keterangan" rows="3" placeholder="Informasi tambahan lainnya..."></textarea>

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