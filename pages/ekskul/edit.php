<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$ekskul = $conn->query("SELECT * FROM ekstrakurikuler WHERE id = $id")->fetch_assoc();

if (isset($_POST['edit'])) {
    $nama_ekskul = $_POST['nama_ekskul'];
    $pembina_id = $_POST['pembina_id'];
    $jadwal_hari = $_POST['jadwal_hari'];
    $waktu = $_POST['waktu'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE ekstrakurikuler SET nama_ekskul = ?, pembina_id = ?, jadwal_hari = ?, waktu = ?, status = ? WHERE id = ?");
    $stmt->bind_param("sisssi", $nama_ekskul, $pembina_id, $jadwal_hari, $waktu, $status, $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Data ekstrakurikuler berhasil diperbarui!";
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal memperbarui data: " . $conn->error;
    }
}

$teachers = $conn->query("SELECT id, nama_lengkap FROM users WHERE role = 'guru' ORDER BY nama_lengkap ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ekskul - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-edit"></i> Edit Ekstrakurikuler</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3><i class="fas fa-pencil-alt"></i> Update Data Ekstrakurikuler</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="nama_ekskul">Nama Ekstrakurikuler:</label>
                                <input type="text" name="nama_ekskul" id="nama_ekskul" value="<?php echo htmlspecialchars($ekskul['nama_ekskul']); ?>" required>

                                <label for="pembina_id">Pembina (Guru):</label>
                                <select name="pembina_id" id="pembina_id" required>
                                    <option value="">Pilih Guru Pembina</option>
                                    <?php while ($t = $teachers->fetch_assoc()): ?>
                                        <option value="<?php echo $t['id']; ?>" <?php echo $t['id'] == $ekskul['pembina_id'] ? 'selected' : ''; ?>>
                                            <?php echo $t['nama_lengkap']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div>
                                <label for="jadwal_hari">Jadwal Hari:</label>
                                <select name="jadwal_hari" id="jadwal_hari" required>
                                    <option value="Senin" <?php echo $ekskul['jadwal_hari'] == 'Senin' ? 'selected' : ''; ?>>Senin</option>
                                    <option value="Selasa" <?php echo $ekskul['jadwal_hari'] == 'Selasa' ? 'selected' : ''; ?>>Selasa</option>
                                    <option value="Rabu" <?php echo $ekskul['jadwal_hari'] == 'Rabu' ? 'selected' : ''; ?>>Rabu</option>
                                    <option value="Kamis" <?php echo $ekskul['jadwal_hari'] == 'Kamis' ? 'selected' : ''; ?>>Kamis</option>
                                    <option value="Jumat" <?php echo $ekskul['jadwal_hari'] == 'Jumat' ? 'selected' : ''; ?>>Jumat</option>
                                    <option value="Sabtu" <?php echo $ekskul['jadwal_hari'] == 'Sabtu' ? 'selected' : ''; ?>>Sabtu</option>
                                    <option value="Minggu" <?php echo $ekskul['jadwal_hari'] == 'Minggu' ? 'selected' : ''; ?>>Minggu</option>
                                </select>

                                <label for="waktu">Waktu Pelaksanaan:</label>
                                <input type="time" name="waktu" id="waktu" value="<?php echo $ekskul['waktu']; ?>" required>

                                <label for="status">Status:</label>
                                <select name="status" id="status" required>
                                    <option value="aktif" <?php echo $ekskul['status'] == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="nonaktif" <?php echo $ekskul['status'] == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" name="edit" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">Update Ekskul</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>