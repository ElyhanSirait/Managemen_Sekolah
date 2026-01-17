<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin'], '../../login.php');

// Handle Delete
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM tahun_ajaran WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Tahun ajaran berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus tahun ajaran. Pastikan tidak ada data terkait.";
    }
    header("Location: index.php");
    exit();
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = "";
if ($search) {
    $where = "WHERE tahun_ajaran LIKE '%$search%'";
}

$total_query = $conn->query("SELECT COUNT(*) as count FROM tahun_ajaran $where");
$total_rows = $total_query->fetch_assoc()['count'];
$total_pages = ceil($total_rows / $limit);

$query = "SELECT * FROM tahun_ajaran $where ORDER BY tahun_ajaran DESC LIMIT $offset, $limit";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tahun Ajaran - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'tahun_ajaran';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-calendar-alt"></i> Manajemen Tahun Ajaran</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>TAHUN AJARAN</h1>
                    <p>Daftar Periode Pendidikan</p>
                </header>

                <div class="form-actions no-print" style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <div>
                        <button onclick="exportToExcel('#reportTable', 'data_tahun_ajaran')" class="print-btn" style="background: #27ae60; margin-right: 10px; padding: 0.5rem 1rem; color: white; border: none; border-radius: 4px; cursor: pointer;"><i class="fas fa-file-excel"></i> Excel</button>
                        <button onclick="window.print()" class="print-btn" style="background: #34495e; margin-right: 10px; padding: 0.5rem 1rem; color: white; border: none; border-radius: 4px; cursor: pointer;"><i class="fas fa-print"></i> Cetak</button>
                        <a href="tambah.php" class="btn-action" style="background: #27ae60; color: white; padding: 0.5rem 1rem; border-radius: 4px; text-decoration: none;"><i class="fas fa-plus"></i> Tambah Tahun Ajaran</a>
                    </div>
                    <form method="GET" action="" style="display: flex; gap: 0.5rem;">
                        <input type="text" name="search" placeholder="Cari Tahun Ajaran..." value="<?php echo htmlspecialchars($search); ?>" style="padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>

                <div class="table-container">
                    <table id="reportTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tahun Ajaran</th>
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
                                    <td colspan="4" style="text-align: center;">Data tidak ditemukan</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination no-print" style="margin-top: 1rem; display: flex; gap: 0.5rem; justify-content: center;">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>"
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