<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru'], '../../login.php');

// Fetch Class Statistics
$query = "SELECT k.nama_kelas, k.kapasitas,
          COUNT(s.id) as total_siswa,
          SUM(CASE WHEN s.jenis_kelamin = 'L' THEN 1 ELSE 0 END) as total_laki,
          SUM(CASE WHEN s.jenis_kelamin = 'P' THEN 1 ELSE 0 END) as total_perempuan
          FROM kelas k 
          LEFT JOIN siswa s ON k.id = s.kelas_id AND s.status = 'aktif'
          GROUP BY k.id
          ORDER BY k.nama_kelas ASC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Kelas - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-chart-pie"></i> Statistik Kelas</h1>
                <div class="user-info">
                    <button onclick="exportToExcel('#reportTable', 'Statistik_Kelas')" class="print-btn" style="background: #27ae60; margin-right: 5px;"><i class="fas fa-file-excel"></i> Excel</button>
                    <button onclick="window.print()" class="print-btn" style="background: #34495e;"><i class="fas fa-print"></i> Cetak / PDF</button>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>STATISTIK KELAS</h1>
                    <p>Komposisi Siswa dan Utilitas Kapasitas per Kelas</p>
                </header>

                <div class="table-container">
                    <table id="reportTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kelas</th>
                                <th style="text-align: center;">Kapasitas</th>
                                <th style="text-align: center;">Laki-laki (L)</th>
                                <th style="text-align: center;">Perempuan (P)</th>
                                <th style="text-align: center;">Total Siswa</th>
                                <th style="text-align: center;">Utilitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php $no = 1;
                                while ($row = $result->fetch_assoc()):
                                    $percent = ($row['kapasitas'] > 0) ? round(($row['total_siswa'] / $row['kapasitas']) * 100) : 0;
                                    $bar_color = ($percent >= 100) ? '#e74c3c' : (($percent >= 80) ? '#f1c40f' : '#2ecc71');
                                ?>
                                    <tr>
                                        <td style="width: 50px; text-align: center;"><?php echo $no++; ?></td>
                                        <td><strong><?php echo $row['nama_kelas']; ?></strong></td>
                                        <td style="text-align: center;"><?php echo $row['kapasitas']; ?></td>
                                        <td style="text-align: center; color: #3498db;"><?php echo $row['total_laki']; ?></td>
                                        <td style="text-align: center; color: #e91e63;"><?php echo $row['total_perempuan']; ?></td>
                                        <td style="text-align: center; font-weight: bold;"><?php echo $row['total_siswa']; ?></td>
                                        <td style="width: 200px;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <div style="flex: 1; background: #eee; height: 10px; border-radius: 5px; overflow: hidden;">
                                                    <div style="width: <?php echo $percent; ?>%; height: 100%; background: <?php echo $bar_color; ?>;"></div>
                                                </div>
                                                <span style="font-size: 0.9em;"><?php echo $percent; ?>%</span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center;">Belum ada data kelas.</td>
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