<?php
include '../includes/db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $nama = $_POST['nama'];
        $mata_pelajaran_id = $_POST['mata_pelajaran_id'];
        $email = $_POST['email'];
        $telepon = $_POST['telepon'];

        $stmt = $conn->prepare("INSERT INTO guru (nama, mata_pelajaran_id, email, telepon) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siss", $nama, $mata_pelajaran_id, $email, $telepon);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        $mata_pelajaran_id = $_POST['mata_pelajaran_id'];
        $email = $_POST['email'];
        $telepon = $_POST['telepon'];

        $stmt = $conn->prepare("UPDATE guru SET nama=?, mata_pelajaran_id=?, email=?, telepon=? WHERE id=?");
        $stmt->bind_param("sisss", $nama, $mata_pelajaran_id, $email, $telepon, $id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM guru WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Get all teachers
$result = $conn->query("SELECT g.*, mp.nama_pelajaran FROM guru g LEFT JOIN mata_pelajaran mp ON g.mata_pelajaran_id = mp.id");

// Get subjects for dropdown
$subjects = $conn->query("SELECT * FROM mata_pelajaran");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Guru - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <h1>Sistem Manajemen Sekolah</h1>
        <nav>
            <ul>
                <li><a href="../index.php">Dashboard</a></li>
                <li><a href="siswa.php">Manajemen Siswa</a></li>
                <li><a href="kelas.php">Manajemen Kelas</a></li>
                <li><a href="mata_pelajaran.php">Manajemen Mata Pelajaran</a></li>
                <li><a href="guru.php">Manajemen Guru</a></li>
                <li><a href="jam_pelajaran.php">Pengaturan Jam Pelajaran</a></li>
                <li><a href="jadwal_kelas.php">Jadwal Kelas</a></li>
                <li><a href="poin.php">Poin Prestasi & Pelanggaran</a></li>
                <li><a href="../laporan.php">Laporan</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Manajemen Guru</h2>

        <form method="POST" class="form">
            <h3>Tambah/Edit Guru</h3>
            <input type="hidden" name="id" id="id">
            <label for="nama">Nama:</label>
            <input type="text" name="nama" id="nama" required>
            <label for="mata_pelajaran_id">Mata Pelajaran:</label>
            <select name="mata_pelajaran_id" id="mata_pelajaran_id">
                <option value="">Pilih Mata Pelajaran</option>
                <?php while ($subject = $subjects->fetch_assoc()): ?>
                    <option value="<?php echo $subject['id']; ?>"><?php echo $subject['nama_pelajaran']; ?></option>
                <?php endwhile; ?>
            </select>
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
                    <th>Mata Pelajaran</th>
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
                        <td><?php echo $row['nama_pelajaran']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['telepon']; ?></td>
                        <td>
                            <button onclick="editTeacher(<?php echo $row['id']; ?>, '<?php echo $row['nama']; ?>', '<?php echo $row['mata_pelajaran_id']; ?>', '<?php echo $row['email']; ?>', '<?php echo $row['telepon']; ?>')">Edit</button>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="delete" onclick="return confirm('Apakah Anda yakin ingin menghapus guru ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <p>&copy; 2023 Sistem Manajemen Sekolah</p>
    </footer>

    <script>
        function editTeacher(id, nama, mata_pelajaran_id, email, telepon) {
            document.getElementById('id').value = id;
            document.getElementById('nama').value = nama;
            document.getElementById('mata_pelajaran_id').value = mata_pelajaran_id;
            document.getElementById('email').value = email;
            document.getElementById('telepon').value = telepon;
        }
    </script>
</body>

</html>