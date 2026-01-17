<?php
include '../includes/db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $hari = $_POST['hari'];
        $jam_mulai = $_POST['jam_mulai'];
        $jam_selesai = $_POST['jam_selesai'];

        $stmt = $conn->prepare("INSERT INTO jam_pelajaran (hari, jam_mulai, jam_selesai) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $hari, $jam_mulai, $jam_selesai);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $hari = $_POST['hari'];
        $jam_mulai = $_POST['jam_mulai'];
        $jam_selesai = $_POST['jam_selesai'];

        $stmt = $conn->prepare("UPDATE jam_pelajaran SET hari=?, jam_mulai=?, jam_selesai=? WHERE id=?");
        $stmt->bind_param("sssi", $hari, $jam_mulai, $jam_selesai, $id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM jam_pelajaran WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Get all lesson times
$result = $conn->query("SELECT * FROM jam_pelajaran");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Jam Pelajaran - Manajemen Sekolah</title>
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
        <h2>Pengaturan Jam Pelajaran</h2>

        <form method="POST" class="form">
            <h3>Tambah/Edit Jam Pelajaran</h3>
            <input type="hidden" name="id" id="id">
            <label for="hari">Hari:</label>
            <select name="hari" id="hari" required>
                <option value="">Pilih Hari</option>
                <option value="Senin">Senin</option>
                <option value="Selasa">Selasa</option>
                <option value="Rabu">Rabu</option>
                <option value="Kamis">Kamis</option>
                <option value="Jumat">Jumat</option>
                <option value="Sabtu">Sabtu</option>
                <option value="Minggu">Minggu</option>
            </select>
            <label for="jam_mulai">Jam Mulai:</label>
            <input type="time" name="jam_mulai" id="jam_mulai" required>
            <label for="jam_selesai">Jam Selesai:</label>
            <input type="time" name="jam_selesai" id="jam_selesai" required>
            <button type="submit" name="add">Tambah</button>
            <button type="submit" name="edit">Edit</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Hari</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['hari']; ?></td>
                        <td><?php echo $row['jam_mulai']; ?></td>
                        <td><?php echo $row['jam_selesai']; ?></td>
                        <td>
                            <button onclick="editLessonTime(<?php echo $row['id']; ?>, '<?php echo $row['hari']; ?>', '<?php echo $row['jam_mulai']; ?>', '<?php echo $row['jam_selesai']; ?>')">Edit</button>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="delete" onclick="return confirm('Apakah Anda yakin ingin menghapus jam pelajaran ini?')">Hapus</button>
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
        function editLessonTime(id, hari, jam_mulai, jam_selesai) {
            document.getElementById('id').value = id;
            document.getElementById('hari').value = hari;
            document.getElementById('jam_mulai').value = jam_mulai;
            document.getElementById('jam_selesai').value = jam_selesai;
        }
    </script>
</body>

</html>