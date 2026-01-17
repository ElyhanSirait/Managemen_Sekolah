<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT k.*, u.nama_lengkap as wali_kelas, ta.tahun_ajaran 
            FROM kelas k
            LEFT JOIN users u ON k.wali_kelas_id = u.id
            LEFT JOIN tahun_ajaran ta ON k.tahun_ajaran_id = ta.id
            WHERE k.nama_kelas LIKE '%$search%' 
            OR k.jurusan LIKE '%$search%' 
            OR k.tingkat LIKE '%$search%' 
            OR ta.tahun_ajaran LIKE '%$search%' 
            OR u.nama_lengkap LIKE '%$search%'
            ORDER BY k.id DESC";
} else {
    $sql = "SELECT k.*, u.nama_lengkap as wali_kelas, ta.tahun_ajaran 
            FROM kelas k 
            LEFT JOIN users u ON k.wali_kelas_id = u.id 
            LEFT JOIN tahun_ajaran ta ON k.tahun_ajaran_id = ta.id 
            ORDER BY k.id DESC";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kelas - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'kelas';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-chalkboard"></i> Manajemen Kelas</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>MANAGEMEN KELAS</h1>
                    <p>Daftar Rombongan Belajar</p>
                </header>

                <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2>Daftar Kelas</h2>
                    <div>
                        <button onclick="exportToExcel('#reportTable', 'data_kelas')" class="print-btn" style="background: #27ae60; margin-right: 10px;"><i class="fas fa-file-excel"></i> Excel</button>
                        <button onclick="window.print()" class="print-btn" style="background: #34495e; margin-right: 10px;"><i class="fas fa-print"></i> Cetak</button>
                        <a href="tambah.php" class="btn-add"><button><i class="fas fa-plus"></i> Tambah Kelas</button></a>
                    </div>
                </div>

                <div class="search-box no-print" style="margin-bottom: 1rem;">
                    <form action="" method="GET" style="display: flex; gap: 0.5rem;">
                        <input type="text" name="search" placeholder="Cari Kode, Nama, Jurusan..." value="<?php echo htmlspecialchars($search); ?>" style="padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd; width: 300px;">
                        <button type="submit" style="padding: 0.5rem 1rem;"><i class="fas fa-search"></i> Cari</button>
                        <?php if ($search): ?>
                            <a href="index.php"><button type="button" style="background: #6c757d; padding: 0.5rem 1rem;">Reset</button></a>
                        <?php endif; ?>
                    </form>
                </div>

                <table id="reportTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kelas</th>
                            <th>Wali Kelas</th>
                            <th>Kapasitas</th>
                            <th>Status</th>
                            <th class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $no = 1;
                            while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><strong><?php echo $no++; ?></strong></td>
                                    <td>
                                        <?php echo $row['nama_kelas']; ?><br>
                                        <small><?php echo $row['tingkat']; ?> - <?php echo $row['jurusan']; ?> (<?php echo $row['tahun_ajaran']; ?>)</small>
                                    </td>
                                    <td><?php echo $row['wali_kelas'] ?? '-'; ?></td>
                                    <td><?php echo $row['kapasitas']; ?> Siswa</td>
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