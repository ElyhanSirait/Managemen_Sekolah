<?php
include '../includes/db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $kelas_id = $_POST['kelas_id'];
        $mata_pelajaran_id = $_POST['mata_pelajaran_id'];
        $guru_id = $_POST['guru_id'];
        $jam_pelajaran_id = $_POST['jam_pelajaran_id'];

        $stmt = $conn->prepare("INSERT INTO jadwal_kelas (kelas_id, mata_pelajaran_id, guru_id, jam_pelajaran_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiii", $kelas_id, $mata_pelajaran_id, $guru_id, $jam_pelajaran_id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $kelas_id = $_POST['kelas_id'];
        $mata_pelajaran_id = $_POST['mata_pelajaran_id'];
        $guru_id = $_POST['guru_id'];
        $jam_pelajaran_id = $_POST['jam_pelajaran_id'];

        $stmt = $conn->prepare("UPDATE jadwal_kelas SET kelas_id=?, mata_pelajaran_id=?, guru_id=?, jam_pelajaran_id=? WHERE id=?");
        $stmt->bind_param("iiiii", $kelas_id, $mata_pelajaran_id, $guru_id, $jam_pelajaran_id, $id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM jadwal_kelas WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Get all class schedules
$result = $conn->query("SELECT jk.*, k.nama_kelas, mp.nama_pelajaran, g.nama as nama_guru, jp.hari, jp.jam_mulai, jp.jam_selesai FROM jadwal_kelas jk LEFT JOIN kelas k ON jk.kelas_id = k.id LEFT JOIN mata_pelajaran mp ON jk.mata_pelajaran_id = mp.id LEFT JOIN guru g ON jk.guru_id = g.id LEFT JOIN jam_pelajaran jp ON jk.jam_pelajaran_id = jp.id");

// Get dropdown data
$classes = $conn->query("SELECT * FROM kelas");
$subjects = $conn->query("SELECT * FROM mata_pelajaran");
$teachers = $conn->query("SELECT * FROM guru");
$lesson_times = $conn->query("SELECT * FROM jam_pelajaran");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kelas - Manajemen Sekolah</title>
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
        <h2>Jadwal Kelas</h2>

        <form method="POST" class="form">
            <h3>Tambah/Edit Jadwal Kelas</h3>
            <input type="hidden" name="id" id="id">
            <label for="kelas_id">Kelas:</label>
            <select name="kelas_id" id="kelas_id" required>
                <option value="">Pilih Kelas</option>
                <?php while ($class = $classes->fetch_assoc()): ?>
                    <option value="<?php echo $class['id']; ?>"><?php echo $class['nama_kelas']; ?></option>
                <?php endwhile; ?>
            </select>
            <label for="mata_pelajaran_id">Mata Pelajaran:</label>
            <select name="mata_pelajaran_id" id="mata_pelajaran_id" required>
                <option value="">Pilih Mata Pelajaran</option>
                <?php while ($subject = $subjects->fetch_assoc()): ?>
                    <option value="<?php echo $subject['id']; ?>"><?php echo $subject['nama_pelajaran']; ?></option>
                <?php endwhile; ?>
            </select>
            <label for="guru_id">Guru:</label>
            <select name="guru_id" id="guru_id" required>
                <option value="">Pilih Guru</option>
                <?php while ($teacher = $teachers->fetch_assoc()): ?>
                    <option value="<?php echo $teacher['id']; ?>"><?php echo $teacher['nama']; ?></option>
                <?php endwhile; ?>
            </select>
            <label for="jam_pelajaran_id">Jam Pelajaran:</label>
            <select name="jam_pelajaran_id" id="jam_pelajaran_id" required>
                <option value="">Pilih Jam Pelajaran</option>
                <?php while ($time = $lesson_times->fetch_assoc()): ?>
                    <option value="<?php echo $time['id']; ?>"><?php echo $time['hari'] . ' ' . $time['jam_mulai'] . '-' . $time['jam_selesai']; ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" name="add">Tambah</button>
            <button type="submit" name="edit">Edit</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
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
                        <td><?php echo $row['nama_kelas']; ?></td>
                        <td><?php echo $row['nama_pelajaran']; ?></td>
                        <td><?php echo $row['nama_guru']; ?></td>
                        <td><?php echo $row['hari']; ?></td>
                        <td><?php echo $row['jam_mulai']; ?></td>
                        <td><?php echo $row['jam_selesai']; ?></td>
                        <td>
                            <button onclick="editSchedule(<?php echo $row['id']; ?>, '<?php echo $row['kelas_id']; ?>', '<?php echo $row['mata_pelajaran_id']; ?>', '<?php echo $row['guru_id']; ?>', '<?php echo $row['jam_pelajaran_id']; ?>')">Edit</button>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="delete" onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">Hapus</button>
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
        function editSchedule(id, kelas_id, mata_pelajaran_id, guru_id, jam_pelajaran_id) {
            document.getElementById('id').value = id;
            document.getElementById('kelas_id').value = kelas_id;
            document.getElementById('mata_pelajaran_id').value = mata_pelajaran_id;
            document.getElementById('guru_id').value = guru_id;
            document.getElementById('jam_pelajaran_id').value = jam_pelajaran_id;
        }
    </script>
</body>

</html>