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
    $jenis_pelanggaran = $_POST['jenis_pelanggaran'];
    $deskripsi = $_POST['deskripsi'];
    $poin = $_POST['poin'];
    $tanggal = $_POST['tanggal'];
    $sanksi = $_POST['sanksi'];
    $lokasi = $_POST['lokasi'];
    $saksi = $_POST['saksi'];
    $status = $_POST['status'];
    $tindak_lanjut = $_POST['tindak_lanjut'];
    $follow_up_by = $_POST['follow_up_by'] ?: null;
    $follow_up_at = $_POST['follow_up_at'] ?: null;

    $stmt = $conn->prepare("UPDATE poin_pelanggaran SET siswa_id=?, kategori_pelanggaran=?, jenis_pelanggaran=?, deskripsi=?, poin=?, tanggal=?, sanksi=?, lokasi=?, saksi=?, status=?, tindak_lanjut=?, follow_up_by=?, follow_up_at=? WHERE id=?");
    $stmt->bind_param("iisssssssssssi", $siswa_id, $kategori_id, $jenis_pelanggaran, $deskripsi, $poin, $tanggal, $sanksi, $lokasi, $saksi, $status, $tindak_lanjut, $follow_up_by, $follow_up_at, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengupdate data: " . $stmt->error;
    }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM poin_pelanggaran WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header("Location: index.php");
    exit;
}

$students = $conn->query("SELECT id, nama_lengkap FROM siswa ORDER BY nama_lengkap ASC");
$categories = $conn->query("SELECT id, nama_kategori FROM poin_kategori WHERE jenis = 'pelanggaran' AND status = 'aktif'");
$users = $conn->query("SELECT id, username FROM users WHERE role IN ('admin', 'guru') ORDER BY username ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggaran - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-edit"></i> Edit Pelanggaran</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3>Edit Poin Pelanggaran</h3>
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

                                <label for="jenis_pelanggaran">Jenis Pelanggaran:</label>
                                <select name="jenis_pelanggaran" id="jenis_pelanggaran" required>
                                    <option value="Ringan" <?php echo ($data['jenis_pelanggaran'] == 'Ringan') ? 'selected' : ''; ?>>Ringan</option>
                                    <option value="Sedang" <?php echo ($data['jenis_pelanggaran'] == 'Sedang') ? 'selected' : ''; ?>>Sedang</option>
                                    <option value="Berat" <?php echo ($data['jenis_pelanggaran'] == 'Berat') ? 'selected' : ''; ?>>Berat</option>
                                </select>

                                <label for="kategori_id">Kategori Pelanggaran:</label>
                                <select name="kategori_id" id="kategori_id" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php while ($cat = $categories->fetch_assoc()): ?>
                                        <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $data['kategori_pelanggaran']) ? 'selected' : ''; ?>>
                                            <?php echo $cat['nama_kategori']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="poin">Poin (Minus):</label>
                                <input type="number" name="poin" id="poin" value="<?php echo $data['poin']; ?>" required>
                            </div>
                            <div>
                                <label for="tanggal">Tanggal:</label>
                                <input type="date" name="tanggal" id="tanggal" value="<?php echo $data['tanggal']; ?>" required>

                                <label for="lokasi">Lokasi Kejadian:</label>
                                <input type="text" name="lokasi" id="lokasi" value="<?php echo htmlspecialchars($data['lokasi']); ?>">

                                <label for="saksi">Saksi:</label>
                                <input type="text" name="saksi" id="saksi" value="<?php echo htmlspecialchars($data['saksi']); ?>">

                                <label for="sanksi">Sanksi (Diberikan):</label>
                                <input type="text" name="sanksi" id="sanksi" value="<?php echo htmlspecialchars($data['sanksi']); ?>">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                            <div>
                                <label for="status">Status:</label>
                                <select name="status" id="status" required>
                                    <option value="open" <?php echo $data['status'] == 'open' ? 'selected' : ''; ?>>Open</option>
                                    <option value="investigation" <?php echo $data['status'] == 'investigation' ? 'selected' : ''; ?>>Investigation</option>
                                    <option value="resolved" <?php echo $data['status'] == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                    <option value="closed" <?php echo $data['status'] == 'closed' ? 'selected' : ''; ?>>Closed</option>
                                </select>
                            </div>
                            <div>
                                <label for="follow_up_by">Ditindak Lanjut Oleh:</label>
                                <select name="follow_up_by" id="follow_up_by">
                                    <option value="">Pilih User</option>
                                    <?php while ($user = $users->fetch_assoc()): ?>
                                        <option value="<?php echo $user['id']; ?>" <?php echo ($user['id'] == $data['follow_up_by']) ? 'selected' : ''; ?>>
                                            <?php echo $user['username']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <label for="follow_up_at">Waktu Tindak Lanjut:</label>
                        <input type="datetime-local" name="follow_up_at" id="follow_up_at" value="<?php echo $data['follow_up_at'] ? date('Y-m-d\TH:i', strtotime($data['follow_up_at'])) : ''; ?>">

                        <label for="deskripsi">Deskripsi Pelanggaran:</label>
                        <textarea name="deskripsi" id="deskripsi" rows="2"><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>

                        <label for="tindak_lanjut">Tindak Lanjut:</label>
                        <textarea name="tindak_lanjut" id="tindak_lanjut" rows="3"><?php echo htmlspecialchars($data['tindak_lanjut']); ?></textarea>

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