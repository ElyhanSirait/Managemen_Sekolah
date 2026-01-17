<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru'], '../../login.php');

$kelas_id = $_GET['kelas_id'] ?? '';

$query = "SELECT s.*, k.nama_kelas,
          (SELECT COALESCE(SUM(poin), 0) FROM poin_prestasi WHERE siswa_id = s.id AND status = 'approved') as total_poin_prestasi,
          (SELECT COALESCE(SUM(poin), 0) FROM poin_pelanggaran WHERE siswa_id = s.id AND status = 'closed') as total_poin_pelanggaran
          FROM siswa s 
          JOIN kelas k ON s.kelas_id = k.id 
          WHERE 1=1";

if ($kelas_id) {
    $query .= " AND s.kelas_id = $kelas_id";
}

$query .= " ORDER BY k.nama_kelas ASC, s.nama_lengkap ASC";
$result = $conn->query($query);
$kelas_list = $conn->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");

$selected_kelas = "Semua Kelas";
if ($kelas_id) {
    $c_stmt = $conn->prepare("SELECT nama_kelas FROM kelas WHERE id = ?");
    $c_stmt->bind_param("i", $kelas_id);
    $c_stmt->execute();
    $c_res = $c_stmt->get_result()->fetch_assoc();
    $selected_kelas = $c_res['nama_kelas'] ?? 'Semua Kelas';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-users"></i> Daftar Siswa</h1>
                <div class="user-info">
                    <button onclick="exportToExcel('#reportTable', 'Daftar_Siswa')" class="print-btn" style="background: #27ae60; margin-right: 5px;"><i class="fas fa-file-excel"></i> Excel</button>
                    <button onclick="window.print()" class="print-btn" style="background: #34495e;"><i class="fas fa-print"></i> Cetak / PDF</button>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>DAFTAR SISWA</h1>
                    <p>Kelas: <?php echo strtoupper($selected_kelas); ?></p>
                </header>

                <div class="report-form-container no-print">
                    <h3><i class="fas fa-filter"></i> Filter Data Siswa</h3>
                    <form method="GET" action="" style="display: flex; gap: 1rem; align-items: end;">
                        <div style="flex: 1;">
                            <label>Filter Kelas:</label>
                            <select name="kelas_id" onchange="this.form.submit()">
                                <option value="">Semua Kelas</option>
                                <?php while ($k = $kelas_list->fetch_assoc()): ?>
                                    <option value="<?php echo $k['id']; ?>" <?php echo ($kelas_id == $k['id']) ? 'selected' : ''; ?>>
                                        <?php echo $k['nama_kelas']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </form>
                </div>

                <div class="table-container">
                    <table id="reportTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NISN</th>
                                <th>Nama Lengkap</th>
                                <th>L/P</th>
                                <th>Kelas</th>
                                <th>Poin P/L</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php $no = 1;
                                while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row['nisn']; ?></td>
                                        <td><strong><?php echo $row['nama_lengkap']; ?></strong></td>
                                        <td><?php echo $row['jenis_kelamin']; ?></td>
                                        <td><?php echo $row['nama_kelas']; ?></td>
                                        <td>
                                            <span style="color: #2ecc71;"><?php echo $row['total_poin_prestasi']; ?></span> /
                                            <span style="color: #e74c3c;"><?php echo $row['total_poin_pelanggaran']; ?></span>
                                        </td>
                                        <td>
                                            <span class="status-badge <?php echo ($row['status'] == 'aktif') ? 'status-active' : 'status-inactive'; ?>">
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