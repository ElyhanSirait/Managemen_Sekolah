<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru', 'siswa'], '../../login.php');

$kelas_id = $_GET['kelas_id'] ?? '';
if ($_SESSION['role'] == 'siswa' && !$kelas_id) {
    // Get student class
    $stmt = $conn->prepare("SELECT kelas_id FROM siswa WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $siswa = $stmt->get_result()->fetch_assoc();
    $kelas_id = $siswa['kelas_id'] ?? '';
}

$jadwal = [];
if ($kelas_id) {
    $query = "SELECT j.*, m.nama_mapel, u.nama_lengkap as nama_guru, jp.jam_mulai, jp.jam_selesai 
              FROM jadwal_kelas j 
              JOIN mata_pelajaran m ON j.mapel_id = m.id 
              JOIN users u ON j.guru_id = u.id 
              LEFT JOIN jam_pelajaran jp ON j.sesi = jp.sesi AND j.hari = jp.hari
              WHERE j.kelas_id = ? AND j.status = 'aktif'
              ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), jp.jam_mulai ASC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $kelas_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $jadwal[$row['hari']][] = $row;
    }
}

$kelas_list = $conn->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
$selected_kelas = "";
if ($kelas_id) {
    $c_stmt = $conn->prepare("SELECT nama_kelas FROM kelas WHERE id = ?");
    $c_stmt->bind_param("i", $kelas_id);
    $c_stmt->execute();
    $c_res = $c_stmt->get_result()->fetch_assoc();
    $selected_kelas = $c_res['nama_kelas'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Jadwal Pelajaran - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .jadwal-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .hari-card {
            background: white;
            padding: 1rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-top: 4px solid #3498db;
        }

        .hari-card h3 {
            margin-bottom: 1rem;
            color: #2c3e50;
            border-bottom: 1px solid #eee;
            padding-bottom: 0.5rem;
        }

        .jadwal-item {
            padding: 0.75rem;
            border-bottom: 1px solid #f8f9fa;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .jadwal-item:last-child {
            border-bottom: none;
        }

        .jadwal-info {
            flex: 1;
        }

        .jadwal-time {
            font-weight: 600;
            color: #7f8c8d;
            font-size: 0.85rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = ($_SESSION['role'] == 'siswa') ? 'jadwal_kelas' : 'laporan';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-calendar-alt"></i> Jadwal Pelajaran</h1>
                <div class="user-info">
                    <button onclick="window.print()" class="print-btn" style="background: #34495e;"><i class="fas fa-print"></i> Cetak</button>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <header class="report-header">
                    <h1>JADWAL PELAJARAN KELAS <?php echo strtoupper($selected_kelas); ?></h1>
                    <p>Tahun Ajaran: 2024/2025</p>
                </header>

                <?php if ($_SESSION['role'] != 'siswa'): ?>
                    <div class="report-form-container no-print">
                        <h3><i class="fas fa-filter"></i> Filter Jadwal</h3>
                        <form method="GET" action="" style="display: flex; gap: 1rem; align-items: end;">
                            <div style="flex: 1;">
                                <label>Pilih Kelas:</label>
                                <select name="kelas_id" required onchange="this.form.submit()">
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php while ($k = $kelas_list->fetch_assoc()): ?>
                                        <option value="<?php echo $k['id']; ?>" <?php echo ($kelas_id == $k['id']) ? 'selected' : ''; ?>>
                                            <?php echo $k['nama_kelas']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>

                <?php if ($kelas_id): ?>
                    <div class="jadwal-grid">
                        <?php
                        $hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                        foreach ($hari_list as $hari):
                        ?>
                            <div class="hari-card">
                                <h3><?php echo $hari; ?></h3>
                                <?php if (isset($jadwal[$hari])): ?>
                                    <?php foreach ($jadwal[$hari] as $j): ?>
                                        <div class="jadwal-item">
                                            <div class="jadwal-info">
                                                <strong><?php echo $j['nama_mapel']; ?></strong><br>
                                                <small><?php echo $j['nama_guru']; ?></small>
                                            </div>
                                            <div class="jadwal-time">
                                                <?php echo substr($j['jam_mulai'], 0, 5); ?> - <?php echo substr($j['jam_selesai'], 0, 5); ?>
                                                <br>
                                                <small>R: <?php echo $j['ruangan']; ?></small>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p style="color: #999; font-style: italic; font-size: 0.9rem;">Tidak ada jadwal</p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="form">
                        <p style="text-align: center;">Silakan pilih kelas untuk melihat jadwal.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>

</html>