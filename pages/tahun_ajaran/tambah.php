<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin'], '../../login.php');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tahun_ajaran = $_POST['tahun_ajaran'];
    $status = $_POST['status'];

    // Validation
    if (empty($tahun_ajaran)) {
        $error = "Tahun ajaran harus diisi.";
    } else {
        // If status is active, set all others to inactive
        if ($status == 'aktif') {
            $conn->query("UPDATE tahun_ajaran SET status = 'nonaktif'");
        }

        $stmt = $conn->prepare("INSERT INTO tahun_ajaran (tahun_ajaran, status) VALUES (?, ?)");
        $stmt->bind_param("ss", $tahun_ajaran, $status);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Tahun ajaran berhasil ditambahkan.";
            header("Location: index.php");
            exit();
        } else {
            $error = "Terjadi kesalahan: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tahun Ajaran - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'tahun_ajaran';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-plus"></i> Tambah Tahun Ajaran</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <button type="button" onclick="history.back()" class="btn-back" style="margin-bottom: 1rem; background: #95a5a6; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer;">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </button>

                    <form method="POST" class="form">
                        <h3>Form Tambah Tahun Ajaran</h3>
                        <?php if ($error): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="tahun_ajaran">Tahun Ajaran (Contoh: 2024/2025):</label>
                            <input type="text" name="tahun_ajaran" id="tahun_ajaran" required placeholder="YYYY/YYYY">
                        </div>

                        <div class="form-group">
                            <label for="status">Status:</label>
                            <select name="status" id="status" required>
                                <option value="nonaktif">Nonaktif</option>
                                <option value="aktif">Aktif</option>
                            </select>
                            <small style="color: #666;">Jika memilih 'Aktif', tahun ajaran lain akan otomatis dinonaktifkan.</small>
                        </div>

                        <button type="submit">Simpan</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>