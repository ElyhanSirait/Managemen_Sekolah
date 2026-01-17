<?php
include '../includes/db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $nama_kelas = $_POST['nama_kelas'];
        $tingkat = $_POST['tingkat'];
        $tahun_ajaran = $_POST['tahun_ajaran'];

        $stmt = $conn->prepare("INSERT INTO kelas (nama_kelas, tingkat, tahun_ajaran) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama_kelas, $tingkat, $tahun_ajaran);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $nama_kelas = $_POST['nama_kelas'];
        $tingkat = $_POST['tingkat'];
        $tahun_ajaran = $_POST['tahun_ajaran'];

        $stmt = $conn->prepare("UPDATE kelas SET nama_kelas=?, tingkat=?, tahun_ajaran=? WHERE id=?");
        $stmt->bind_param("sssi", $nama_kelas, $tingkat, $tahun_ajaran, $id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM kelas WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Get all classes
$result = $conn->query("SELECT * FROM kelas");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kelas - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-school"></i> Manajemen Sekolah</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="../index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="siswa.php"><i class="fas fa-user-graduate"></i> Manajemen Siswa</a></li>
                <li class="active"><a href="kelas.php"><i class="fas fa-chalkboard"></i> Manajemen Kelas</a></li>
                <li><a href="mata_pelajaran.php"><i class="fas fa-book"></i> Manajemen Mata Pelajaran</a></li>
                <li><a href="guru.php"><i class="fas fa-user-tie"></i> Manajemen Guru</a></li>
                <li><a href="jam_pelajaran.php"><i class="fas fa-clock"></i> Pengaturan Jam Pelajaran</a></li>
                <li><a href="jadwal_kelas.php"><i class="fas fa-calendar-alt"></i> Jadwal Kelas</a></li>
                <li><a href="poin.php"><i class="fas fa-trophy"></i> Poin Prestasi & Pelanggaran</a></li>
                <li><a href="../laporan.php"><i class="fas fa-chart-bar"></i> Laporan</a></li>
            </ul>
        </nav>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-chalkboard"></i> Manajemen Kelas</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin</span>
                </div>
            </header>

            <div class="dashboard-content">
                <h2>Manajemen Kelas</h2>

                <form method="POST" class="form">
                    <h3>Tambah/Edit Kelas</h3>
                    <input type="hidden" name="id" id="id">
                    <label for="nama_kelas">Nama Kelas:</label>
                    <input type="text" name="nama_kelas" id="nama_kelas" required>
                    <label for="tingkat">Tingkat:</label>
                    <input type="text" name="tingkat" id="tingkat" required>
                    <label for="tahun_ajaran">Tahun Ajaran:</label>
                    <input type="text" name="tahun_ajaran" id="tahun_ajaran" required>
                    <button type="submit" name="add">Tambah</button>
                    <button type="submit" name="edit">Edit</button>
                </form>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Kelas</th>
                            <th>Tingkat</th>
                            <th>Tahun Ajaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['nama_kelas']; ?></td>
                                <td><?php echo $row['tingkat']; ?></td>
                                <td><?php echo $row['tahun_ajaran']; ?></td>
                                <td>
                                    <button onclick="editClass(<?php echo $row['id']; ?>, '<?php echo $row['nama_kelas']; ?>', '<?php echo $row['tingkat']; ?>', '<?php echo $row['tahun_ajaran']; ?>')">Edit</button>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="delete" onclick="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        function editClass(id, nama_kelas, tingkat, tahun_ajaran) {
            document.getElementById('id').value = id;
            document.getElementById('nama_kelas').value = nama_kelas;
            document.getElementById('tingkat').value = tingkat;
            document.getElementById('tahun_ajaran').value = tahun_ajaran;
        }
    </script>
</body>

</html>