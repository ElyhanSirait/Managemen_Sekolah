<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mapel_id = $_POST['mapel_id'];
    $kelas_id = $_POST['kelas_id'];
    $guru_id = $_POST['guru_id'];
    $hari = $_POST['hari'];
    $sesi = $_POST['sesi'];
    $ruangan = $_POST['ruangan'];
    $status = 'aktif';

    // In a more complex scenario, we might want to check the actual schema to see if tahun_ajaran and semester are also in jadwal_kelas.
    // Based on database_seeding_v3.sql, it seems they are not there, but in schema_v3.sql they were.
    // I will stick to what's in database_seeding_v3.sql which is what was likely seeded.

    $stmt = $conn->prepare("INSERT INTO jadwal_kelas (kelas_id, mapel_id, guru_id, hari, sesi, ruangan, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisiss", $kelas_id, $mapel_id, $guru_id, $hari, $sesi, $ruangan, $status);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menambah data: " . $stmt->error;
    }
    $stmt->close();
}

// Get dropdown data
$classes = $conn->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
$subjects = $conn->query("SELECT id, nama_mapel, kode_mapel FROM mata_pelajaran ORDER BY nama_mapel ASC");
$teachers = $conn->query("SELECT id, nama_lengkap FROM users WHERE role = 'guru' ORDER BY nama_lengkap ASC");
$sessions = $conn->query("SELECT DISTINCT sesi FROM jam_pelajaran ORDER BY sesi ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal Kelas - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'jadwal_kelas';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-calendar-plus"></i> Tambah Jadwal Kelas</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form method="POST" class="form">
                        <h3>Tambah Jadwal Baru</h3>
                        <?php if (isset($error)): ?>
                            <div class="error-message" style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div>
                                <label for="kelas_id">Kelas:</label>
                                <select name="kelas_id" id="kelas_id" required>
                                    <option value="">Pilih Kelas</option>
                                    <?php while ($class = $classes->fetch_assoc()): ?>
                                        <option value="<?php echo $class['id']; ?>"><?php echo $class['nama_kelas']; ?></option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="mapel_id">Mata Pelajaran:</label>
                                <select name="mapel_id" id="mapel_id" required>
                                    <option value="">Pilih Mata Pelajaran</option>
                                    <?php while ($subject = $subjects->fetch_assoc()): ?>
                                        <option value="<?php echo $subject['id']; ?>"><?php echo htmlspecialchars($subject['nama_mapel']); ?> (<?php echo $subject['kode_mapel']; ?>)</option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="guru_id">Guru Pengampu:</label>
                                <select name="guru_id" id="guru_id" required>
                                    <option value="">Pilih Guru</option>
                                    <?php while ($teacher = $teachers->fetch_assoc()): ?>
                                        <option value="<?php echo $teacher['id']; ?>"><?php echo htmlspecialchars($teacher['nama_lengkap']); ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div>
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

                                <label for="sesi">Sesi Jam:</label>
                                <select name="sesi" id="sesi" required>
                                    <?php while ($s = $sessions->fetch_assoc()): ?>
                                        <option value="<?php echo $s['sesi']; ?>"><?php echo $s['sesi']; ?></option>
                                    <?php endwhile; ?>
                                </select>

                                <label for="ruangan">Ruangan:</label>
                                <input type="text" name="ruangan" id="ruangan" placeholder="Contoh: R.101" required>
                            </div>
                        </div>

                        <div class="form-actions" style="margin-top: 1rem;">
                            <button type="submit" name="add">Simpan Jadwal</button>
                            <a href="index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;">Batal</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>