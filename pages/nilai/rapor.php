<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru', 'siswa'], '../../login.php');

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$id_siswa = '';

// Determine Target Student
if ($role == 'siswa') {
    // Get Siswa ID from User ID
    $q = $conn->query("SELECT id FROM siswa WHERE user_id = '$user_id'");
    if ($q->num_rows > 0) {
        $id_siswa = $q->fetch_assoc()['id'];
    } else {
        die("Profil siswa tidak ditemukan.");
    }
} else {
    // Admin/Guru must provide siswa_id
    $id_siswa = $_GET['siswa_id'] ?? '';
    if (empty($id_siswa)) {
        die("ID Siswa diperlukan.");
    }
}

// Fetch Active Semester
$sem_q = $conn->query("SELECT id, semester, tahun_ajaran_id FROM semester WHERE status = 'aktif' LIMIT 1");
if ($sem_q->num_rows == 0) die("Tidak ada semester aktif.");
$sem = $sem_q->fetch_assoc();
$semester_id = $sem['id'];

// Fetch Student Profile & Class Info
$profile_q = "SELECT s.*, k.nama_kelas, t.tahun_ajaran 
              FROM siswa s
              LEFT JOIN kelas k ON s.kelas_id = k.id 
              LEFT JOIN tahun_ajaran t ON k.tahun_ajaran_id = t.id
              WHERE s.id = '$id_siswa'";
$profile = $conn->query($profile_q)->fetch_assoc();

// Fetch Grades
$nilai_q = "SELECT n.*, mp.nama_mapel, mp.kode_mapel, mp.kategori
            FROM nilai n 
            JOIN mata_pelajaran mp ON n.mapel_id = mp.id
            WHERE n.siswa_id = '$id_siswa' AND n.semester_id = '$semester_id'";
$nilai_res = $conn->query($nilai_q);

// Fetch Attendance Summary using Subqueries
$abs_q = "SELECT 
            (SELECT COUNT(*) FROM absensi WHERE siswa_id='$id_siswa' AND status='Hadir' AND MONTH(tanggal) BETWEEN 1 AND 12) as hadir,
            (SELECT COUNT(*) FROM absensi WHERE siswa_id='$id_siswa' AND status='Sakit' AND MONTH(tanggal) BETWEEN 1 AND 12) as sakit,
            (SELECT COUNT(*) FROM absensi WHERE siswa_id='$id_siswa' AND status='Izin' AND MONTH(tanggal) BETWEEN 1 AND 12) as izin,
            (SELECT COUNT(*) FROM absensi WHERE siswa_id='$id_siswa' AND status='Alpa' AND MONTH(tanggal) BETWEEN 1 AND 12) as alpa";
$absensi = $conn->query($abs_q)->fetch_assoc();

// Fetch Extracurriculars from Aktivitas Siswa
$ekskul_q = "SELECT * FROM aktivitas_siswa WHERE siswa_id='$id_siswa' AND jenis_aktivitas='Eskul'";
$ekskul_res = $conn->query($ekskul_q);

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil Belajar - <?php echo $profile['nama_lengkap']; ?></title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .rapor-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            border-bottom: 3px double #333;
            padding-bottom: 1rem;
        }

        .rapor-info table {
            width: 100%;
            border: none;
        }

        .rapor-info td {
            padding: 5px;
            border: none;
        }

        @media print {

            .sidebar,
            .top-header,
            .no-print {
                display: none;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'nilai';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header no-print">
                <h1><i class="fas fa-file-alt"></i> Rapor Siswa</h1>
                <div class="user-info">
                    <button onclick="window.print()" class="print-btn" style="background: #34495e;"><i class="fas fa-print"></i> Cetak Rapor</button>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content" style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">

                <!-- Rapor Header -->
                <div class="rapor-header">
                    <div style="flex: 1;">
                        <h2 style="margin: 0;">LAPORAN HASIL BELAJAR</h2>
                        <h3 style="margin: 5px 0; font-weight: normal;">SMA NEGERI 1 MAJU JAYA</h3>
                        <p style="margin: 0; font-size: 0.9em;">Jl. Pendidikan No. 123</p>
                    </div>
                    <div class="rapor-info" style="flex: 1; text-align: left;">
                        <table>
                            <tr>
                                <td width="150">Nama Siswa</td>
                                <td>: <strong><?php echo $profile['nama_lengkap']; ?></strong></td>
                            </tr>
                            <tr>
                                <td>NIS / NISN</td>
                                <td>: <?php echo $profile['nis'] . ' / ' . $profile['nisn']; ?></td>
                            </tr>
                            <tr>
                                <td>Kelas / Semester</td>
                                <td>: <?php echo $profile['nama_kelas']; ?> / <?php echo $sem['semester']; ?></td>
                            </tr>
                            <tr>
                                <td>Tahun Ajaran</td>
                                <td>: <?php echo $profile['tahun_ajaran']; ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Academic Grades -->
                <h3 style="border-bottom: 2px solid #eee; padding-bottom: 5px;">A. Capaian Kompetensi</h3>
                <div class="table-container">
                    <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
                        <thead>
                            <tr style="background: #f8f9fa;">
                                <th style="border: 1px solid #ddd; padding: 8px; text-align: center; width: 50px;">No</th>
                                <th style="border: 1px solid #ddd; padding: 8px;">Mata Pelajaran</th>
                                <th style="border: 1px solid #ddd; padding: 8px; text-align: center; width: 80px;">KBM</th>
                                <th style="border: 1px solid #ddd; padding: 8px; text-align: center; width: 80px;">Nilai</th>
                                <th style="border: 1px solid #ddd; padding: 8px; text-align: center; width: 60px;">Predikat</th>
                                <th style="border: 1px solid #ddd; padding: 8px;">Deskripsi Kemajuan Belajar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($nilai_res->num_rows > 0): ?>
                                <?php $no = 1;
                                while ($row = $nilai_res->fetch_assoc()): ?>
                                    <tr>
                                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;"><?php echo $no++; ?></td>
                                        <td style="border: 1px solid #ddd; padding: 8px;"><?php echo $row['nama_mapel']; ?></td>
                                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">75</td>
                                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; font-weight: bold;"><?php echo round($row['nilai_akhir']); ?></td>
                                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;"><?php echo $row['grade']; ?></td>
                                        <td style="border: 1px solid #ddd; padding: 8px; font-size: 0.9em;"><?php echo $row['deskripsi']; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="border: 1px solid #ddd; padding: 20px; text-align: center;">Belum ada data nilai semester ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Extracurriculars -->
                <h3 style="border-bottom: 2px solid #eee; padding-bottom: 5px; margin-top: 2rem;">B. Kegiatan Ekstrakurikuler</h3>
                <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
                    <thead>
                        <tr style="background: #f8f9fa;">
                            <th style="border: 1px solid #ddd; padding: 8px; width: 50px; text-align: center;">No</th>
                            <th style="border: 1px solid #ddd; padding: 8px;">Kegiatan Ekstrakurikuler</th>
                            <th style="border: 1px solid #ddd; padding: 8px; text-align: center;">Predikat</th>
                            <th style="border: 1px solid #ddd; padding: 8px;">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($ekskul_res->num_rows > 0): ?>
                            <?php $no = 1;
                            while ($row = $ekskul_res->fetch_assoc()): ?>
                                <tr>
                                    <td style="border: 1px solid #ddd; padding: 8px; text-align: center;"><?php echo $no++; ?></td>
                                    <td style="border: 1px solid #ddd; padding: 8px;"><?php echo $row['deskripsi']; ?></td>
                                    <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">B</td>
                                    <td style="border: 1px solid #ddd; padding: 8px;"><?php echo $row['status']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="border: 1px solid #ddd; padding: 8px; text-align: center;">Tidak ada data ekstrakurikuler.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <!-- Attendance -->
                <h3 style="border-bottom: 2px solid #eee; padding-bottom: 5px; margin-top: 2rem;">C. Ketidakhadiran</h3>
                <div style="width: 400px;">
                    <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
                        <tr>
                            <td style="border: 1px solid #ddd; padding: 8px;">Sakit</td>
                            <td style="border: 1px solid #ddd; padding: 8px; text-align: center;"><?php echo $absensi['sakit']; ?> hari</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #ddd; padding: 8px;">Izin</td>
                            <td style="border: 1px solid #ddd; padding: 8px; text-align: center;"><?php echo $absensi['izin']; ?> hari</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #ddd; padding: 8px;">Tanpa Keterangan</td>
                            <td style="border: 1px solid #ddd; padding: 8px; text-align: center;"><?php echo $absensi['alpa']; ?> hari</td>
                        </tr>
                    </table>
                </div>

                <!-- Signatures -->
                <div style="display: flex; justify-content: space-between; margin-top: 4rem; padding: 0 2rem;">
                    <div style="text-align: center;">
                        <p>Orang Tua/Wali,</p>
                        <br><br><br>
                        <p>___________________</p>
                    </div>
                    <div style="text-align: center;">
                        <p>Jakarta, <?php echo date('d F Y'); ?></p>
                        <p>Wali Kelas,</p>
                        <br><br><br>
                        <p><strong>Budi Santoso, S.Pd</strong></p>
                        <p>NIP. 19800101 200501 1 001</p>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>

</html>