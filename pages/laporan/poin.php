<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru'], '../../login.php');

$kelas_id = $_GET['kelas_id'] ?? '';
$jenis = $_GET['jenis'] ?? 'prestasi'; // 'prestasi' or 'pelanggaran'

if ($jenis == 'prestasi') {
    $table = "poin_prestasi";
    $title = "Laporan Prestasi Siswa";
    $col_name = "Nama Prestasi";
    $col_desc = "tingkat";
} else {
    $table = "poin_pelanggaran";
    $title = "Laporan Pelanggaran Siswa";
    $col_name = "deskripsi";
    $col_desc = "lokasi";
}

$query = "SELECT p.*, s.nama_lengkap, s.nisn, k.nama_kelas 
          FROM $table p 
          JOIN siswa s ON p.siswa_id = s.id 
          JOIN kelas k ON s.kelas_id = k.id 
          WHERE 1=1";

$types = "";
$params = [];

if ($kelas_id) {
    $query .= " AND s.kelas_id = ?";
    $params[] = $kelas_id;
    $types .= "i";
}

$query .= " ORDER BY p.tanggal DESC, s.nama_lengkap ASC";
$stmt = $conn->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$kelas_list = $conn->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-trophy"></i> <?php echo $title; ?></h1>
                <div class="user-info">
                    <button onclick="exportToExcel('#reportTable', 'Laporan_Poin')" class="print-btn" style="background: #27ae60; margin-right: 5px;"><i class="fas fa-file-excel"></i> Excel</button>
                    <button onclick="window.print()" class="print-btn" style="background: #34495e;"><i class="fas fa-print"></i> Cetak / PDF</button>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1><?php echo strtoupper($title); ?></h1>
                    <p>Waktu Cetak: <?php echo date('d/m/Y H:i'); ?></p>
                </header>

                <div class="report-form-container no-print">
                    <h3><i class="fas fa-filter"></i> Filter Data Poin</h3>
                    <form method="GET" action="" class="report-form-grid">
                        <div>
                            <label>Jenis Laporan:</label>
                            <select name="jenis" onchange="this.form.submit()">
                                <option value="prestasi" <?php echo ($jenis == 'prestasi') ? 'selected' : ''; ?>>Prestasi</option>
                                <option value="pelanggaran" <?php echo ($jenis == 'pelanggaran') ? 'selected' : ''; ?>>Pelanggaran</option>
                            </select>
                        </div>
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
                                <th><?php echo ($jenis == 'prestasi') ? 'Nama Prestasi' : 'Pelanggaran'; ?></th>
                                <th>Poin</th>
                                <th>Status</th>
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
                                        <td>
                                            <?php echo ($jenis == 'prestasi') ? $row['nama_prestasi'] : $row['deskripsi']; ?><br>
                                            <small><?php echo ($jenis == 'prestasi') ? $row['tingkat'] : $row['lokasi']; ?></small>
                                        </td>
                                        <td>
                                            <strong style="color: <?php echo ($jenis == 'prestasi') ? '#2ecc71' : '#e74c3c'; ?>;">
                                                <?php echo ($jenis == 'prestasi') ? '+' : '-'; ?><?php echo $row['poin']; ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <span class="status-badge <?php
                                                                        echo ($row['status'] == 'approved' || $row['status'] == 'resolved' || $row['status'] == 'closed') ? 'status-active' : 'status-inactive';
                                                                        ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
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