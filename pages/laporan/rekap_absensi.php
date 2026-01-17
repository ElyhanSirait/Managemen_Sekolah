<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru'], '../../login.php');

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

$bulan_list = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
];

// Query Recap
$query = "SELECT k.nama_kelas,
          SUM(CASE WHEN a.status = 'Hadir' THEN 1 ELSE 0 END) as total_hadir,
          SUM(CASE WHEN a.status = 'Sakit' THEN 1 ELSE 0 END) as total_sakit,
          SUM(CASE WHEN a.status = 'Izin' THEN 1 ELSE 0 END) as total_izin,
          SUM(CASE WHEN a.status = 'Alpa' THEN 1 ELSE 0 END) as total_alpa
          FROM kelas k
          LEFT JOIN absensi a ON k.id = a.kelas_id 
            AND MONTH(a.tanggal) = '$bulan' 
            AND YEAR(a.tanggal) = '$tahun'
          GROUP BY k.id
          ORDER BY k.nama_kelas ASC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi Bulanan - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-clipboard-list"></i> Rekap Absensi</h1>
                <div class="user-info">
                    <button onclick="exportToExcel('#reportTable', 'Rekap_Absensi')" class="print-btn" style="background: #27ae60; margin-right: 5px;"><i class="fas fa-file-excel"></i> Excel</button>
                    <button onclick="window.print()" class="print-btn" style="background: #34495e;"><i class="fas fa-print"></i> Cetak / PDF</button>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>REKAP ABSENSI BULANAN</h1>
                    <p>Periode: <?php echo $bulan_list[$bulan] . ' ' . $tahun; ?></p>
                </header>

                <div class="report-form-container no-print">
                    <h3><i class="fas fa-filter"></i> Filter Periode</h3>
                    <form method="GET" action="" class="report-form-grid">
                        <div class="form-group">
                            <label>Bulan</label>
                            <select name="bulan">
                                <?php foreach ($bulan_list as $key => $val): ?>
                                    <option value="<?php echo $key; ?>" <?php echo ($bulan == $key) ? 'selected' : ''; ?>>
                                        <?php echo $val; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tahun</label>
                            <select name="tahun">
                                <?php
                                $current_year = date('Y');
                                for ($i = $current_year; $i >= $current_year - 5; $i--) {
                                    echo "<option value='$i' " . ($tahun == $i ? 'selected' : '') . ">$i</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <button type="submit" style="height: 42px;"><i class="fas fa-sync"></i> Tampilkan</button>
                    </form>
                </div>

                <div class="table-container">
                    <table id="reportTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kelas</th>
                                <th style="text-align: center; color: #2ecc71;">Hadir (H)</th>
                                <th style="text-align: center; color: #f1c40f;">Sakit (S)</th>
                                <th style="text-align: center; color: #3498db;">Izin (I)</th>
                                <th style="text-align: center; color: #e74c3c;">Alpa (A)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php $no = 1;
                                while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td style="width: 50px; text-align: center;"><?php echo $no++; ?></td>
                                        <td><strong><?php echo $row['nama_kelas']; ?></strong></td>
                                        <td style="text-align: center; font-weight: bold;"><?php echo $row['total_hadir']; ?></td>
                                        <td style="text-align: center;"><?php echo $row['total_sakit']; ?></td>
                                        <td style="text-align: center;"><?php echo $row['total_izin']; ?></td>
                                        <td style="text-align: center;"><?php echo $row['total_alpa']; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center;">Belum ada data absensi pada periode ini.</td>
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