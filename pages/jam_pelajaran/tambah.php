<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (isset($_POST['add'])) {
    $hari = $_POST['hari'];
    $sesi = $_POST['sesi'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $keterangan = $_POST['keterangan'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO jam_pelajaran (hari, sesi, jam_mulai, jam_selesai, keterangan, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $hari, $sesi, $jam_mulai, $jam_selesai, $keterangan, $status);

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
    <title>Tambah Jam Pelajaran - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'jam_pelajaran';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-clock"></i> Tambah Jam Pelajaran</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3>Jam Pelajaran Baru</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <label for="hari">Hari:</label>
                        <select name="hari" id="hari" required>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                            <option value="Minggu">Minggu</option>
                        </select>

                        <label for="sesi">Sesi (Contoh: 1, 2, Istirahat):</label>
                        <input type="text" name="sesi" id="sesi" placeholder="1" required>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <label for="jam_mulai">Jam Mulai:</label>
                                <input type="time" name="jam_mulai" id="jam_mulai" required>
                            </div>
                            <div>
                                <label for="jam_selesai">Jam Selesai:</label>
                                <input type="time" name="jam_selesai" id="jam_selesai" required>
                            </div>
                        </div>

                        <label for="status">Status:</label>
                        <select name="status" id="status" required>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>

                        <label for="keterangan">Keterangan:</label>
                        <textarea name="keterangan" id="keterangan" rows="2" placeholder="Optional"></textarea>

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