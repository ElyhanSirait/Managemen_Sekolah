<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru']);

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT e.*, u.nama_lengkap as pembina 
            FROM ekstrakurikuler e 
            LEFT JOIN users u ON e.pembina_id = u.id 
            WHERE e.nama_ekskul LIKE '%$search%' 
            OR u.nama_lengkap LIKE '%$search%' 
            OR e.jadwal_hari LIKE '%$search%' 
            ORDER BY e.id DESC";
} else {
    $sql = "SELECT e.*, u.nama_lengkap as pembina 
            FROM ekstrakurikuler e 
            LEFT JOIN users u ON e.pembina_id = u.id 
            ORDER BY e.id DESC";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Ekstrakurikuler - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'ekskul';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-basketball-ball"></i> Manajemen Ekstrakurikuler</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>DAFTAR EKSTRAKURIKULER</h1>
                    <p>Informasi Ragam Kegiatan Ekstrakurikuler Sekolah</p>
                </header>

                <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2>Data Ekskul</h2>
                    <div>
                        <button onclick="exportToExcel('#reportTable', 'data_ekskul')" class="print-btn" style="background: #27ae60; margin-right: 10px;"><i class="fas fa-file-excel"></i> Excel</button>
                        <button onclick="window.print()" class="print-btn" style="background: #34495e; margin-right: 10px;"><i class="fas fa-print"></i> Cetak</button>
                        <?php if ($_SESSION['role'] == 'admin'): ?>
                            <a href="tambah.php" class="btn-add"><button><i class="fas fa-plus"></i> Tambah Ekskul</button></a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="search-box no-print" style="margin-bottom: 1rem;">
                    <form action="" method="GET" style="display: flex; gap: 0.5rem;">
                        <input type="text" name="search" placeholder="Cari Nama Ekskul atau Pembina..." value="<?php echo htmlspecialchars($search); ?>" style="padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd; width: 300px;">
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
                            <th>Nama Ekstrakurikuler</th>
                            <th>Pembina</th>
                            <th>Jadwal Hari</th>
                            <th>Waktu</th>
                            <th>Status</th>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                                <th class="no-print">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $no = 1;
                            while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><strong><?php echo $no++; ?></strong></td>
                                    <td><strong><?php echo htmlspecialchars($row['nama_ekskul']); ?></strong></td>
                                    <td><?php echo $row['pembina'] ?: '-'; ?></td>
                                    <td><?php echo $row['jadwal_hari'] ?: '-'; ?></td>
                                    <td><?php echo $row['waktu'] ? date('H:i', strtotime($row['waktu'])) : '-'; ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $row['status'] == 'aktif' ? 'status-active' : 'status-inactive'; ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <?php if ($_SESSION['role'] == 'admin'): ?>
                                        <td class="no-print">
                                            <a href="edit.php?id=<?php echo $row['id']; ?>"><button name="edit" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); width: auto; padding: 0.3rem 0.8rem;">Edit</button></a>
                                            <button onclick="confirmDelete(<?php echo $row['id']; ?>, 'hapus.php')" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); width: auto; padding: 0.3rem 0.8rem;">Hapus</button>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?php echo $_SESSION['role'] == 'admin' ? '7' : '6'; ?>" style="text-align: center;">Tidak ada data ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>

</html>