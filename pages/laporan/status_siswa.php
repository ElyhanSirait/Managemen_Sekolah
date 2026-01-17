<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru'], '../../login.php');

// Count Students per Status
$status_counts = $conn->query("SELECT status, COUNT(*) as total FROM siswa GROUP BY status");
$stats = [];
$total_all = 0;
while ($row = $status_counts->fetch_assoc()) {
    $stats[$row['status']] = $row['total'];
    $total_all += $row['total'];
}

// Fetch Non-Active Students for Detail List
$non_active = $conn->query("SELECT s.*, k.nama_kelas 
                           FROM siswa s 
                           LEFT JOIN kelas k ON s.kelas_id = k.id 
                           WHERE s.status != 'aktif' 
                           ORDER BY s.updated_at DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Status Siswa - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'laporan';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-user-tag"></i> Laporan Status Siswa</h1>
                <div class="user-info">
                    <button onclick="exportToExcel('#reportTable', 'Status_Siswa')" class="print-btn" style="background: #27ae60; margin-right: 5px;"><i class="fas fa-file-excel"></i> Excel</button>
                    <button onclick="window.print()" class="print-btn" style="background: #34495e;"><i class="fas fa-print"></i> Cetak / PDF</button>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>LIFECYCLE SISWA</h1>
                    <p>Ringkasan Status: Aktif, Lulus, Pindah, Keluar</p>
                </header>

                <div class="dashboard-stats" style="margin-bottom: 2rem;">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #27ae60;">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $stats['aktif'] ?? 0; ?></h3>
                            <p>Aktif</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #2980b9;">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $stats['lulus'] ?? 0; ?></h3>
                            <p>Lulus</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #f39c12;">
                            <i class="fas fa-walking"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $stats['pindah'] ?? 0; ?></h3>
                            <p>Pindah</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #c0392b;">
                            <i class="fas fa-user-times"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $stats['keluar'] ?? 0; ?></h3>
                            <p>Keluar (DO)</p>
                        </div>
                    </div>
                </div>

                <div class="report-form-container">
                    <h3><i class="fas fa-list"></i> Daftar Siswa Non-Aktif</h3>
                </div>

                <div class="table-container">
                    <table id="reportTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NISN</th>
                                <th>Nama Lengkap</th>
                                <th>Kelas Terakhir</th>
                                <th>Status</th>
                                <th>Tgl Perubahan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($non_active->num_rows > 0): ?>
                                <?php $no = 1;
                                while ($row = $non_active->fetch_assoc()): ?>
                                    <tr>
                                        <td style="width: 50px; text-align: center;"><?php echo $no++; ?></td>
                                        <td><?php echo $row['nisn']; ?></td>
                                        <td><strong><?php echo $row['nama_lengkap']; ?></strong></td>
                                        <td><?php echo $row['nama_kelas'] ?? '-'; ?></td>
                                        <td>
                                            <span class="status-badge" style="background-color: #7f8c8d; color: white;">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($row['updated_at'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center;">Tidak ada data siswa non-aktif.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>
</body>

</html>