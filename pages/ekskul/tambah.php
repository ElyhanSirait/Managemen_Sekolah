<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (isset($_POST['add'])) {
    $nama_ekskul = $_POST['nama_ekskul'];
    $pembina_id = $_POST['pembina_id'];
    $jadwal_hari = $_POST['jadwal_hari'];
    $waktu = $_POST['waktu'];

    $stmt = $conn->prepare("INSERT INTO ekstrakurikuler (nama_ekskul, pembina_id, jadwal_hari, waktu) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $nama_ekskul, $pembina_id, $jadwal_hari, $waktu);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Ekstrakurikuler berhasil ditambahkan!";
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menambahkan data: " . $conn->error;
    }
}

$teachers = $conn->query("SELECT id, nama_lengkap FROM users WHERE role = 'guru' ORDER BY nama_lengkap ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ekskul - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'ekskul';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-basketball-ball"></i> Tambah Ekstrakurikuler</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3><i class="fas fa-plus-circle"></i> Data Ekstrakurikuler</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="nama_ekskul">Nama Ekstrakurikuler:</label>
                                <input type="text" name="nama_ekskul" id="nama_ekskul" required>

                                <label for="pembina_id">Pembina (Guru):</label>
                                <select name="pembina_id" id="pembina_id" required>
                                    <option value="">Pilih Guru Pembina</option>
                                    <?php while ($t = $teachers->fetch_assoc()): ?>
                                        <option value="<?php echo $t['id']; ?>"><?php echo $t['nama_lengkap']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div>
                                <label for="jadwal_hari">Jadwal Hari:</label>
                                <select name="jadwal_hari" id="jadwal_hari" required>
                                    <option value="">Pilih Hari</option>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jumat">Jumat</option>
                                    <option value="Sabtu">Sabtu</option>
                                    <option value="Minggu">Minggu</option>
                                </select>

                                <label for="waktu">Waktu Pelaksanaan:</label>
                                <input type="time" name="waktu" id="waktu" required>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" name="add" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">Simpan Ekskul</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>