<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

$sql = "SELECT * FROM poin_kategori ORDER BY jenis DESC, nama_kategori ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori Poin - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'poin';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-tags"></i> Manajemen Kategori Poin</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>KATEGORI POIN PRESTASI & PELANGGARAN</h1>
                    <p>Daftar Aturan Poin Sekolah</p>
                </header>

                <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2>Daftar Kategori Poin</h2>
                    <div>
                        <button onclick="exportToExcel('#reportTable', 'kategori_poin')" class="print-btn" style="background: #27ae60; margin-right: 10px;"><i class="fas fa-file-excel"></i> Excel</button>
                        <button onclick="window.print()" class="print-btn" style="background: #34495e; margin-right: 10px;"><i class="fas fa-print"></i> Cetak</button>
                        <a href="tambah.php" class="btn-add"><button><i class="fas fa-plus"></i> Tambah Kategori</button></a>
                        <a href="../poin/index.php" style="text-decoration: none;"><button type="button" style="background: #6c757d;"><i class="fas fa-arrow-left"></i> Kembali ke Poin</button></a>
                    </div>
                </div>

                <table id="reportTable">
                    <thead>
                        <tr>
                            <th>Jenis</th>
                            <th>Nama Kategori</th>
                            <th>Poin Range</th>
                            <th>Status</th>
                            <th class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <span class="badge" style="background: <?php echo $row['jenis'] == 'prestasi' ? '#28a745' : '#dc3545'; ?>; padding: 0.3rem 0.6rem; border-radius: 4px; color: white; font-size: 0.8rem;">
                                            <?php echo ucfirst($row['jenis']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <strong><?php echo $row['nama_kategori']; ?></strong><br>
                                        <small><?php echo $row['deskripsi']; ?></small>
                                    </td>
                                    <td><?php echo $row['poin_min']; ?> - <?php echo $row['poin_max']; ?></td>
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
                                <td colspan="5" style="text-align: center;">Tidak ada data ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>

</html>