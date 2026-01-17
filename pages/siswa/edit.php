<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Fetch student data joined with user data
$query = "SELECT s.*, u.username 
          FROM siswa s 
          LEFT JOIN users u ON s.user_id = u.id 
          WHERE s.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if (!$student) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['edit'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $kelas_id = $_POST['kelas_id'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $alamat = $_POST['alamat'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $nis = $_POST['nis'];
    $nisn = $_POST['nisn'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $status = $_POST['status'];

    // Start Transaction
    $conn->begin_transaction();

    try {
        // 1. Update Users Table
        $user_id = $student['user_id'];
        if ($user_id) {
            $password_update = "";
            $u_params = [$username, $nama, $email, $no_hp];
            $u_types = "ssss";

            if (!empty($_POST['password'])) {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $password_update = ", password=?";
                $u_params[] = $password;
                $u_types .= "s";
            }

            $u_params[] = $user_id;
            $u_types .= "i";

            $stmt_u = $conn->prepare("UPDATE users SET username=?, nama_lengkap=?, email=?, no_hp=? $password_update WHERE id=?");
            $stmt_u->bind_param($u_types, ...$u_params);
            $stmt_u->execute();
            $stmt_u->close();
        }

        // 2. Update Siswa Table
        $foto = $student['foto'];
        if (!empty($_FILES['foto']['name'])) {
            $target_dir = "../../uploads/siswa/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            $foto = time() . "_" . basename($_FILES["foto"]["name"]);
            move_uploaded_file($_FILES["foto"]["tmp_name"], $target_dir . $foto);
        }

        $stmt_s = $conn->prepare("UPDATE siswa SET nis=?, nisn=?, nama_lengkap=?, jenis_kelamin=?, tempat_lahir=?, tanggal_lahir=?, alamat=?, no_hp=?, email=?, kelas_id=?, status=?, foto=? WHERE id=?");
        $stmt_s->bind_param(
            "sssssssssssis",
            $nis,
            $nisn,
            $nama,
            $jenis_kelamin,
            $tempat_lahir,
            $tanggal_lahir,
            $alamat,
            $no_hp,
            $email,
            $kelas_id,
            $status,
            $foto,
            $id
        );
        $stmt_s->execute();
        $stmt_s->close();

        $conn->commit();
        header("Location: index.php");
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Gagal mengupdate data: " . $e->getMessage();
    }
}

$classes = $conn->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'siswa';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-user-edit"></i> Edit Siswa</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form" enctype="multipart/form-data">
                        <h3><i class="fas fa-id-card"></i> Identitas Peserta Didik</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="nama">Nama Lengkap:</label>
                                <input type="text" name="nama" id="nama" value="<?php echo htmlspecialchars($student['nama_lengkap']); ?>" required>

                                <label for="nis">NIS:</label>
                                <input type="text" name="nis" id="nis" value="<?php echo htmlspecialchars($student['nis']); ?>">

                                <label for="nisn">NISN:</label>
                                <input type="text" name="nisn" id="nisn" value="<?php echo htmlspecialchars($student['nisn']); ?>">

                                <label for="jenis_kelamin">Jenis Kelamin:</label>
                                <select name="jenis_kelamin" id="jenis_kelamin" required>
                                    <option value="L" <?php echo ($student['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-laki</option>
                                    <option value="P" <?php echo ($student['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label for="kelas_id">Kelas:</label>
                                <select name="kelas_id" id="kelas_id" required>
                                    <?php while ($class = $classes->fetch_assoc()): ?>
                                        <option value="<?php echo $class['id']; ?>" <?php echo ($class['id'] == $student['kelas_id']) ? 'selected' : ''; ?>>
                                            <?php echo $class['nama_kelas']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="tempat_lahir">Tempat Lahir:</label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" value="<?php echo htmlspecialchars($student['tempat_lahir']); ?>">

                                <label for="tanggal_lahir">Tanggal Lahir:</label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="<?php echo $student['tanggal_lahir']; ?>" required>

                                <label for="status">Status:</label>
                                <select name="status" id="status" required>
                                    <option value="aktif" <?php echo ($student['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="lulus" <?php echo ($student['status'] == 'lulus') ? 'selected' : ''; ?>>Lulus</option>
                                    <option value="pindah" <?php echo ($student['status'] == 'pindah') ? 'selected' : ''; ?>>Pindah</option>
                                    <option value="keluar" <?php echo ($student['status'] == 'keluar') ? 'selected' : ''; ?>>Keluar</option>
                                </select>

                                <label for="foto">Foto Profil:</label>
                                <input type="file" name="foto" id="foto" accept="image/*">
                                <?php if ($student['foto']): ?>
                                    <small>File saat ini: <a href="../../uploads/siswa/<?php echo $student['foto']; ?>" target="_blank"><?php echo $student['foto']; ?></a></small>
                                <?php endif; ?>
                            </div>
                        </div>

                        <h3><i class="fas fa-map-marker-alt"></i> Kontak & Alamat</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="email">Email:</label>
                                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($student['email']); ?>">

                                <label for="no_hp">No. HP:</label>
                                <input type="text" name="no_hp" id="no_hp" value="<?php echo htmlspecialchars($student['no_hp']); ?>">
                            </div>
                            <div>
                                <label for="alamat">Alamat:</label>
                                <textarea name="alamat" id="alamat" rows="4"><?php echo htmlspecialchars($student['alamat']); ?></textarea>
                            </div>
                        </div>

                        <h3><i class="fas fa-key"></i> Akun Login</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="username">Username:</label>
                                <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($student['username']); ?>" required>
                            </div>
                            <div>
                                <label for="password">Password (Kosongkan jika tidak ganti):</label>
                                <input type="password" name="password" id="password" placeholder="Isi untuk ganti password">
                            </div>
                        </div>

                        <div class="form-actions" style="margin-top: 1rem;">
                            <button type="submit" name="edit" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">Update Siswa</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>