<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru'], '../../login.php');

$kelas_id = $_GET['kelas_id'] ?? '';
$tanggal_mulai = $_GET['tanggal_mulai'] ?? date('Y-m-01');
$tanggal_selesai = $_GET['tanggal_selesai'] ?? date('Y-m-d');

$query = "SELECT a.*, s.nama_lengkap, s.nisn, k.nama_kelas, m.nama_mapel 
          FROM absensi a 
          JOIN siswa s ON a.siswa_id = s.id 
          JOIN kelas k ON s.kelas_id = k.id 
          LEFT JOIN mata_pelajaran m ON a.mapel_id = m.id
          WHERE a.tanggal BETWEEN ? AND ?";

$params = [$tanggal_mulai, $tanggal_selesai];
$types = "ss";

if ($kelas_id) {
    $query .= " AND s.kelas_id = ?";
    $params[] = $kelas_id;
    $types .= "i";
}

$query .= " ORDER BY a.tanggal DESC, s.nama_lengkap ASC";
$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$kelas_list = $conn->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-calendar-check"></i> Laporan Absensi</h1>
                <div class="user-info">
                    <button onclick="exportToExcel('#reportTable', 'Laporan_Absensi')" class="print-btn" style="background: #27ae60; margin-right: 5px;"><i class="fas fa-file-excel"></i> Excel</button>
                    <button onclick="window.print()" class="print-btn" style="background: #34495e;"><i class="fas fa-print"></i> Cetak / PDF</button>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>LAPORAN ABSENSI SISWA</h1>
                    <p>Periode: <?php echo date('d/m/Y', strtotime($tanggal_mulai)); ?> - <?php echo date('d/m/Y', strtotime($tanggal_selesai)); ?></p>
                </header>

                <div class="report-form-container no-print">
                    <h3><i class="fas fa-filter"></i> Filter Data Absensi</h3>
                    <form method="GET" action="" class="report-form-grid">
                        <div>
                            <label>Kelas:</label>
                            <select name="kelas_id">
                                <option value="">Semua Kelas</option>
                                <?php while ($k = $kelas_list->fetch_assoc()): ?>
                                    <option value="<?php echo $k['id']; ?>" <?php echo ($kelas_id == $k['id']) ? 'selected' : ''; ?>>
                                        <?php echo $k['nama_kelas']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div>
                            <label>Mulai Tanggal:</label>
                            <input type="date" name="tanggal_mulai" value="<?php echo $tanggal_mulai; ?>">
                        </div>
                        <div>
                            <label>Sampai Tanggal:</label>
                            <input type="date" name="tanggal_selesai" value="<?php echo $tanggal_selesai; ?>">
                        </div>
                        <div>
                            <button type="submit" style="width: 100%;"><i class="fas fa-filter"></i> Tampilkan Laporan</button>
                        </div>
                    </form>
                </div>

                <div class="table-container">
                    <table id="reportTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Mapel</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php $no = 1;
                                while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                                        <td>
                                            <strong><?php echo $row['nama_lengkap']; ?></strong><br>
                                            <small><?php echo $row['nisn']; ?></small>
                                        </td>
                                        <td><?php echo $row['nama_kelas']; ?></td>
                                        <td><?php echo $row['nama_mapel'] ?? '-'; ?></td>
                                        <td>
                                            <span class="status-badge <?php
                                                                        echo ($row['status'] == 'Hadir') ? 'status-active' : 'status-inactive';
                                                                        ?>">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo $row['keterangan'] ?: '-'; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center;">Data tidak ditemukan</td>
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