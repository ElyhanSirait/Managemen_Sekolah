<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin'], '../../login.php');

$id = $_GET['id'] ?? '';
if (!$id) {
    header("Location: index.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM semester WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header("Location: index.php");
    exit();
}

// Fetch Tahun Ajaran list
$tahun_list = $conn->query("SELECT * FROM tahun_ajaran ORDER BY tahun_ajaran DESC");

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tahun_ajaran_id = $_POST['tahun_ajaran_id'];
    $semester = $_POST['semester'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $status = $_POST['status'];

    if (empty($tahun_ajaran_id) || empty($semester) || empty($tanggal_mulai) || empty($tanggal_selesai)) {
        $error = "Semua kolom harus diisi.";
    } else {
        if ($status == 'aktif') {
            $conn->query("UPDATE semester SET status = 'nonaktif'");
        }

        $stmt = $conn->prepare("UPDATE semester SET tahun_ajaran_id=?, semester=?, tanggal_mulai=?, tanggal_selesai=?, status=? WHERE id=?");
        $stmt->bind_param("issssi", $tahun_ajaran_id, $semester, $tanggal_mulai, $tanggal_selesai, $status, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Semester berhasil diperbarui.";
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
    <title>Edit Semester - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'semester';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-edit"></i> Edit Semester</h1>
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
                        <h3>Edit Data Semester</h3>
                        <?php if ($error): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="tahun_ajaran_id">Tahun Ajaran:</label>
                            <select name="tahun_ajaran_id" id="tahun_ajaran_id" required>
                                <option value="">-- Pilih Tahun Ajaran --</option>
                                <?php while ($ta = $tahun_list->fetch_assoc()): ?>
                                    <option value="<?php echo $ta['id']; ?>" <?php echo ($ta['id'] == $data['tahun_ajaran_id']) ? 'selected' : ''; ?>>
                                        <?php echo $ta['tahun_ajaran']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="semester">Semester:</label>
                            <select name="semester" id="semester" required>
                                <option value="Ganjil" <?php echo ($data['semester'] == 'Ganjil') ? 'selected' : ''; ?>>Ganjil</option>
                                <option value="Genap" <?php echo ($data['semester'] == 'Genap') ? 'selected' : ''; ?>>Genap</option>
                            </select>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group">
                                <label for="tanggal_mulai">Tanggal Mulai:</label>
                                <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="<?php echo $data['tanggal_mulai']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="tanggal_selesai">Tanggal Selesai:</label>
                                <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="<?php echo $data['tanggal_selesai']; ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="status">Status:</label>
                            <select name="status" id="status" required>
                                <option value="nonaktif" <?php echo ($data['status'] == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                                <option value="aktif" <?php echo ($data['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                            </select>
                        </div>

                        <button type="submit">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>