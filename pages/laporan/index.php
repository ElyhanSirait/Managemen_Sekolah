<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru'], '../../login.php');

$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Laporan - Manajemen Sekolah</title>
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
                <h1><i class="fas fa-chart-bar"></i> Pusat Laporan</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="report-section no-print" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 2rem;">
                    <h2 style="margin-bottom: 1.5rem; color: #2c3e50; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-file-alt" style="color: #3498db;"></i> Laporan Detail
                    </h2>
                    <div class="report-links" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                        <a href="absensi.php" style="text-decoration: none; color: #34495e; padding: 10px; background: #f8f9fa; border-radius: 8px; transition: all 0.3s;"><i class="fas fa-calendar-check" style="width: 25px; color: #3498db;"></i> Laporan Absensi</a>
                        <a href="poin.php" style="text-decoration: none; color: #34495e; padding: 10px; background: #f8f9fa; border-radius: 8px; transition: all 0.3s;"><i class="fas fa-trophy" style="width: 25px; color: #f1c40f;"></i> Laporan Poin</a>
                        <a href="jadwal.php" style="text-decoration: none; color: #34495e; padding: 10px; background: #f8f9fa; border-radius: 8px; transition: all 0.3s;"><i class="fas fa-clock" style="width: 25px; color: #9b59b6;"></i> Laporan Jadwal</a>
                        <a href="siswa.php" style="text-decoration: none; color: #34495e; padding: 10px; background: #f8f9fa; border-radius: 8px; transition: all 0.3s;"><i class="fas fa-users" style="width: 25px; color: #2ecc71;"></i> Laporan Data Siswa</a>
                    </div>
                </div>

                <div class="report-section no-print" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <h2 style="margin-bottom: 1.5rem; color: #2c3e50; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-chart-line" style="color: #e67e22;"></i> Analisis & Statistik
                    </h2>
                    <div class="report-links" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                        <a href="ranking.php" style="text-decoration: none; color: #34495e; padding: 10px; background: #f8f9fa; border-radius: 8px; transition: all 0.3s;"><i class="fas fa-trophy" style="width: 25px; color: #e74c3c;"></i> Ranking Siswa</a>
                        <a href="guru.php" style="text-decoration: none; color: #34495e; padding: 10px; background: #f8f9fa; border-radius: 8px; transition: all 0.3s;"><i class="fas fa-chalkboard-teacher" style="width: 25px; color: #1abc9c;"></i> Kinerja Guru</a>
                        <a href="statistik_kelas.php" style="text-decoration: none; color: #34495e; padding: 10px; background: #f8f9fa; border-radius: 8px; transition: all 0.3s;"><i class="fas fa-chart-pie" style="width: 25px; color: #e67e22;"></i> Statistik Kelas</a>
                        <a href="rekap_absensi.php" style="text-decoration: none; color: #34495e; padding: 10px; background: #f8f9fa; border-radius: 8px; transition: all 0.3s;"><i class="fas fa-clipboard-list" style="width: 25px; color: #34495e;"></i> Rekap Absensi</a>
                        <a href="sebaran_mapel.php" style="text-decoration: none; color: #34495e; padding: 10px; background: #f8f9fa; border-radius: 8px; transition: all 0.3s;"><i class="fas fa-project-diagram" style="width: 25px; color: #9b59b6;"></i> Sebaran Mapel</a>
                        <a href="status_siswa.php" style="text-decoration: none; color: #34495e; padding: 10px; background: #f8f9fa; border-radius: 8px; transition: all 0.3s;"><i class="fas fa-user-tag" style="width: 25px; color: #7f8c8d;"></i> Status Siswa</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>