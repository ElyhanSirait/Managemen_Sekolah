<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin'], '../../login.php');

// Fetch Teacher Performance Metrics
$query = "SELECT u.id, u.nama_lengkap, u.email,
          COUNT(jk.id) as total_jam_mengajar,
          COUNT(DISTINCT jk.kelas_id) as total_kelas,
          COUNT(DISTINCT jk.mapel_id) as total_mapel
          FROM users u 
          LEFT JOIN jadwal_kelas jk ON u.id = jk.guru_id AND jk.status = 'aktif'
          WHERE u.role = 'guru'
          GROUP BY u.id
          ORDER BY total_jam_mengajar DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kinerja Guru - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-chalkboard-teacher"></i> Laporan Kinerja Guru</h1>
                <div class="user-info">
                    <button onclick="exportToExcel('#reportTable', 'Kinerja_Guru')" class="print-btn" style="background: #27ae60; margin-right: 5px;"><i class="fas fa-file-excel"></i> Excel</button>
                    <button onclick="window.print()" class="print-btn" style="background: #34495e;"><i class="fas fa-print"></i> Cetak / PDF</button>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>ANALISIS BEBAN MENGAJAR</h1>
                    <p>Total Jam, Kelas, dan Mata Pelajaran per Guru</p>
                </header>

                <div class="report-form-container no-print">
                    <p><i class="fas fa-info-circle"></i> Laporan ini menghitung total jam pelajaran (sesi) yang diajarkan oleh setiap guru dalam satu minggu, serta jumlah kelas dan mata pelajaran unik yang diampu.</p>
                </div>

                <div class="table-container">
                    <table id="reportTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Guru</th>
                                <th>Email</th>
                                <th style="text-align: center;">Total Jam Mengajar</th>
                                <th style="text-align: center;">Jumlah Kelas</th>
                                <th style="text-align: center;">Mapel Diampu</th>
                                <th style="text-align: center;">Status Beban</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php $no = 1;
                                while ($row = $result->fetch_assoc()):
                                    $beban = $row['total_jam_mengajar'];
                                    $status_color = '#2ecc71'; // Normal
                                    $status_text = 'Normal';

                                    if ($beban == 0) {
                                        $status_color = '#95a5a6';
                                        $status_text = 'Tidak Ada';
                                    } elseif ($beban > 24) {
                                        $status_color = '#e74c3c';
                                        $status_text = 'Overload';
                                    } elseif ($beban < 12) {
                                        $status_color = '#f1c40f';
                                        $status_text = 'Ringan';
                                    }
                                ?>
                                    <tr>
                                        <td style="width: 50px; text-align: center;"><?php echo $no++; ?></td>
                                        <td>
                                            <strong><?php echo $row['nama_lengkap']; ?></strong>
                                        </td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td style="text-align: center; font-size: 1.1em; font-weight: bold;"><?php echo $row['total_jam_mengajar']; ?></td>
                                        <td style="text-align: center;"><?php echo $row['total_kelas']; ?></td>
                                        <td style="text-align: center;"><?php echo $row['total_mapel']; ?></td>
                                        <td style="text-align: center;">
                                            <span class="status-badge" style="background-color: <?php echo $status_color; ?>; color: white;">
                                                <?php echo $status_text; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center;">Belum ada data guru.</td>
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