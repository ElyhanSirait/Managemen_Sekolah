<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru', 'siswa']);

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    // Filter based on role: Students only see active 'siswa' or 'semua' announcements
    if ($role == 'siswa') {
        $sql = "SELECT p.*, u.nama_lengkap as penulis 
                FROM pengumuman p 
                LEFT JOIN users u ON p.penulis_id = u.id 
                WHERE p.status = 'aktif' AND (p.target_role = 'siswa' OR p.target_role = 'semua')
                AND (p.judul LIKE '%$search%' OR p.konten LIKE '%$search%')
                ORDER BY p.id DESC";
    } else {
        $sql = "SELECT p.*, u.nama_lengkap as penulis 
                FROM pengumuman p 
                LEFT JOIN users u ON p.penulis_id = u.id 
                WHERE (p.judul LIKE '%$search%' OR p.konten LIKE '%$search%')
                ORDER BY p.id DESC";
    }
} else {
    if ($role == 'siswa') {
        $sql = "SELECT p.*, u.nama_lengkap as penulis 
                FROM pengumuman p 
                LEFT JOIN users u ON p.penulis_id = u.id 
                WHERE p.status = 'aktif' AND (p.target_role = 'siswa' OR p.target_role = 'semua')
                ORDER BY p.id DESC";
    } else {
        $sql = "SELECT p.*, u.nama_lengkap as penulis 
                FROM pengumuman p 
                LEFT JOIN users u ON p.penulis_id = u.id 
                ORDER BY p.id DESC";
    }
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'pengumuman';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-bullhorn"></i> Pengumuman Sekolah</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>PAPAN PENGUMUMAN</h1>
                    <p>Informasi dan Berita Terbaru Sekolah</p>
                </header>

                <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2>Daftar Pengumuman</h2>
                    <div>
                        <button onclick="exportToExcel('#reportTable', 'data_pengumuman')" class="print-btn" style="background: #27ae60; margin-right: 10px;"><i class="fas fa-file-excel"></i> Excel</button>
                        <button onclick="window.print()" class="print-btn" style="background: #34495e; margin-right: 10px;"><i class="fas fa-print"></i> Cetak</button>
                        <?php if ($role == 'admin' || $role == 'guru'): ?>
                            <a href="tambah.php" class="btn-add"><button><i class="fas fa-plus"></i> Tambah Pengumuman</button></a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Search Box -->
                <div class="search-box no-print" style="margin-bottom: 1rem;">
                    <form action="" method="GET" style="display: flex; gap: 0.5rem;">
                        <input type="text" name="search" placeholder="Cari Judul atau Konten..." value="<?php echo htmlspecialchars($search); ?>" style="padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd; width: 300px;">
                        <button type="submit" style="padding: 0.5rem 1rem;"><i class="fas fa-search"></i> Cari</button>
                        <?php if ($search): ?>
                            <a href="index.php"><button type="button" style="background: #6c757d; padding: 0.5rem 1rem;">Reset</button></a>
                        <?php endif; ?>
                    </form>
                </div>

                <div id="reportTable">
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <div class="card" style="margin-bottom: 1.5rem; padding: 1.5rem; border-left: 5px solid #667eea;">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                                    <h3 style="margin: 0; color: #444;"><?php echo htmlspecialchars($row['judul']); ?></h3>
                                    <span class="status-badge" style="background: #e0e6ed; color: #555;">
                                        <i class="fas fa-tag"></i> Untuk: <?php echo ucfirst($row['target_role']); ?>
                                    </span>
                                </div>
                                <p style="color: #666; line-height: 1.6;"><?php echo nl2br(htmlspecialchars($row['konten'])); ?></p>
                                <hr style="border: 0; border-top: 1px solid #eee; margin: 1rem 0;">
                                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem; color: #888;">
                                    <span><i class="fas fa-user"></i> Oleh: <?php echo $row['penulis'] ?: 'Sistem'; ?></span>
                                    <span><i class="fas fa-calendar"></i> <?php echo date('d M Y H:i', strtotime($row['created_at'])); ?></span>
                                </div>
                                <?php if ($role == 'admin' || ($role == 'guru' && $row['penulis_id'] == $user_id)): ?>
                                    <div class="no-print" style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                                        <a href="edit.php?id=<?php echo $row['id']; ?>"><button name="edit" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); width: auto; padding: 0.3rem 0.8rem;">Edit</button></a>
                                        <button onclick="confirmDelete(<?php echo $row['id']; ?>, 'hapus.php')" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); width: auto; padding: 0.3rem 0.8rem;">Hapus</button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="card" style="text-align: center; padding: 2rem; color: #888;">
                            <i class="fas fa-info-circle fa-3x" style="margin-bottom: 1rem;"></i>
                            <p>Belum ada pengumuman yang dibagikan.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Hidden table for Excel export -->
                <table id="exportTable" style="display: none;">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Konten</th>
                            <th>Target</th>
                            <th>Penulis</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result->data_seek(0);
                        while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['judul']; ?></td>
                                <td><?php echo $row['konten']; ?></td>
                                <td><?php echo $row['target_role']; ?></td>
                                <td><?php echo $row['penulis']; ?></td>
                                <td><?php echo $row['created_at']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        // Override global export to use exportTable for this page
        function exportToExcel(dummy, filename) {
            var downloadLink;
            var dataType = 'application/vnd.ms-excel';
            var tableSelect = document.getElementById('exportTable');
            var tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');
            filename = filename + '.xls';
            downloadLink = document.createElement("a");
            document.body.appendChild(downloadLink);
            if (navigator.msSaveOrOpenBlob) {
                var blob = new Blob(['\ufeff', tableHTML], {
                    type: dataType
                });
                navigator.msSaveOrOpenBlob(blob, filename);
            } else {
                downloadLink.href = 'data:' + dataType + ', ' + tableHTML;
                downloadLink.download = filename;
                downloadLink.click();
            }
        }
    </script>
</body>

</html>