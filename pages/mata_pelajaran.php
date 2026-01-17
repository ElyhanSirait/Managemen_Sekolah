<?php
include '../includes/db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $nama_pelajaran = $_POST['nama_pelajaran'];
        $deskripsi = $_POST['deskripsi'];

        $stmt = $conn->prepare("INSERT INTO mata_pelajaran (nama_pelajaran, deskripsi) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama_pelajaran, $deskripsi);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $nama_pelajaran = $_POST['nama_pelajaran'];
        $deskripsi = $_POST['deskripsi'];

        $stmt = $conn->prepare("UPDATE mata_pelajaran SET nama_pelajaran=?, deskripsi=? WHERE id=?");
        $stmt->bind_param("ssi", $nama_pelajaran, $deskripsi, $id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM mata_pelajaran WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Get all subjects
$result = $conn->query("SELECT * FROM mata_pelajaran");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Mata Pelajaran - Manajemen Sekolah</title>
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
                <li><a href="kelas.php"><i class="fas fa-chalkboard"></i> Manajemen Kelas</a></li>
                <li class="active"><a href="mata_pelajaran.php"><i class="fas fa-book"></i> Manajemen Mata Pelajaran</a></li>
                <li><a href="guru.php"><i class="fas fa-user-tie"></i> Manajemen Guru</a></li>
                <li><a href="jam_pelajaran.php"><i class="fas fa-clock"></i> Pengaturan Jam Pelajaran</a></li>
                <li><a href="jadwal_kelas.php"><i class="fas fa-calendar-alt"></i> Jadwal Kelas</a></li>
                <li><a href="poin.php"><i class="fas fa-trophy"></i> Poin Prestasi & Pelanggaran</a></li>
                <li><a href="../laporan.php"><i class="fas fa-chart-bar"></i> Laporan</a></li>
            </ul>
        </nav>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-book"></i> Manajemen Mata Pelajaran</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin</span>
                </div>
            </header>

            <div class="dashboard-content">
                <h2>Manajemen Mata Pelajaran</h2>

                <form method="POST" class="form">
                    <h3>Tambah/Edit Mata Pelajaran</h3>
                    <input type="hidden" name="id" id="id">
                    <label for="nama_pelajaran">Nama Pelajaran:</label>
                    <input type="text" name="nama_pelajaran" id="nama_pelajaran" required>
                    <label for="deskripsi">Deskripsi:</label>
                    <textarea name="deskripsi" id="deskripsi"></textarea>
                    <button type="submit" name="add">Tambah</button>
                    <button type="submit" name="edit">Edit</button>
                </form>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Pelajaran</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['nama_pelajaran']; ?></td>
                                <td><?php echo $row['deskripsi']; ?></td>
                                <td>
                                    <button onclick="editSubject(<?php echo $row['id']; ?>, '<?php echo $row['nama_pelajaran']; ?>', '<?php echo $row['deskripsi']; ?>')">Edit</button>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="delete" onclick="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?')">Hapus</button>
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
        function editSubject(id, nama_pelajaran, deskripsi) {
            document.getElementById('id').value = id;
            document.getElementById('nama_pelajaran').value = nama_pelajaran;
            document.getElementById('deskripsi').value = deskripsi;
        }
    </script>
</body>

</html>