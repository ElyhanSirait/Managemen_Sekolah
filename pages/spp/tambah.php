<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (isset($_POST['add'])) {
    $siswa_id = $_POST['siswa_id'];
    $semester_id = $_POST['semester_id'];
    $bulan = $_POST['bulan'];
    $jumlah_bayar = $_POST['jumlah_bayar'];
    $tanggal_bayar = !empty($_POST['tanggal_bayar']) ? $_POST['tanggal_bayar'] : NULL;
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];

    $stmt = $conn->prepare("INSERT INTO pembayaran_spp (siswa_id, semester_id, bulan, jumlah_bayar, tanggal_bayar, status, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssss", $siswa_id, $semester_id, $bulan, $jumlah_bayar, $tanggal_bayar, $status, $keterangan);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Pembayaran SPP berhasil dicatat!";
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mencatat pembayaran: " . $conn->error;
    }
}

$students = $conn->query("SELECT id, nama_lengkap, nis FROM siswa WHERE status = 'aktif' ORDER BY nama_lengkap ASC");
$semesters = $conn->query("SELECT id, semester FROM semester WHERE status = 'aktif' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Pembayaran SPP - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'spp';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-money-bill-wave"></i> Input Pembayaran SPP</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3><i class="fas fa-plus-circle"></i> Catat Pembayaran Baru</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="siswa_id">Siswa:</label>
                                <select name="siswa_id" id="siswa_id" required>
                                    <option value="">Pilih Siswa</option>
                                    <?php while ($s = $students->fetch_assoc()): ?>
                                        <option value="<?php echo $s['id']; ?>"><?php echo $s['nama_lengkap']; ?> (<?php echo $s['nis']; ?>)</option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="semester_id">Semester:</label>
                                <select name="semester_id" id="semester_id" required>
                                    <?php while ($sem = $semesters->fetch_assoc()): ?>
                                        <option value="<?php echo $sem['id']; ?>"><?php echo $sem['semester']; ?></option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="bulan">Bulan:</label>
                                <select name="bulan" id="bulan" required>
                                    <option value="">Pilih Bulan</option>
                                    <?php
                                    $months = ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'];
                                    foreach ($months as $m) echo "<option value='$m'>$m</option>";
                                    ?>
                                </select>
                            </div>
                            <div>
                                <label for="jumlah_bayar">Jumlah Bayar (Rp):</label>
                                <input type="number" name="jumlah_bayar" id="jumlah_bayar" value="500000" required>

                                <label for="tanggal_bayar">Tanggal Bayar:</label>
                                <input type="date" name="tanggal_bayar" id="tanggal_bayar">

                                <label for="status">Status Pembayaran:</label>
                                <select name="status" id="status" required>
                                    <option value="Belum Lunas">Belum Lunas</option>
                                    <option value="Lunas">Lunas</option>
                                </select>
                            </div>
                        </div>

                        <label for="keterangan">Keterangan:</label>
                        <textarea name="keterangan" id="keterangan" rows="3"></textarea>

                        <div class="form-actions">
                            <button type="submit" name="add" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">Simpan Pembayaran</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>