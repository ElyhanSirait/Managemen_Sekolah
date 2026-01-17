<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

if (isset($_POST['edit'])) {
    $hari = $_POST['hari'];
    $sesi = $_POST['sesi'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];

    $stmt = $conn->prepare("UPDATE jam_pelajaran SET hari=?, sesi=?, jam_mulai=?, jam_selesai=?, status=?, keterangan=? WHERE id=?");
    $stmt->bind_param("ssssssi", $hari, $sesi, $jam_mulai, $jam_selesai, $status, $keterangan, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengupdate data: " . $stmt->error;
    }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM jam_pelajaran WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$lesson_time = $stmt->get_result()->fetch_assoc();

if (!$lesson_time) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jam Pelajaran - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-clock"></i> Edit Jam Pelajaran</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3>Edit Data Jam Pelajaran</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="hari">Hari:</label>
                                <select name="hari" id="hari" required>
                                    <?php $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']; ?>
                                    <?php foreach ($days as $day): ?>
                                        <option value="<?php echo $day; ?>" <?php echo $lesson_time['hari'] == $day ? 'selected' : ''; ?>><?php echo $day; ?></option>
                                    <?php endforeach; ?>
                                </select>

                                <label for="sesi">Sesi (Contoh: 1, 2, Istirahat):</label>
                                <input type="text" name="sesi" id="sesi" value="<?php echo htmlspecialchars($lesson_time['sesi']); ?>" required>

                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                    <div>
                                        <label for="jam_mulai">Jam Mulai:</label>
                                        <input type="time" name="jam_mulai" id="jam_mulai" value="<?php echo $lesson_time['jam_mulai']; ?>" required>
                                    </div>
                                    <div>
                                        <label for="jam_selesai">Jam Selesai:</label>
                                        <input type="time" name="jam_selesai" id="jam_selesai" value="<?php echo $lesson_time['jam_selesai']; ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label for="status">Status:</label>
                                <select name="status" id="status" required>
                                    <option value="aktif" <?php echo ($lesson_time['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="nonaktif" <?php echo ($lesson_time['status'] == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                                </select>

                                <label for="keterangan">Keterangan:</label>
                                <textarea name="keterangan" id="keterangan" rows="4" placeholder="Optional"><?php echo htmlspecialchars($lesson_time['keterangan']); ?></textarea>
                            </div>
                        </div>

                        <div class="form-actions" style="margin-top: 1rem;">
                            <button type="submit" name="edit" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">Update Jam Pelajaran</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>