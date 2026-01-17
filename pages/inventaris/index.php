<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM inventaris 
            WHERE nama_barang LIKE '%$search%' 
            OR kode_barang LIKE '%$search%' 
            OR kategori LIKE '%$search%' 
            OR lokasi LIKE '%$search%' 
            ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM inventaris ORDER BY id DESC";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Sekolah - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'inventaris';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-boxes"></i> Inventaris Sekolah</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>REKAPITULASI INVENTARIS</h1>
                    <p>Daftar Sarana dan Prasarana Sekolah</p>
                </header>

                <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2>Data Barang</h2>
                    <div>
                        <button onclick="exportToExcel('#reportTable', 'data_inventaris')" class="print-btn" style="background: #27ae60; margin-right: 10px;"><i class="fas fa-file-excel"></i> Excel</button>
                        <button onclick="window.print()" class="print-btn" style="background: #34495e; margin-right: 10px;"><i class="fas fa-print"></i> Cetak</button>
                        <a href="tambah.php" class="btn-add"><button><i class="fas fa-plus"></i> Tambah Barang</button></a>
                    </div>
                </div>

                <!-- Search Box -->
                <div class="search-box no-print" style="margin-bottom: 1rem;">
                    <form action="" method="GET" style="display: flex; gap: 0.5rem;">
                        <input type="text" name="search" placeholder="Cari Kode, Nama, Kategori..." value="<?php echo htmlspecialchars($search); ?>" style="padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd; width: 300px;">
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
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Kondisi</th>
                            <th>Lokasi</th>
                            <th class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $no = 1;
                            while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><strong><?php echo $no++; ?></strong></td>
                                    <td><code><?php echo htmlspecialchars($row['kode_barang']); ?></code></td>
                                    <td><strong><?php echo htmlspecialchars($row['nama_barang']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                                    <td><?php echo $row['jumlah']; ?></td>
                                    <td>
                                        <span class="status-badge <?php
                                                                    echo $row['kondisi'] == 'Baik' ? 'status-active' : ($row['kondisi'] == 'Rusak Ringan' ? 'status-warning' : 'status-inactive');
                                                                    ?>">
                                            <?php echo $row['kondisi']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                                    <td class="no-print">
                                        <a href="edit.php?id=<?php echo $row['id']; ?>"><button name="edit" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); width: auto; padding: 0.3rem 0.8rem;">Edit</button></a>
                                        <button onclick="confirmDelete(<?php echo $row['id']; ?>, 'hapus.php')" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); width: auto; padding: 0.3rem 0.8rem;">Hapus</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center;">Tidak ada data ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>

</html>