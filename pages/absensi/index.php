<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru']);

$search_tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$search_kelas = $_GET['kelas_id'] ?? '';

$sql = "SELECT a.*, s.nama_lengkap as nama_siswa, k.nama_kelas, mp.nama_mapel, u.nama_lengkap as nama_guru
        FROM absensi a
        JOIN siswa s ON a.siswa_id = s.id
        JOIN kelas k ON a.kelas_id = k.id
        JOIN mata_pelajaran mp ON a.mapel_id = mp.id
        LEFT JOIN users u ON a.created_by = u.id
        WHERE a.tanggal = '$search_tanggal'";

if ($search_kelas) {
    $sql .= " AND a.kelas_id = '$search_kelas'";
}

$sql .= " ORDER BY a.created_at DESC";
$result = $conn->query($sql);

$classes = $conn->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi Siswa - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'absensi';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-calendar-check"></i> Presensi Siswa</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>PRESENSI SISWA</h1>
                    <p>Tanggal: <?php echo $search_tanggal; ?> | Kelas: <?php echo $search_kelas ? 'ID ' . $search_kelas : 'Semua Kelas'; ?></p>
                </header>

                <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2>Daftar Kehadiran</h2>
                    <div style="display: flex; gap: 0.5rem;">
                        <button onclick="exportToExcel('#reportTable', 'data_absensi')" class="print-btn" style="background: #27ae60;"><i class="fas fa-file-excel"></i> Excel</button>
                        <button onclick="window.print()" class="print-btn" style="background: #34495e;"><i class="fas fa-print"></i> Cetak</button>
                        <a href="tambah.php" class="btn-add"><button><i class="fas fa-plus"></i> Catat Presensi</button></a>
                    </div>
                </div>

                <div class="search-box no-print" style="margin-bottom: 1rem; background: #f8f9fa; padding: 1.5rem; border-radius: 8px;">
                    <form action="" method="GET" style="display: flex; gap: 1rem; align-items: flex-end; flex-wrap: wrap;">
                        <div style="display: flex; flex-direction: column; gap: 0.3rem;">
                            <label>Tanggal:</label>
                            <input type="date" name="tanggal" value="<?php echo htmlspecialchars($search_tanggal); ?>" style="padding: 0.5rem; border-radius: 4px; border: 1px solid #ddd;">
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 0.3rem;">
                            <label>Kelas:</label>
                            <select name="kelas_id" style="padding: 0.5rem; border-radius: 4px; border: 1px solid #ddd; min-width: 150px;">
                                <option value="">Semua Kelas</option>
                                <?php while ($c = $classes->fetch_assoc()): ?>
                                    <option value="<?php echo $c['id']; ?>" <?php echo ($search_kelas == $c['id']) ? 'selected' : ''; ?>><?php echo $c['nama_kelas']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <button type="submit" style="padding: 0.6rem 1.5rem;"><i class="fas fa-filter"></i> Filter</button>
                        <a href="index.php"><button type="button" style="background: #6c757d; padding: 0.6rem 1.5rem;">Reset</button></a>
                    </form>
                </div>

                <table id="reportTable">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Siswa</th>
                            <th>Jadwal / Mapel</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo $row['tanggal']; ?></strong><br>
                                        <small><?php echo $row['waktu_masuk'] ?: '-'; ?> s/d <?php echo $row['waktu_pulang'] ?: '-'; ?></small>
                                    </td>
                                    <td>
                                        <strong><?php echo $row['nama_siswa']; ?></strong><br>
                                        <small><?php echo $row['nama_kelas']; ?></small>
                                    </td>
                                    <td>
                                        <?php echo $row['nama_mapel']; ?><br>
                                        <small>Guru: <?php echo $row['nama_guru']; ?></small>
                                    </td>
                                    <td>
                                        <?php
                                        $status_class = '';
                                        switch (strtolower($row['status'])) {
                                            case 'hadir':
                                                $status_class = 'status-hadir';
                                                break;
                                            case 'izin':
                                                $status_class = 'status-izin';
                                                break;
                                            case 'sakit':
                                                $status_class = 'status-sakit';
                                                break;
                                            case 'alpa':
                                                $status_class = 'status-alpa';
                                                break;
                                        }
                                        ?>
                                        <span class="badge <?php echo $status_class; ?>" style="padding: 0.3rem 0.6rem; border-radius: 4px; color: white; display: inline-block;">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['keterangan'] ?: '-'); ?></td>
                                    <td class="no-print">
                                        <a href="edit.php?id=<?php echo $row['id']; ?>"><button name="edit" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); width: auto; padding: 0.3rem 0.8rem;">Edit</button></a>
                                        <button onclick="confirmDelete(<?php echo $row['id']; ?>, 'hapus.php')" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); width: auto; padding: 0.3rem 0.8rem;">Hapus</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">Tidak ada data presensi untuk filter ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <style>
        .status-hadir {
            background: #28a745;
        }

        .status-izin {
            background: #ffc107;
            color: #000 !important;
        }

        .status-sakit {
            background: #17a2b8;
        }

        .status-alpa {
            background: #dc3545;
        }

        .badge {
            font-weight: 600;
            font-size: 0.85rem;
        }
    </style>

    <script>
        function confirmDelete(id, page) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = page + '?id=' + id;
                }
            })
        }
    </script>
</body>

</html>