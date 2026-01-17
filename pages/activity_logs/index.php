<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin'], '../../login.php');

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$query = "SELECT l.*, u.nama_lengkap 
          FROM activity_logs l 
          LEFT JOIN users u ON l.user_id = u.id 
          ORDER BY l.created_at DESC 
          LIMIT $offset, $limit";
$result = $conn->query($query);

$total_rows = $conn->query("SELECT COUNT(*) as count FROM activity_logs")->fetch_assoc()['count'];
$total_pages = ceil($total_rows / $limit);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'activity_logs';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-history"></i> Log Aktivitas Sistem</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>LOG AKTIVITAS SISTEM</h1>
                    <p>Periode: <?php echo date('d/m/Y'); ?></p>
                </header>

                <div class="report-form-container no-print" style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <h3><i class="fas fa-info-circle"></i> Informasi</h3>
                        <p>Halaman ini menampilkan riwayat aktivitas pengguna di dalam sistem untuk keperluan audit dan pemantauan.</p>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button onclick="exportToExcel('#reportTable', 'log_aktivitas')" class="print-btn" style="background: #27ae60; color: white; border: none; padding: 0.6rem 1.5rem; border-radius: 4px; cursor: pointer;"><i class="fas fa-file-excel"></i> Excel</button>
                        <button onclick="window.print()" class="print-btn" style="background: #34495e; color: white; border: none; padding: 0.6rem 1.5rem; border-radius: 4px; cursor: pointer;"><i class="fas fa-print"></i> Cetak Log</button>
                    </div>
                </div>

                <div class="table-container">
                    <table id="reportTable">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Pengguna</th>
                                <th>Aksi</th>
                                <th>Deskripsi</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y H:i:s', strtotime($row['created_at'])); ?></td>
                                        <td><strong><?php echo $row['nama_lengkap'] ?? 'Guest/System'; ?></strong></td>
                                        <td><span class="status-badge status-active"><?php echo htmlspecialchars($row['action']); ?></span></td>
                                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                                        <td><?php echo htmlspecialchars($row['ip_address']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">Belum ada aktivitas tercatat.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination no-print" style="margin-top: 1rem; display: flex; gap: 0.5rem; justify-content: center;">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>"
                                style="padding: 0.5rem 1rem; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; 
                                <?php echo ($page == $i) ? 'background: #3498db; color: white;' : 'background: white; color: #333;'; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>

</html>