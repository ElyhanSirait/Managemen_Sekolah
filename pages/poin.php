<?php
include '../includes/db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_prestasi'])) {
        $siswa_id = $_POST['siswa_id'];
        $poin = $_POST['poin'];
        $keterangan = $_POST['keterangan'];
        $tanggal = $_POST['tanggal'];

        $stmt = $conn->prepare("INSERT INTO poin_prestasi (siswa_id, poin, keterangan, tanggal) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $siswa_id, $poin, $keterangan, $tanggal);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['add_pelanggaran'])) {
        $siswa_id = $_POST['siswa_id'];
        $poin = $_POST['poin'];
        $keterangan = $_POST['keterangan'];
        $tanggal = $_POST['tanggal'];

        $stmt = $conn->prepare("INSERT INTO poin_pelanggaran (siswa_id, poin, keterangan, tanggal) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $siswa_id, $poin, $keterangan, $tanggal);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['edit_prestasi'])) {
        $id = $_POST['id'];
        $siswa_id = $_POST['siswa_id'];
        $poin = $_POST['poin'];
        $keterangan = $_POST['keterangan'];
        $tanggal = $_POST['tanggal'];

        $stmt = $conn->prepare("UPDATE poin_prestasi SET siswa_id=?, poin=?, keterangan=?, tanggal=? WHERE id=?");
        $stmt->bind_param("iissi", $siswa_id, $poin, $keterangan, $tanggal, $id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['edit_pelanggaran'])) {
        $id = $_POST['id'];
        $siswa_id = $_POST['siswa_id'];
        $poin = $_POST['poin'];
        $keterangan = $_POST['keterangan'];
        $tanggal = $_POST['tanggal'];

        $stmt = $conn->prepare("UPDATE poin_pelanggaran SET siswa_id=?, poin=?, keterangan=?, tanggal=? WHERE id=?");
        $stmt->bind_param("iissi", $siswa_id, $poin, $keterangan, $tanggal, $id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['delete_prestasi'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM poin_prestasi WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['delete_pelanggaran'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM poin_pelanggaran WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Get all achievement points
$prestasi_result = $conn->query("SELECT pp.*, s.nama as nama_siswa FROM poin_prestasi pp LEFT JOIN siswa s ON pp.siswa_id = s.id");

// Get all violation points
$pelanggaran_result = $conn->query("SELECT pp.*, s.nama as nama_siswa FROM poin_pelanggaran pp LEFT JOIN siswa s ON pp.siswa_id = s.id");

// Get students for dropdown
$students = $conn->query("SELECT * FROM siswa");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poin Prestasi & Pelanggaran - Manajemen Sekolah</title>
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
        <h2>Poin Prestasi & Pelanggaran</h2>

        <div class="poin-section">
            <h3>Poin Prestasi</h3>
            <form method="POST" class="form">
                <input type="hidden" name="id" id="prestasi_id">
                <label for="siswa_id_prestasi">Siswa:</label>
                <select name="siswa_id" id="siswa_id_prestasi" required>
                    <option value="">Pilih Siswa</option>
                    <?php $students->data_seek(0);
                    while ($student = $students->fetch_assoc()): ?>
                        <option value="<?php echo $student['id']; ?>"><?php echo $student['nama']; ?></option>
                    <?php endwhile; ?>
                </select>
                <label for="poin_prestasi">Poin:</label>
                <input type="number" name="poin" id="poin_prestasi" required>
                <label for="keterangan_prestasi">Keterangan:</label>
                <textarea name="keterangan" id="keterangan_prestasi"></textarea>
                <label for="tanggal_prestasi">Tanggal:</label>
                <input type="date" name="tanggal" id="tanggal_prestasi" required>
                <button type="submit" name="add_prestasi">Tambah Prestasi</button>
                <button type="submit" name="edit_prestasi">Edit Prestasi</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Siswa</th>
                        <th>Poin</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $prestasi_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['nama_siswa']; ?></td>
                            <td><?php echo $row['poin']; ?></td>
                            <td><?php echo $row['keterangan']; ?></td>
                            <td><?php echo $row['tanggal']; ?></td>
                            <td>
                                <button onclick="editPrestasi(<?php echo $row['id']; ?>, '<?php echo $row['siswa_id']; ?>', '<?php echo $row['poin']; ?>', '<?php echo $row['keterangan']; ?>', '<?php echo $row['tanggal']; ?>')">Edit</button>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="delete_prestasi" onclick="return confirm('Apakah Anda yakin ingin menghapus poin prestasi ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="poin-section">
            <h3>Poin Pelanggaran</h3>
            <form method="POST" class="form">
                <input type="hidden" name="id" id="pelanggaran_id">
                <label for="siswa_id_pelanggaran">Siswa:</label>
                <select name="siswa_id" id="siswa_id_pelanggaran" required>
                    <option value="">Pilih Siswa</option>
                    <?php $students->data_seek(0);
                    while ($student = $students->fetch_assoc()): ?>
                        <option value="<?php echo $student['id']; ?>"><?php echo $student['nama']; ?></option>
                    <?php endwhile; ?>
                </select>
                <label for="poin_pelanggaran">Poin:</label>
                <input type="number" name="poin" id="poin_pelanggaran" required>
                <label for="keterangan_pelanggaran">Keterangan:</label>
                <textarea name="keterangan" id="keterangan_pelanggaran"></textarea>
                <label for="tanggal_pelanggaran">Tanggal:</label>
                <input type="date" name="tanggal" id="tanggal_pelanggaran" required>
                <button type="submit" name="add_pelanggaran">Tambah Pelanggaran</button>
                <button type="submit" name="edit_pelanggaran">Edit Pelanggaran</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Siswa</th>
                        <th>Poin</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $pelanggaran_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['nama_siswa']; ?></td>
                            <td><?php echo $row['poin']; ?></td>
                            <td><?php echo $row['keterangan']; ?></td>
                            <td><?php echo $row['tanggal']; ?></td>
                            <td>
                                <button onclick="editPelanggaran(<?php echo $row['id']; ?>, '<?php echo $row['siswa_id']; ?>', '<?php echo $row['poin']; ?>', '<?php echo $row['keterangan']; ?>', '<?php echo $row['tanggal']; ?>')">Edit</button>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="delete_pelanggaran" onclick="return confirm('Apakah Anda yakin ingin menghapus poin pelanggaran ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer>
        <p>&copy; 2023 Sistem Manajemen Sekolah</p>
    </footer>

    <script>
        function editPrestasi(id, siswa_id, poin, keterangan, tanggal) {
            document.getElementById('prestasi_id').value = id;
            document.getElementById('siswa_id_prestasi').value = siswa_id;
            document.getElementById('poin_prestasi').value = poin;
            document.getElementById('keterangan_prestasi').value = keterangan;
            document.getElementById('tanggal_prestasi').value = tanggal;
        }

        function editPelanggaran(id, siswa_id, poin, keterangan, tanggal) {
            document.getElementById('pelanggaran_id').value = id;
            document.getElementById('siswa_id_pelanggaran').value = siswa_id;
            document.getElementById('poin_pelanggaran').value = poin;
            document.getElementById('keterangan_pelanggaran').value = keterangan;
            document.getElementById('tanggal_pelanggaran').value = tanggal;
        }
    </script>
</body>

</html>