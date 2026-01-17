<?php
include '../../includes/db.php';

$search_prestasi = "";
if (isset($_GET['search_prestasi'])) {
    $search_prestasi = $_GET['search_prestasi'];
    $sql_prestasi = "SELECT pp.*, s.nama_lengkap as nama_siswa, k.nama_kelas, pk.nama_kategori 
                     FROM poin_prestasi pp 
                     JOIN siswa s ON pp.siswa_id = s.id 
                     JOIN kelas k ON s.kelas_id = k.id 
                     LEFT JOIN poin_kategori pk ON pp.kategori = pk.id
                     WHERE s.nama_lengkap LIKE '%$search_prestasi%' 
                     OR pp.nama_prestasi LIKE '%$search_prestasi%'
                     OR pp. deskripsi LIKE '%$search_prestasi%'
                     ORDER BY pp.tanggal DESC";
} else {
    $sql_prestasi = "SELECT pp.*, s.nama_lengkap as nama_siswa, k.nama_kelas, pk.nama_kategori 
                     FROM poin_prestasi pp 
                     JOIN siswa s ON pp.siswa_id = s.id 
                     JOIN kelas k ON s.kelas_id = k.id 
                     LEFT JOIN poin_kategori pk ON pp.kategori = pk.id
                     ORDER BY pp.tanggal DESC";
}
$result_prestasi = $conn->query($sql_prestasi);

$search_pelanggaran = "";
if (isset($_GET['search_pelanggaran'])) {
    $search_pelanggaran = $_GET['search_pelanggaran'];
    $sql_pelanggaran = "SELECT pp.*, s.nama_lengkap as nama_siswa, k.nama_kelas, pk.nama_kategori 
                        FROM poin_pelanggaran pp 
                        JOIN siswa s ON pp.siswa_id = s.id 
                        JOIN kelas k ON s.kelas_id = k.id 
                        LEFT JOIN poin_kategori pk ON pp.kategori_pelanggaran = pk.id
                        WHERE s.nama_lengkap LIKE '%$search_pelanggaran%' 
                        OR pp.deskripsi LIKE '%$search_pelanggaran%'
                        OR pp.sanksi LIKE '%$search_pelanggaran%'
                        ORDER BY pp.tanggal DESC";
} else {
    $sql_pelanggaran = "SELECT pp.*, s.nama_lengkap as nama_siswa, k.nama_kelas, pk.nama_kategori 
                        FROM poin_pelanggaran pp 
                        JOIN siswa s ON pp.siswa_id = s.id 
                        JOIN kelas k ON s.kelas_id = k.id 
                        LEFT JOIN poin_kategori pk ON pp.kategori_pelanggaran = pk.id
                        ORDER BY pp.tanggal DESC";
}
$result_pelanggaran = $conn->query($sql_pelanggaran);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poin Siswa - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'poin';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-trophy"></i> Poin Prestasi & Pelanggaran</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin</span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>CATATAN PRESTASI DAN PELANGGARAN SISWA</h1>
                    <p>Laporan Kedisiplinan dan Pencapaian Siswa</p>
                </header>

                <!-- PRESTASI -->
                <div class="poin-section">
                    <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                        <h2><i class="fas fa-star" style="color: gold;"></i> Data Prestasi</h2>
                        <div style="display: flex; gap: 0.5rem;">
                            <button onclick="exportToExcel('#reportTablePrestasi', 'data_prestasi')" class="print-btn" style="background: #27ae60;"><i class="fas fa-file-excel"></i> Excel</button>
                            <button onclick="window.print()" class="print-btn" style="background: #34495e;"><i class="fas fa-print"></i> Cetak Laporan</button>
                            <a href="../poin_kategori/index.php" class="btn-manage"><button style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);"><i class="fas fa-tags"></i> Kelola Kategori</button></a>
                            <a href="tambah_prestasi.php" class="btn-add"><button><i class="fas fa-plus"></i> Tambah Prestasi</button></a>
                        </div>
                    </div>

                    <h2 class="only-print">Data Prestasi</h2>

                    <div class="search-box no-print" style="margin-bottom: 1rem;">
                        <form action="" method="GET" style="display: flex; gap: 0.5rem;">
                            <input type="text" name="search_prestasi" placeholder="Cari Siswa/Ket Prestasi..." value="<?php echo htmlspecialchars($search_prestasi); ?>" style="padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd; width: 300px;">
                            <button type="submit" style="padding: 0.5rem 1rem;"><i class="fas fa-search"></i> Cari</button>
                            <?php if ($search_prestasi): ?>
                                <a href="index.php"><button type="button" style="background: #6c757d; padding: 0.5rem 1rem;">Reset</button></a>
                            <?php endif; ?>
                            <!-- Keep pelanggaran search if exists -->
                            <?php if ($search_pelanggaran): ?>
                                <input type="hidden" name="search_pelanggaran" value="<?php echo htmlspecialchars($search_pelanggaran); ?>">
                            <?php endif; ?>
                        </form>
                    </div>

                    <table id="reportTablePrestasi">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Siswa</th>
                                <th>Prestasi / Kategori</th>
                                <th>Tingkat</th>
                                <th>Poin</th>
                                <th>Status</th>
                                <th class="no-print">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result_prestasi->num_rows > 0): ?>
                                <?php while ($row = $result_prestasi->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['tanggal']; ?></td>
                                        <td>
                                            <strong><?php echo $row['nama_siswa']; ?></strong><br>
                                            <small><?php echo $row['nama_kelas']; ?></small>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars($row['nama_prestasi']); ?><br>
                                            <small class="text-muted"><?php echo $row['nama_kategori']; ?></small><br>
                                            <small><i><?php echo htmlspecialchars($row['penyelenggara'] ?: '-'); ?></i> (<?php echo htmlspecialchars($row['lokasi'] ?: '-'); ?>)</small>
                                        </td>
                                        <td>
                                            <?php echo $row['tingkat']; ?> (<?php echo $row['peringkat']; ?>)<br>
                                            <small><?php echo htmlspecialchars($row['deskripsi']); ?></small>
                                        </td>
                                        <td>
                                            <span style="color: green; font-weight: bold;">+<?php echo $row['poin']; ?></span><br>
                                            <?php if ($row['foto']): ?>
                                                <a href="../../uploads/prestasi/foto/<?php echo $row['foto']; ?>" target="_blank" title="Lihat Foto" class="no-print"><i class="fas fa-image"></i></a>
                                            <?php endif; ?>
                                            <?php if ($row['dokumen']): ?>
                                                <a href="../../uploads/prestasi/dokumen/<?php echo $row['dokumen']; ?>" target="_blank" title="Download Sertifikat" class="no-print"><i class="fas fa-file-pdf"></i></a>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $status_color = '#6c757d';
                                            if ($row['status'] == 'approved') $status_color = '#28a745';
                                            if ($row['status'] == 'rejected') $status_color = '#dc3545';
                                            ?>
                                            <span class="badge" style="background: <?php echo $status_color; ?>; padding: 0.2rem 0.5rem; border-radius: 4px; color: white; font-size: 0.8rem;">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td class="no-print">
                                            <a href="edit_prestasi.php?id=<?php echo $row['id']; ?>"><button name="edit" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); width: auto; padding: 0.3rem 0.8rem;">Edit</button></a>
                                            <button onclick="confirmDelete(<?php echo $row['id']; ?>, 'hapus_prestasi.php')" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); width: auto; padding: 0.3rem 0.8rem;">Hapus</button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center;">Tidak ada data prestasi.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <hr style="margin: 3rem 0; border: 0; border-top: 1px solid #eee;">

                <!-- PELANGGARAN -->
                <div class="poin-section">
                    <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                        <h2><i class="fas fa-exclamation-triangle" style="color: red;"></i> Data Pelanggaran</h2>
                        <div style="display: flex; gap: 0.5rem;">
                            <button onclick="exportToExcel('#reportTablePelanggaran', 'data_pelanggaran')" class="print-btn" style="background: #27ae60;"><i class="fas fa-file-excel"></i> Excel</button>
                            <a href="tambah_pelanggaran.php" class="btn-add"><button style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);"><i class="fas fa-plus"></i> Tambah Pelanggaran</button></a>
                        </div>
                    </div>

                    <h2 class="only-print">Data Pelanggaran</h2>

                    <div class="search-box no-print" style="margin-bottom: 1rem;">
                        <form action="" method="GET" style="display: flex; gap: 0.5rem;">
                            <!-- Keep prestasi search if exists -->
                            <?php if ($search_prestasi): ?>
                                <input type="hidden" name="search_prestasi" value="<?php echo htmlspecialchars($search_prestasi); ?>">
                            <?php endif; ?>
                            <input type="text" name="search_pelanggaran" placeholder="Cari Siswa/Pelanggaran..." value="<?php echo htmlspecialchars($search_pelanggaran); ?>" style="padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd; width: 300px;">
                            <button type="submit" style="padding: 0.5rem 1rem;"><i class="fas fa-search"></i> Cari</button>
                            <?php if ($search_pelanggaran): ?>
                                <a href="index.php"><button type="button" style="background: #6c757d; padding: 0.5rem 1rem;">Reset</button></a>
                            <?php endif; ?>
                        </form>
                    </div>

                    <table id="reportTablePelanggaran">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Siswa</th>
                                <th>Pelanggaran / Sanksi</th>
                                <th>Lokasi</th>
                                <th>Poin</th>
                                <th>Status</th>
                                <th class="no-print">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result_pelanggaran->num_rows > 0): ?>
                                <?php while ($row = $result_pelanggaran->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['tanggal']; ?></td>
                                        <td>
                                            <strong><?php echo $row['nama_siswa']; ?></strong><br>
                                            <small><?php echo $row['nama_kelas']; ?></small>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars($row['nama_kategori']); ?><br>
                                            <small class="text-danger">Sanksi: <?php echo htmlspecialchars($row['sanksi'] ?: '-'); ?></small><br>
                                            <small><?php echo htmlspecialchars($row['deskripsi']); ?></small>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars($row['lokasi'] ?: '-'); ?><br>
                                            <small>Saksi: <?php echo htmlspecialchars($row['saksi'] ?: '-'); ?></small>
                                        </td>
                                        <td><span style="color: red; font-weight: bold;">-<?php echo $row['poin']; ?></span></td>
                                        <td>
                                            <?php
                                            $status_color = '#6c757d';
                                            if ($row['status'] == 'closed') $status_color = '#28a745';
                                            if ($row['status'] == 'investigation') $status_color = '#ffc107';
                                            if ($row['status'] == 'open') $status_color = '#007bff';
                                            ?>
                                            <span class="badge" style="background: <?php echo $status_color; ?>; padding: 0.2rem 0.5rem; border-radius: 4px; color: white; font-size: 0.8rem;">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td class="no-print">
                                            <a href="edit_pelanggaran.php?id=<?php echo $row['id']; ?>"><button name="edit" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); width: auto; padding: 0.3rem 0.8rem;">Edit</button></a>
                                            <button onclick="confirmDelete(<?php echo $row['id']; ?>, 'hapus_pelanggaran.php')" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); width: auto; padding: 0.3rem 0.8rem;">Hapus</button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center;">Tidak ada data pelanggaran.</td>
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