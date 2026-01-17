<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (isset($_POST['add'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $kelas_id = $_POST['kelas_id'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $alamat = $_POST['alamat'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $nis = $_POST['nis'];
    $nisn = $_POST['nisn'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    // Start Transaction
    $conn->begin_transaction();

    try {
        // 1. Insert into users
        $stmt_user = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, email, no_hp, role, status) VALUES (?, ?, ?, ?, ?, 'siswa', 'aktif')");
        $stmt_user->bind_param("sssss", $username, $password, $nama, $email, $no_hp);
        $stmt_user->execute();
        $user_id = $conn->insert_id;
        $stmt_user->close();

        // 2. Insert into siswa
        $foto = '';
        if (!empty($_FILES['foto']['name'])) {
            $target_dir = "../../uploads/siswa/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            $foto = time() . "_" . basename($_FILES["foto"]["name"]);
            move_uploaded_file($_FILES["foto"]["tmp_name"], $target_dir . $foto);
        }

        $stmt_siswa = $conn->prepare("INSERT INTO siswa (user_id, nis, nisn, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, no_hp, email, kelas_id, status, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'aktif', ?)");
        $stmt_siswa->bind_param(
            "isssssssssis",
            $user_id,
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
            $foto
        );

        if (!$stmt_siswa->execute()) {
            throw new Exception("Error inserting siswa: " . $stmt_siswa->error);
        }
        $stmt_siswa->close();

        // Commit
        $conn->commit();
        header("Location: index.php");
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Gagal menambah data: " . $e->getMessage();
    }
}

$classes = $conn->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-user-plus"></i> Tambah Siswa</h1>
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
                                <input type="text" name="nama" id="nama" required>

                                <label for="nis">NIS:</label>
                                <input type="text" name="nis" id="nis">

                                <label for="nisn">NISN:</label>
                                <input type="text" name="nisn" id="nisn">

                                <label for="jenis_kelamin">Jenis Kelamin:</label>
                                <select name="jenis_kelamin" id="jenis_kelamin" required>
                                    <option value="">Pilih</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label for="kelas_id">Kelas:</label>
                                <select name="kelas_id" id="kelas_id" required>
                                    <option value="">Pilih Kelas</option>
                                    <?php while ($class = $classes->fetch_assoc()): ?>
                                        <option value="<?php echo $class['id']; ?>"><?php echo $class['nama_kelas']; ?></option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="tempat_lahir">Tempat Lahir:</label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir">

                                <label for="tanggal_lahir">Tanggal Lahir:</label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" required>

                                <label for="foto">Foto Profil:</label>
                                <input type="file" name="foto" id="foto" accept="image/*">
                            </div>
                        </div>

                        <h3><i class="fas fa-map-marker-alt"></i> Kontak & Alamat</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="email">Email:</label>
                                <input type="email" name="email" id="email">

                                <label for="no_hp">No. HP:</label>
                                <input type="text" name="no_hp" id="no_hp">
                            </div>
                            <div>
                                <label for="alamat">Alamat:</label>
                                <textarea name="alamat" id="alamat" rows="2"></textarea>
                            </div>
                        </div>

                        <h3><i class="fas fa-key"></i> Akun Login</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="username">Username:</label>
                                <input type="text" name="username" id="username" required>
                            </div>
                            <div>
                                <label for="password">Password:</label>
                                <input type="password" name="password" id="password" required>
                            </div>
                        </div>

                        <div class="form-actions" style="margin-top: 1rem;">
                            <button type="submit" name="add" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">Simpan Siswa</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>