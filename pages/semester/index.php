<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin'], '../../login.php');

// Handle Delete
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM semester WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Semester berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus semester. Pastikan tidak ada data terkait.";
    }
    header("Location: index.php");
    exit();
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$query = "SELECT s.*, t.tahun_ajaran 
          FROM semester s 
          JOIN tahun_ajaran t ON s.tahun_ajaran_id = t.id 
          ORDER BY t.tahun_ajaran DESC, s.semester ASC 
          LIMIT $offset, $limit";
$result = $conn->query($query);

$total_rows = $conn->query("SELECT COUNT(*) as count FROM semester")->fetch_assoc()['count'];
$total_pages = ceil($total_rows / $limit);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Semester - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'semester';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-calendar-week"></i> Manajemen Semester</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>SEMESTER</h1>
                    <p>Daftar Semester Pendidikan</p>
                </header>

                <div class="form-actions no-print" style="margin-bottom: 1rem; display: flex; gap: 0.5rem;">
                    <button onclick="exportToExcel('#reportTable', 'data_semester')" class="print-btn" style="background: #27ae60; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer;"><i class="fas fa-file-excel"></i> Excel</button>
                    <button onclick="window.print()" class="print-btn" style="background: #34495e; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer;"><i class="fas fa-print"></i> Cetak</button>
                    <a href="tambah.php" class="btn-action" style="background: #27ae60; color: white; padding: 0.5rem 1rem; border-radius: 4px; text-decoration: none;"><i class="fas fa-plus"></i> Tambah Semester</a>
                </div>

                <div class="table-container">
                    <table id="reportTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tahun Ajaran</th>
                                <th>Semester</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Status</th>
                                <th class="no-print">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php $no = $offset + 1;
                                while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo htmlspecialchars($row['tahun_ajaran']); ?></td>
                                        <td><?php echo htmlspecialchars($row['semester']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_mulai'])); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_selesai'])); ?></td>
                                        <td>
                                            <span class="status-badge <?php echo ($row['status'] == 'aktif') ? 'status-active' : 'status-inactive'; ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td class="no-print">
                                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit" style="color: #3498db; margin-right: 0.5rem;">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="#" onclick="confirmDelete(<?php echo $row['id']; ?>, 'index.php')" class="btn-delete" style="color: #e74c3c;">
                                                <i class="fas fa-trash"></i>
                                            </a>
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