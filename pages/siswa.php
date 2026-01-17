<?php
include '../includes/db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $nama = $_POST['nama'];
        $kelas_id = $_POST['kelas_id'];
        $tanggal_lahir = $_POST['tanggal_lahir'];
        $alamat = $_POST['alamat'];
        $email = $_POST['email'];
        $telepon = $_POST['telepon'];

        $stmt = $conn->prepare("INSERT INTO siswa (nama, kelas_id, tanggal_lahir, alamat, email, telepon) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sissss", $nama, $kelas_id, $tanggal_lahir, $alamat, $email, $telepon);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        $kelas_id = $_POST['kelas_id'];
        $tanggal_lahir = $_POST['tanggal_lahir'];
        $alamat = $_POST['alamat'];
        $email = $_POST['email'];
        $telepon = $_POST['telepon'];

        $stmt = $conn->prepare("UPDATE siswa SET nama=?, kelas_id=?, tanggal_lahir=?, alamat=?, email=?, telepon=? WHERE id=?");
        $stmt->bind_param("sissssi", $nama, $kelas_id, $tanggal_lahir, $alamat, $email, $telepon, $id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM siswa WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Get all students
$result = $conn->query("SELECT s.*, k.nama_kelas FROM siswa s LEFT JOIN kelas k ON s.kelas_id = k.id");

// Get classes for dropdown
$classes = $conn->query("SELECT * FROM kelas");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Siswa - Manajemen Sekolah</title>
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
                <li class="active"><a href="siswa.php"><i class="fas fa-user-graduate"></i> Manajemen Siswa</a></li>
                <li><a href="kelas.php"><i class="fas fa-chalkboard"></i> Manajemen Kelas</a></li>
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
                <h1><i class="fas fa-user-graduate"></i> Manajemen Siswa</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin</span>
                </div>
            </header>

            <div class="dashboard-content">
                <h2>Manajemen Siswa</h2>

                <form method="POST" class="form">
                    <h3>Tambah/Edit Siswa</h3>
                    <input type="hidden" name="id" id="id">
                    <label for="nama">Nama:</label>
                    <input type="text" name="nama" id="nama" required>
                    <label for="kelas_id">Kelas:</label>
                    <select name="kelas_id" id="kelas_id">
                        <option value="">Pilih Kelas</option>
                        <?php while ($class = $classes->fetch_assoc()): ?>
                            <option value="<?php echo $class['id']; ?>"><?php echo $class['nama_kelas']; ?></option>
                        <?php endwhile; ?>
                    </select>
                    <label for="tanggal_lahir">Tanggal Lahir:</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir">
                    <label for="alamat">Alamat:</label>
                    <textarea name="alamat" id="alamat"></textarea>
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email">
                    <label for="telepon">Telepon:</label>
                    <input type="text" name="telepon" id="telepon">
                    <button type="submit" name="add">Tambah</button>
                    <button type="submit" name="edit">Edit</button>
                </form>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Tanggal Lahir</th>
                            <th>Alamat</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['nama']; ?></td>
                                <td><?php echo $row['nama_kelas']; ?></td>
                                <td><?php echo $row['tanggal_lahir']; ?></td>
                                <td><?php echo $row['alamat']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['telepon']; ?></td>
                                <td>
                                    <button onclick="editStudent(<?php echo $row['id']; ?>, '<?php echo $row['nama']; ?>', '<?php echo $row['kelas_id']; ?>', '<?php echo $row['tanggal_lahir']; ?>', '<?php echo $row['alamat']; ?>', '<?php echo $row['email']; ?>', '<?php echo $row['telepon']; ?>')">Edit</button>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="delete" onclick="return confirm('Apakah Anda yakin ingin menghapus siswa ini?')">Hapus</button>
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
        function editStudent(id, nama, kelas_id, tanggal_lahir, alamat, email, telepon) {
            document.getElementById('id').value = id;
            document.getElementById('nama').value = nama;
            document.getElementById('kelas_id').value = kelas_id;
            document.getElementById('tanggal_lahir').value = tanggal_lahir;
            document.getElementById('alamat').value = alamat;
            document.getElementById('email').value = email;
            document.getElementById('telepon').value = telepon;
        }
    </script>
</body>

</html>