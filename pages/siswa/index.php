<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    // Join users for basic info, kelas for nama_kelas
    $sql = "SELECT s.*, k.nama_kelas 
            FROM siswa s 
            LEFT JOIN kelas k ON s.kelas_id = k.id 
            WHERE s.nama_lengkap LIKE '%$search%' 
            OR s.email LIKE '%$search%' 
            OR s.nis LIKE '%$search%'
            OR s.nisn LIKE '%$search%'
            OR s.alamat LIKE '%$search%' 
            OR k.nama_kelas LIKE '%$search%' 
            ORDER BY s.id DESC";
} else {
    $sql = "SELECT s.*, k.nama_kelas FROM siswa s LEFT JOIN kelas k ON s.kelas_id = k.id ORDER BY s.id DESC";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Siswa - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-user-graduate"></i> Manajemen Siswa</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>MANAGEMEN SISWA</h1>
                    <p>Daftar Seluruh Siswa Terdaftar</p>
                </header>

                <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2>Daftar Siswa</h2>
                    <div>
                        <button onclick="exportToExcel('#reportTable', 'data_siswa')" class="print-btn" style="background: #27ae60; margin-right: 10px;"><i class="fas fa-file-excel"></i> Excel</button>
                        <button onclick="window.print()" class="print-btn" style="background: #34495e; margin-right: 10px;"><i class="fas fa-print"></i> Cetak</button>
                        <a href="tambah.php" class="btn-add"><button><i class="fas fa-plus"></i> Tambah Siswa</button></a>
                    </div>
                </div>

                <!-- Search Box -->
                <div class="search-box no-print" style="margin-bottom: 1rem;">
                    <form action="" method="GET" style="display: flex; gap: 0.5rem;">
                        <input type="text" name="search" placeholder="Cari Nama, NIS, Kelas..." value="<?php echo htmlspecialchars($search); ?>" style="padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd; width: 300px;">
                        <button type="submit" style="padding: 0.5rem 1rem;"><i class="fas fa-search"></i> Cari</button>
                        <?php if ($search): ?>
                            <a href="index.php"><button type="button" style="background: #6c757d; padding: 0.5rem 1rem;">Reset</button></a>
                        <?php endif; ?>
                    </form>
                </div>

                <table id="reportTable">
                    <thead>
                        <tr>
                            <th>Identitas</th>
                            <th>Nama & Kontak</th>
                            <th>Kelas</th>
                            <th>TTL & JK</th>
                            <th>Status</th>
                            <th class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <small>NIS: <?php echo $row['nis'] ?: '-'; ?></small><br>
                                        <small>NISN: <?php echo $row['nisn'] ?: '-'; ?></small>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong><br>
                                        <small><i class="fas fa-envelope"></i> <?php echo $row['email'] ?: '-'; ?></small><br>
                                        <small><i class="fas fa-phone"></i> <?php echo $row['no_hp'] ?: '-'; ?></small>
                                    </td>
                                    <td><?php echo $row['nama_kelas'] ?? 'Belum ditentukan'; ?></td>
                                    <td>
                                        <small><?php echo htmlspecialchars($row['tempat_lahir'] ?: '-'); ?>, <?php echo $row['tanggal_lahir'] ?: '-'; ?></small><br>
                                        <small>JK: <?php echo $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></small>
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo $row['status'] == 'aktif' ? 'status-active' : 'status-inactive'; ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <td class="no-print">
                                        <a href="edit.php?id=<?php echo $row['id']; ?>"><button name="edit" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); width: auto; padding: 0.3rem 0.8rem;">Edit</button></a>
                                        <button onclick="confirmDelete(<?php echo $row['id']; ?>, 'hapus.php')" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); width: auto; padding: 0.3rem 0.8rem;">Hapus</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">Tidak ada data ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>

</html>