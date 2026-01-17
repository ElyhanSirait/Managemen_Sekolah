<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin'], '../../login.php');

$id = $_GET['id'] ?? '';
if (!$id) {
    header("Location: index.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM tahun_ajaran WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tahun_ajaran = $_POST['tahun_ajaran'];
    $status = $_POST['status'];

    if (empty($tahun_ajaran)) {
        $error = "Tahun ajaran harus diisi.";
    } else {
        if ($status == 'aktif') {
            $conn->query("UPDATE tahun_ajaran SET status = 'nonaktif'");
        }

        $stmt = $conn->prepare("UPDATE tahun_ajaran SET tahun_ajaran = ?, status = ? WHERE id = ?");
        $stmt->bind_param("ssi", $tahun_ajaran, $status, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Tahun ajaran berhasil diperbarui.";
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
    <title>Edit Tahun Ajaran - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-edit"></i> Edit Tahun Ajaran</h1>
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
                        <h3>Edit Data Tahun Ajaran</h3>
                        <?php if ($error): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="tahun_ajaran">Tahun Ajaran:</label>
                            <input type="text" name="tahun_ajaran" id="tahun_ajaran" value="<?php echo htmlspecialchars($data['tahun_ajaran']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="status">Status:</label>
                            <select name="status" id="status" required>
                                <option value="nonaktif" <?php echo ($data['status'] == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                                <option value="aktif" <?php echo ($data['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                            </select>
                            <small style="color: #666;">Mengaktifkan tahun ajaran ini akan menonaktifkan yang lain.</small>
                        </div>

                        <button type="submit" name="edit">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>