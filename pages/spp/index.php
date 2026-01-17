<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

$search = "";
$filter_status = "";

$sql_base = "SELECT p.*, s.nama_lengkap as nama_siswa, sem.semester, t.tahun_ajaran 
             FROM pembayaran_spp p 
             JOIN siswa s ON p.siswa_id = s.id 
             JOIN semester sem ON p.semester_id = sem.id 
             JOIN tahun_ajaran t ON sem.tahun_ajaran_id = t.id";

$conditions = [];
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $conditions[] = "(s.nama_lengkap LIKE '%$search%' OR p.bulan LIKE '%$search%')";
}
if (isset($_GET['status']) && !empty($_GET['status'])) {
    $filter_status = $_GET['status'];
    $conditions[] = "p.status = '$filter_status'";
}

if (!empty($conditions)) {
    $sql = $sql_base . " WHERE " . implode(" AND ", $conditions) . " ORDER BY p.id DESC";
} else {
    $sql = $sql_base . " ORDER BY p.id DESC";
}

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keuangan SPP - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'spp';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-money-bill-wave"></i> Keuangan (SPP)</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>REKAPITULASI PEMBAYARAN SPP</h1>
                    <p>Status Pembayaran Iuran Peserta Didik</p>
                </header>

                <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2>Data Pembayaran</h2>
                    <div>
                        <button onclick="exportToExcel('#reportTable', 'data_spp')" class="print-btn" style="background: #27ae60; margin-right: 10px;"><i class="fas fa-file-excel"></i> Excel</button>
                        <button onclick="window.print()" class="print-btn" style="background: #34495e; margin-right: 10px;"><i class="fas fa-print"></i> Cetak</button>
                        <a href="tambah.php" class="btn-add"><button><i class="fas fa-plus"></i> Input Pembayaran</button></a>
                    </div>
                </div>

                <!-- Search & Filter -->
                <div class="search-box no-print" style="margin-bottom: 1rem; display: flex; gap: 1rem; align-items: center; background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 8px;">
                    <form action="" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <input type="text" name="search" placeholder="Cari Nama Siswa atau Bulan..." value="<?php echo htmlspecialchars($search); ?>" style="padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd; width: 250px;">

                        <select name="status" style="padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd;">
                            <option value="">Semua Status</option>
                            <option value="Lunas" <?php echo $filter_status == 'Lunas' ? 'selected' : ''; ?>>Lunas</option>
                            <option value="Belum Lunas" <?php echo $filter_status == 'Belum Lunas' ? 'selected' : ''; ?>>Belum Lunas</option>
                        </select>

                        <button type="submit" style="padding: 0.5rem 1rem;"><i class="fas fa-filter"></i> Filter</button>
                        <?php if ($search || $filter_status): ?>
                            <a href="index.php"><button type="button" style="background: #6c757d; padding: 0.5rem 1rem;">Reset</button></a>
                        <?php endif; ?>
                    </form>
                </div>

                <table id="reportTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Semester / TA</th>
                            <th>Bulan</th>
                            <th>Jumlah Bayar</th>
                            <th>Tanggal Bayar</th>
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
                                    <td><strong><?php echo htmlspecialchars($row['nama_siswa']); ?></strong></td>
                                    <td>
                                        <small><?php echo $row['semester']; ?> / <?php echo $row['tahun_ajaran']; ?></small>
                                    </td>
                                    <td><?php echo $row['bulan']; ?></td>
                                    <td>Rp <?php echo number_format($row['jumlah_bayar'], 0, ',', '.'); ?></td>
                                    <td><?php echo $row['tanggal_bayar'] ? date('d/m/Y', strtotime($row['tanggal_bayar'])) : '-'; ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $row['status'] == 'Lunas' ? 'status-active' : 'status-inactive'; ?>">
                                            <?php echo $row['status']; ?>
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