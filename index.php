<?php
include 'includes/db.php';
include 'includes/auth.php';
check_auth([], '');

// Get stats based on role
if ($_SESSION['role'] == 'admin') {
    // Get total students
    $result_siswa = $conn->query("SELECT COUNT(*) as total FROM siswa");
    $total_siswa = $result_siswa->fetch_assoc()['total'];

    // Get total classes
    $result_kelas = $conn->query("SELECT COUNT(*) as total FROM kelas");
    $total_kelas = $result_kelas->fetch_assoc()['total'];

    // Get total teachers (UPDATED for new schema)
    $result_guru = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'guru'");
    $total_guru = $result_guru->fetch_assoc()['total'];

    // Get total subjects
    $result_mapel = $conn->query("SELECT COUNT(*) as total FROM mata_pelajaran");
    $total_mapel = $result_mapel->fetch_assoc()['total'];

    // Get student distribution per class for the graph
    $class_dist_query = "SELECT k.nama_kelas, COUNT(s.id) as count FROM kelas k LEFT JOIN siswa s ON k.id = s.kelas_id GROUP BY k.id ORDER BY k.nama_kelas ASC";
    $class_dist_result = $conn->query($class_dist_query);

    $kelas_labels = [];
    $siswa_counts = [];
    while ($row = $class_dist_result->fetch_assoc()) {
        $kelas_labels[] = $row['nama_kelas'];
        $siswa_counts[] = $row['count'];
    }
} elseif ($_SESSION['role'] == 'guru') {
    // Guru stats
    $guru_id = $_SESSION['user_id'];
    // Count schedules for this guru
    $result_jadwal = $conn->query("SELECT COUNT(*) as total FROM jadwal_kelas WHERE guru_id = '$guru_id'");
    $total_jadwal = $result_jadwal->fetch_assoc()['total'];

    // Count classes taught (distinct)
    $result_kelas_ajar = $conn->query("SELECT COUNT(DISTINCT kelas_id) as total FROM jadwal_kelas WHERE guru_id = '$guru_id'");
    $total_kelas_ajar = $result_kelas_ajar->fetch_assoc()['total'];
} elseif ($_SESSION['role'] == 'siswa') {
    // Siswa stats
    $user_id = $_SESSION['user_id'];
    $siswa_q = $conn->query("SELECT * FROM siswa WHERE user_id = '$user_id'");
    $siswa_data = $siswa_q->fetch_assoc();
}

// Get recent schedule (today)
$hari_ini = date('l'); // English day name
$hari_map = [
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu',
    'Sunday' => 'Minggu'
];
$hari_indonesia = $hari_map[$hari_ini];

// Adjust schedule query based on role
$schedule_query = "SELECT jk.*, k.nama_kelas, mp.nama_mapel, jp.jam_mulai, jp.jam_selesai 
                   FROM jadwal_kelas jk 
                   JOIN kelas k ON jk.kelas_id = k.id 
                   JOIN mata_pelajaran mp ON jk.mapel_id = mp.id 
                   JOIN jam_pelajaran jp ON jk.sesi = jp.sesi AND jk.hari = jp.hari
                   WHERE jk.hari = ?";

if ($_SESSION['role'] == 'guru') {
    $schedule_query .= " AND jk.guru_id = '{$_SESSION['user_id']}'";
} elseif ($_SESSION['role'] == 'siswa') {
    // Assuming we have class_id in session or need to fetch it
    // For now, let's fetch based on the siswa profile linked to user
    $uid = $_SESSION['user_id'];
    $s_check = $conn->query("SELECT kelas_id FROM siswa WHERE user_id = '$uid'");
    if ($s_check->num_rows > 0) {
        $kid = $s_check->fetch_assoc()['kelas_id'];
        $schedule_query .= " AND jk.kelas_id = '$kid'";
    } else {
        $schedule_query .= " AND 1=0"; // No class assigned yet
    }
}

$schedule_query .= " ORDER BY jp.jam_mulai LIMIT 5";

$stmt_jadwal = $conn->prepare($schedule_query);
$stmt_jadwal->bind_param("s", $hari_indonesia);
$stmt_jadwal->execute();
$recent_schedules = $stmt_jadwal->get_result();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Manajemen Sekolah</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "";
        $active_menu = 'dashboard';
        include 'includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                </div>
            </header>

            <div class="dashboard-content">
                <?php
                // Fetch School Info
                $settings = [];
                $res = $conn->query("SELECT * FROM settings");
                while ($row = $res->fetch_assoc()) {
                    $settings[$row['meta_key']] = $row['meta_value'];
                }
                $school_name = $settings['school_name'] ?? 'Manajemen Sekolah';
                $academic_year = $settings['academic_year'] ?? '2024/2025';
                ?>
                <div class="welcome-section" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem; border-radius: 15px; margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h2 style="margin: 0; font-size: 1.8rem;">Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h2>
                        <p style="margin: 0.5rem 0 0; opacity: 0.9;"><?php echo htmlspecialchars($school_name); ?> | Tahun Ajaran: <strong><?php echo htmlspecialchars($academic_year); ?></strong></p>
                    </div>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <div style="text-align: right;">
                            <a href="pages/settings/index.php" style="color: white; text-decoration: none; background: rgba(255,255,255,0.2); padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.9rem;"><i class="fas fa-cog"></i> Pengaturan</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="dashboard-stats">
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $total_siswa; ?></h3>
                                <p>Total Siswa</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-chalkboard"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $total_kelas; ?></h3>
                                <p>Total Kelas</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $total_guru; ?></h3>
                                <p>Total Guru</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $total_mapel; ?></h3>
                                <p>Total Mata Pelajaran</p>
                            </div>
                        </div>
                    <?php elseif ($_SESSION['role'] == 'guru'): ?>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $total_jadwal; ?></h3>
                                <p>Jadwal Mengajar</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $total_kelas_ajar; ?></h3>
                                <p>Kelas Diajar</p>
                            </div>
                        </div>
                    <?php elseif ($_SESSION['role'] == 'siswa'): ?>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $siswa_data['total_poin_prestasi'] ?? 0; ?></h3>
                                <p>Poin Prestasi</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background-color: #e74c3c;">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $siswa_data['total_poin_pelanggaran'] ?? 0; ?></h3>
                                <p>Poin Pelanggaran</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
                    <!-- Graph Section (Admin Only) -->
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <div class="recent-activities" style="flex: 1; min-width: 300px;">
                            <h3><i class="fas fa-chart-pie"></i> Statistik Siswa per Kelas</h3>
                            <canvas id="studentChart"></canvas>
                        </div>

                        <!-- Admin Specific: Recent System Activity -->
                        <div class="recent-activities" style="flex: 1; min-width: 300px; margin-top: 2rem;">
                            <h3><i class="fas fa-history"></i> Aktivitas Sistem Terkini</h3>
                            <div class="activity-list">
                                <?php
                                $log_q = $conn->query("SELECT l.*, u.nama_lengkap FROM activity_logs l LEFT JOIN users u ON l.user_id = u.id ORDER BY l.created_at DESC LIMIT 5");
                                if ($log_q->num_rows > 0):
                                    while ($l = $log_q->fetch_assoc()):
                                ?>
                                        <div class="activity-item">
                                            <i class="fas fa-info-circle" style="color: #3498db;"></i>
                                            <span>
                                                <strong><?php echo htmlspecialchars($l['nama_lengkap'] ?? 'System'); ?></strong>:
                                                <?php echo htmlspecialchars($l['action']); ?> - <?php echo htmlspecialchars($l['description']); ?>
                                                <br><small style="color: #888;"><?php echo date('d/m H:i', strtotime($l['created_at'])); ?></small>
                                            </span>
                                        </div>
                                    <?php endwhile;
                                else: ?>
                                    <p>Belum ada aktivitas.</p>
                                <?php endif; ?>
                            </div>
                            <a href="pages/activity_logs/index.php" style="display: block; text-align: right; margin-top: 10px; font-size: 0.9em;">Lihat Semua &rarr;</a>
                        </div>
                    <?php endif; ?>

                    <!-- Recent Activities -->
                    <div class="recent-activities" style="flex: 1; min-width: 300px;">
                        <h3><i class="fas fa-calendar-day"></i> Jadwal Hari Ini (<?php echo $hari_indonesia; ?>)</h3>
                        <div class="activity-list">
                            <?php if ($recent_schedules->num_rows > 0): ?>
                                <?php while ($row = $recent_schedules->fetch_assoc()): ?>
                                    <div class="activity-item">
                                        <i class="fas fa-clock"></i>
                                        <span><?php echo $row['jam_mulai'] . ' - ' . $row['jam_selesai']; ?> : <strong><?php echo $row['nama_mapel']; ?></strong> (<?php echo $row['nama_kelas']; ?>)</span>
                                        <?php if ($_SESSION['role'] == 'admin'): ?>
                                            <br><small>Guru: <?php
                                                                // Fetch Guru Name
                                                                $gid = $row['guru_id'];
                                                                $gq = $conn->query("SELECT nama_lengkap FROM users WHERE id='$gid'");
                                                                echo ($gq->num_rows > 0) ? $gq->fetch_assoc()['nama_lengkap'] : 'Unknown';
                                                                ?></small>
                                        <?php endif; ?>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p>Tidak ada jadwal pelajaran hari ini.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <?php if ($_SESSION['role'] == 'admin'): ?>
        <script>
            const ctx = document.getElementById('studentChart').getContext('2d');
            const studentChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($kelas_labels); ?>,
                    datasets: [{
                        label: 'Jumlah Siswa',
                        data: <?php echo json_encode($siswa_counts); ?>,
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        </script>
    <?php endif; ?>
</body>

</html>