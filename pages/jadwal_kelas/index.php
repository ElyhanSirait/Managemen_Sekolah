<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru', 'siswa']);

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT jk.*, k.nama_kelas, mp.nama_mapel, u.nama_lengkap, jp.jam_mulai, jp.jam_selesai 
            FROM jadwal_kelas jk
            JOIN kelas k ON jk.kelas_id = k.id 
            JOIN mata_pelajaran mp ON jk.mapel_id = mp.id 
            JOIN users u ON jk.guru_id = u.id 
            LEFT JOIN jam_pelajaran jp ON jk.hari = jp.hari AND jk.sesi = jp.sesi
            WHERE k.nama_kelas LIKE '%$search%' 
            OR mp.nama_mapel LIKE '%$search%' 
            OR u.nama_lengkap LIKE '%$search%' 
            OR jk.hari LIKE '%$search%'
            ORDER BY FIELD(jk.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jp.jam_mulai";
} else {
    $sql = "SELECT jk.*, k.nama_kelas, mp.nama_mapel, u.nama_lengkap, jp.jam_mulai, jp.jam_selesai 
            FROM jadwal_kelas jk
            JOIN kelas k ON jk.kelas_id = k.id 
            JOIN mata_pelajaran mp ON jk.mapel_id = mp.id 
            JOIN users u ON jk.guru_id = u.id 
            LEFT JOIN jam_pelajaran jp ON jk.hari = jp.hari AND jk.sesi = jp.sesi
            ORDER BY FIELD(jk.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jp.jam_mulai";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kelas - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'jadwal_kelas';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-calendar-alt"></i> Jadwal Kelas</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>JADWAL PELAJARAN</h1>
                    <p>Daftar Jadwal Seluruh Kelas</p>
                </header>

                <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2>Daftar Jadwal</h2>
                    <div>
                        <button onclick="exportToExcel('#reportTable', 'data_jadwal')" class="print-btn" style="background: #27ae60; margin-right: 10px;"><i class="fas fa-file-excel"></i> Excel</button>
                        <button onclick="window.print()" class="print-btn" style="background: #34495e; margin-right: 10px;"><i class="fas fa-print"></i> Cetak</button>
                        <?php if ($_SESSION['role'] == 'admin'): ?>
                            <a href="tambah.php" class="btn-add"><button><i class="fas fa-plus"></i> Tambah Jadwal</button></a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="search-box no-print" style="margin-bottom: 1rem;">
                    <form action="" method="GET" style="display: flex; gap: 0.5rem;">
                        <input type="text" name="search" placeholder="Cari Kelas, Mapel, Guru..." value="<?php echo htmlspecialchars($search); ?>" style="padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd; width: 300px;">
                        <button type="submit" style="padding: 0.5rem 1rem;"><i class="fas fa-search"></i> Cari</button>
                        <?php if ($search): ?>
                            <a href="index.php"><button type="button" style="background: #6c757d; padding: 0.5rem 1rem;">Reset</button></a>
                        <?php endif; ?>
                    </form>
                </div>

                <table id="reportTable">
                    <thead>
                        <tr>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru</th>
                            <th>Hari/Sesi</th>
                            <th>Waktu/Ruang</th>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                                <th class="no-print">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['nama_kelas']); ?></strong></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['nama_mapel']); ?></strong><br>
                                        <small>Ruangan: <?php echo htmlspecialchars($row['ruangan'] ?: '-'); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($row['hari']); ?><br>
                                        <small>Sesi: <?php echo htmlspecialchars($row['sesi']); ?></small>
                                    </td>
                                    <td>
                                        <?php echo $row['jam_mulai'] ? substr($row['jam_mulai'], 0, 5) . ' - ' . substr($row['jam_selesai'], 0, 5) : '-'; ?><br>
                                        <small>Ruang: <?php echo htmlspecialchars($row['ruangan'] ?? '-'); ?></small>
                                    </td>
                                    <?php if ($_SESSION['role'] == 'admin'): ?>
                                        <td class="no-print">
                                            <a href="edit.php?id=<?php echo $row['id']; ?>"><button name="edit" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); width: auto; padding: 0.3rem 0.8rem;">Edit</button></a>
                                            <button onclick="confirmDelete(<?php echo $row['id']; ?>, 'hapus.php')" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); width: auto; padding: 0.3rem 0.8rem;">Hapus</button>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?php echo ($_SESSION['role'] == 'admin') ? '6' : '5'; ?>" style="text-align: center;">Tidak ada data ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>

</html>