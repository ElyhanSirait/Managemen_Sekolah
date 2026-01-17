<?php
include '../../includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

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
    $status = $_POST['status'];
    $approved_by = $_POST['approved_by'] ?: null;
    $approved_at = $_POST['approved_at'] ?: null;

    // File handling
    $dokumen = $data['dokumen'];
    $foto = $data['foto'];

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

    $stmt = $conn->prepare("UPDATE poin_prestasi SET siswa_id=?, jenis_prestasi=?, kategori=?, nama_prestasi=?, deskripsi=?, tingkat=?, peringkat=?, poin=?, tanggal=?, penyelenggara=?, lokasi=?, keterangan=?, dokumen=?, foto=?, status=?, approved_by=?, approved_at=? WHERE id=?");
    $stmt->bind_param("isissssisssssssisi", $siswa_id, $jenis_prestasi, $kategori_id, $nama_prestasi, $deskripsi, $tingkat, $peringkat, $poin, $tanggal, $penyelenggara, $lokasi, $keterangan, $dokumen, $foto, $status, $approved_by, $approved_at, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengupdate data: " . $stmt->error;
    }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM poin_prestasi WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header("Location: index.php");
    exit;
}

$students = $conn->query("SELECT id, nama_lengkap FROM siswa ORDER BY nama_lengkap ASC");
$categories = $conn->query("SELECT id, nama_kategori FROM poin_kategori WHERE jenis = 'prestasi' AND status = 'aktif'");
$users = $conn->query("SELECT id, username FROM users WHERE role IN ('admin', 'guru') ORDER BY username ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Prestasi - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-edit"></i> Edit Prestasi</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form" enctype="multipart/form-data">
                        <h3>Edit Poin Prestasi</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div>
                                <label for="siswa_id">Siswa:</label>
                                <select name="siswa_id" id="siswa_id" required>
                                    <option value="">Pilih Siswa</option>
                                    <?php while ($student = $students->fetch_assoc()): ?>
                                        <option value="<?php echo $student['id']; ?>" <?php echo ($student['id'] == $data['siswa_id']) ? 'selected' : ''; ?>>
                                            <?php echo $student['nama_lengkap']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="jenis_prestasi">Jenis Prestasi:</label>
                                <select name="jenis_prestasi" id="jenis_prestasi" required>
                                    <option value="Akademik" <?php echo ($data['jenis_prestasi'] == 'Akademik') ? 'selected' : ''; ?>>Akademik</option>
                                    <option value="Non-Akademik" <?php echo ($data['jenis_prestasi'] == 'Non-Akademik') ? 'selected' : ''; ?>>Non-Akademik</option>
                                </select>

                                <label for="kategori_id">Kategori Prestasi:</label>
                                <select name="kategori_id" id="kategori_id" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php while ($cat = $categories->fetch_assoc()): ?>
                                        <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $data['kategori']) ? 'selected' : ''; ?>>
                                            <?php echo $cat['nama_kategori']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="nama_prestasi">Nama Prestasi:</label>
                                <input type="text" name="nama_prestasi" id="nama_prestasi" value="<?php echo htmlspecialchars($data['nama_prestasi']); ?>" required>

                                <label for="tingkat">Tingkat:</label>
                                <select name="tingkat" id="tingkat" required>
                                    <?php $levels = ['Sekolah', 'Kecamatan', 'Kabupaten/Kota', 'Provinsi', 'Nasional', 'Internasional']; ?>
                                    <?php foreach ($levels as $l): ?>
                                        <option value="<?php echo $l; ?>" <?php echo ($data['tingkat'] == $l) ? 'selected' : ''; ?>><?php echo $l; ?></option>
                                    <?php endforeach; ?>
                                </select>

                                <label for="peringkat">Peringkat:</label>
                                <input type="text" name="peringkat" id="peringkat" value="<?php echo htmlspecialchars($data['peringkat']); ?>" required>
                            </div>
                            <div>
                                <label for="poin">Poin:</label>
                                <input type="number" name="poin" id="poin" value="<?php echo $data['poin']; ?>" required>

                                <label for="tanggal">Tanggal:</label>
                                <input type="date" name="tanggal" id="tanggal" value="<?php echo $data['tanggal']; ?>" required>

                                <label for="penyelenggara">Penyelenggara:</label>
                                <input type="text" name="penyelenggara" id="penyelenggara" value="<?php echo htmlspecialchars($data['penyelenggara']); ?>">

                                <label for="lokasi">Lokasi:</label>
                                <input type="text" name="lokasi" id="lokasi" value="<?php echo htmlspecialchars($data['lokasi']); ?>">

                                <label for="dokumen">Dokumen Sertifikat:</label>
                                <input type="file" name="dokumen" id="dokumen">
                                <?php if ($data['dokumen']): ?>
                                    <small>File saat ini: <a href="../../uploads/prestasi/dokumen/<?php echo $data['dokumen']; ?>" target="_blank"><?php echo $data['dokumen']; ?></a></small>
                                <?php endif; ?>

                                <label for="foto">Foto:</label>
                                <input type="file" name="foto" id="foto">
                                <?php if ($data['foto']): ?>
                                    <small>File saat ini: <a href="../../uploads/prestasi/foto/<?php echo $data['foto']; ?>" target="_blank"><?php echo $data['foto']; ?></a></small>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                            <div>
                                <label for="status">Status:</label>
                                <select name="status" id="status" required>
                                    <option value="pending" <?php echo $data['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="approved" <?php echo $data['status'] == 'approved' ? 'selected' : ''; ?>>Approved</option>
                                    <option value="rejected" <?php echo $data['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                            </div>
                            <div>
                                <label for="approved_by">Disetujui Oleh:</label>
                                <select name="approved_by" id="approved_by">
                                    <option value="">Pilih User</option>
                                    <?php while ($user = $users->fetch_assoc()): ?>
                                        <option value="<?php echo $user['id']; ?>" <?php echo ($user['id'] == $data['approved_by']) ? 'selected' : ''; ?>>
                                            <?php echo $user['username']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <label for="approved_at">Waktu Persetujuan:</label>
                        <input type="datetime-local" name="approved_at" id="approved_at" value="<?php echo $data['approved_at'] ? date('Y-m-d\TH:i', strtotime($data['approved_at'])) : ''; ?>">

                        <label for="deskripsi">Deskripsi Singkat:</label>
                        <textarea name="deskripsi" id="deskripsi" rows="2"><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>

                        <label for="keterangan">Keterangan Tambahan:</label>
                        <textarea name="keterangan" id="keterangan" rows="3"><?php echo htmlspecialchars($data['keterangan']); ?></textarea>

                        <div class="form-actions">
                            <button type="submit" name="edit">Update</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>