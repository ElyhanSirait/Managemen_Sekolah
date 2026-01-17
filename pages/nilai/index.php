<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['guru', 'admin'], '../../login.php');

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Fetch Classes taught by this teacher (or all for admin)
if ($role == 'admin') {
    $query = "SELECT jk.kelas_id, jk.mapel_id, k.nama_kelas, mp.nama_mapel, u.nama_lengkap as nama_guru
              FROM jadwal_kelas jk
              JOIN kelas k ON jk.kelas_id = k.id
              JOIN mata_pelajaran mp ON jk.mapel_id = mp.id
              JOIN users u ON jk.guru_id = u.id
              WHERE jk.status = 'aktif'
              GROUP BY jk.kelas_id, jk.mapel_id
              ORDER BY k.nama_kelas, mp.nama_mapel";
} else {
    $query = "SELECT jk.kelas_id, jk.mapel_id, k.nama_kelas, mp.nama_mapel
              FROM jadwal_kelas jk
              JOIN kelas k ON jk.kelas_id = k.id
              JOIN mata_pelajaran mp ON jk.mapel_id = mp.id
              WHERE jk.guru_id = '$user_id' AND jk.status = 'aktif'
              GROUP BY jk.kelas_id, jk.mapel_id
              ORDER BY k.nama_kelas, mp.nama_mapel";
}
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Nilai - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'nilai';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-edit"></i> Input Nilai Siswa</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="report-form-container">
                    <h3><i class="fas fa-list"></i> Daftar Kelas Ajar</h3>
                    <p>Pilih kelas dan mata pelajaran untuk mulai mengisi nilai.</p>
                </div>

                <div class="card-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; margin-top: 1.5rem;">
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <a href="input.php?kelas_id=<?php echo $row['kelas_id']; ?>&mapel_id=<?php echo $row['mapel_id']; ?>" style="text-decoration: none; color: inherit;">
                                <div class="stat-card" style="display: block; transition: transform 0.2s;">
                                    <div class="stat-icon" style="background: linear-gradient(135deg, #3498db, #2980b9); width: 50px; height: 50px; font-size: 1.2rem; margin-bottom: 1rem;">
                                        <i class="fas fa-book-open"></i>
                                    </div>
                                    <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem;"><?php echo $row['nama_kelas']; ?></h3>
                                    <p style="color: #555; font-weight: bold;"><?php echo $row['nama_mapel']; ?></p>
                                    <?php if ($role == 'admin'): ?>
                                        <p style="font-size: 0.8em; color: #888; margin-top: 5px;"><i class="fas fa-chalkboard-teacher"></i> <?php echo $row['nama_guru']; ?></p>
                                    <?php endif; ?>
                                </div>
                            </a>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>Tidak ada jadwal mengajar aktif ditemukan.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>

</html>