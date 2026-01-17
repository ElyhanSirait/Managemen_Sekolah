<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru'], '../../login.php');

// Fetch Top 10 Prestasi
$prestasi_query = "SELECT s.*, k.nama_kelas 
                  FROM siswa s 
                  JOIN kelas k ON s.kelas_id = k.id 
                  WHERE s.total_poin_prestasi > 0 
                  ORDER BY s.total_poin_prestasi DESC, s.nama_lengkap ASC 
                  LIMIT 10";
$prestasi_res = $conn->query($prestasi_query);

// Fetch Top 10 Pelanggaran
$pelanggaran_query = "SELECT s.*, k.nama_kelas 
                     FROM siswa s 
                     JOIN kelas k ON s.kelas_id = k.id 
                     WHERE s.total_poin_pelanggaran > 0 
                     ORDER BY s.total_poin_pelanggaran DESC, s.nama_lengkap ASC 
                     LIMIT 10";
$pelanggaran_res = $conn->query($pelanggaran_query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Ranking - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-trophy"></i> Laporan Ranking Siswa</h1>
                <div class="user-info">
                    <button onclick="exportToExcel('#reportPrestasi', 'Ranking_Prestasi')" class="print-btn" style="background: #27ae60; margin-right: 5px;"><i class="fas fa-file-excel"></i> Excel (Prestasi)</button>
                    <button onclick="exportToExcel('#reportPelanggaran', 'Ranking_Pelanggaran')" class="print-btn" style="background: #27ae60; margin-right: 5px;"><i class="fas fa-file-excel"></i> Excel (Pelanggaran)</button>
                    <button onclick="window.print()" class="print-btn" style="background: #34495e;"><i class="fas fa-print"></i> Cetak / PDF</button>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>TOP 10 PERINGKAT SISWA</h1>
                    <p>Berdasarkan Poin Prestasi & Pelanggaran</p>
                </header>

                <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
                    <!-- Prestasi -->
                    <div style="flex: 1; min-width: 400px;">
                        <h3 style="color: #27ae60; margin-bottom: 1rem;"><i class="fas fa-medal"></i> Top 10 Prestasi</h3>
                        <div class="table-container">
                            <table id="reportPrestasi">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Total Poin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($prestasi_res->num_rows > 0): ?>
                                        <?php $no = 1;
                                        while ($row = $prestasi_res->fetch_assoc()): ?>
                                            <tr>
                                                <td style="width: 50px; text-align: center;"><?php echo $no++; ?></td>
                                                <td><strong><?php echo $row['nama_lengkap']; ?></strong></td>
                                                <td><?php echo $row['nama_kelas']; ?></td>
                                                <td style="text-align: center; font-weight: bold; color: #27ae60;"><?php echo $row['total_poin_prestasi']; ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" style="text-align: center;">Belum ada data prestasi.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pelanggaran -->
                    <div style="flex: 1; min-width: 400px;">
                        <h3 style="color: #c0392b; margin-bottom: 1rem;"><i class="fas fa-exclamation-circle"></i> Top 10 Pelanggaran</h3>
                        <div class="table-container">
                            <table id="reportPelanggaran">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Total Poin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($pelanggaran_res->num_rows > 0): ?>
                                        <?php $no = 1;
                                        while ($row = $pelanggaran_res->fetch_assoc()): ?>
                                            <tr>
                                                <td style="width: 50px; text-align: center;"><?php echo $no++; ?></td>
                                                <td><strong><?php echo $row['nama_lengkap']; ?></strong></td>
                                                <td><?php echo $row['nama_kelas']; ?></td>
                                                <td style="text-align: center; font-weight: bold; color: #c0392b;"><?php echo $row['total_poin_pelanggaran']; ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" style="text-align: center;">Belum ada data pelanggaran.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>

</html>