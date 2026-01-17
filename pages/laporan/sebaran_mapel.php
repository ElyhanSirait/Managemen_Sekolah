<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru'], '../../login.php');

// Fetch Subject Distribution
// Maps Subjects to the Classes they are taught in
$query = "SELECT mp.nama_mapel, mp.kode_mapel,
          GROUP_CONCAT(DISTINCT k.nama_kelas ORDER BY k.nama_kelas ASC SEPARATOR ', ') as daftar_kelas,
          COUNT(DISTINCT k.id) as jumlah_kelas
          FROM mata_pelajaran mp 
          LEFT JOIN jadwal_kelas jk ON mp.id = jk.mapel_id 
          LEFT JOIN kelas k ON jk.kelas_id = k.id
          WHERE jk.status = 'aktif'
          GROUP BY mp.id
          ORDER BY mp.nama_mapel ASC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sebaran Mata Pelajaran - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-project-diagram"></i> Sebaran Mata Pelajaran</h1>
                <div class="user-info">
                    <button onclick="exportToExcel('#reportTable', 'Sebaran_Mapel')" class="print-btn" style="background: #27ae60; margin-right: 5px;"><i class="fas fa-file-excel"></i> Excel</button>
                    <button onclick="window.print()" class="print-btn" style="background: #34495e;"><i class="fas fa-print"></i> Cetak / PDF</button>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>SEBARAN KURIKULUM</h1>
                    <p>Daftar Mata Pelajaran dan Distribusi Kelas</p>
                </header>

                <div class="report-form-container no-print">
                    <p><i class="fas fa-info-circle"></i> Laporan ini menunjukkan mata pelajaran apa saja yang sedang diajarkan dan di kelas mana saja pelajaran tersebut aktif (berdasarkan jadwal).</p>
                </div>

                <div class="table-container">
                    <table id="reportTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Mata Pelajaran</th>
                                <th style="text-align: center;">Jml Kelas</th>
                                <th>Diajarkan di Kelas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php $no = 1;
                                while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td style="width: 50px; text-align: center;"><?php echo $no++; ?></td>
                                        <td><code><?php echo $row['kode_mapel']; ?></code></td>
                                        <td><strong><?php echo $row['nama_mapel']; ?></strong></td>
                                        <td style="text-align: center; font-weight: bold;"><?php echo $row['jumlah_kelas']; ?></td>
                                        <td>
                                            <?php if ($row['daftar_kelas']): ?>
                                                <?php
                                                $classes = explode(', ', $row['daftar_kelas']);
                                                foreach ($classes as $c) {
                                                    echo "<span class='status-badge' style='background: #ecf0f1; color: #2c3e50; margin-right: 5px; font-size: 0.85em;'>$c</span>";
                                                }
                                                ?>
                                            <?php else: ?>
                                                <span style="color: #999;">- Tidak ada jadwal -</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">Belum ada data mata pelajaran.</td>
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