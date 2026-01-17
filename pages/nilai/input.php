<?php
include '../../includes/db.php';
include '../../includes/auth.php';
include '../../includes/logger.php';
check_auth(['guru', 'admin'], '../../login.php');

$kelas_id = $_GET['kelas_id'];
$mapel_id = $_GET['mapel_id'];

// Fetch Info
$info_q = "SELECT k.nama_kelas, mp.nama_mapel, t.tahun_ajaran, s.id as semester_id
           FROM kelas k 
           JOIN tahun_ajaran t ON k.tahun_ajaran_id = t.id
           JOIN semester s ON t.id = s.tahun_ajaran_id
           JOIN mata_pelajaran mp ON mp.id = '$mapel_id'
           WHERE k.id = '$kelas_id' AND s.status = 'aktif'";
$info_res = $conn->query($info_q);

if ($info_res->num_rows == 0) {
    die("Data kelas/semester aktif tidak ditemukan.");
}
$info = $info_res->fetch_assoc();
$semester_id = $info['semester_id'];

// Handle Save
$success = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tugas = $_POST['tugas']; // Array
    $uts = $_POST['uts'];     // Array
    $uas = $_POST['uas'];     // Array
    $siswa_ids = $_POST['siswa_id']; // Array

    foreach ($siswa_ids as $sid) {
        $val_tugas = floatval($tugas[$sid]);
        $val_uts = floatval($uts[$sid]);
        $val_uas = floatval($uas[$sid]);

        // Calculate Final
        // Formula: 30% Tugas + 30% UTS + 40% UAS
        $final = ($val_tugas * 0.3) + ($val_uts * 0.3) + ($val_uas * 0.4);

        // Determine Grade
        if ($final >= 85) $grade = 'A';
        elseif ($final >= 75) $grade = 'B';
        elseif ($final >= 60) $grade = 'C';
        elseif ($final >= 50) $grade = 'D';
        else $grade = 'E';

        // Check if exists
        $check = $conn->query("SELECT id FROM nilai WHERE siswa_id='$sid' AND mapel_id='$mapel_id' AND semester_id='$semester_id'");

        if ($check->num_rows > 0) {
            // Update
            $stmt = $conn->prepare("UPDATE nilai SET tugas=?, uts=?, uas=?, nilai_akhir=?, grade=? WHERE siswa_id=? AND mapel_id=? AND semester_id=?");
            $stmt->bind_param("dddsdiii", $val_tugas, $val_uts, $val_uas, $final, $grade, $sid, $mapel_id, $semester_id);
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO nilai (siswa_id, mapel_id, semester_id, tugas, uts, uas, nilai_akhir, grade) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiidddds", $sid, $mapel_id, $semester_id, $val_tugas, $val_uts, $val_uas, $final, $grade);
        }
        $stmt->execute();
    }
    logActivity($conn, 'Input Nilai', "Input nilai kelas " . $info['nama_kelas'] . " mapel " . $info['nama_mapel']);
    $success = "Nilai berhasil disimpan!";
}

// Fetch Students and existing Grades
$query = "SELECT s.id, s.nis, s.nama_lengkap, n.tugas, n.uts, n.uas, n.nilai_akhir, n.grade 
          FROM siswa s 
          LEFT JOIN nilai n ON s.id = n.siswa_id AND n.mapel_id = '$mapel_id' AND n.semester_id = '$semester_id'
          WHERE s.kelas_id = '$kelas_id' AND s.status = 'aktif'
          ORDER BY s.nama_lengkap ASC";
$students = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Nilai - <?php echo $info['nama_mapel']; ?></title>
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
                <h1><i class="fas fa-edit"></i> Input Nilai</h1>
                <div class="user-info">
                    <a href="index.php" class="btn-back" style="margin-right: 1rem; color: #555; text-decoration: none;"><i class="fas fa-arrow-left"></i> Kembali</a>
                    <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </header>

            <div class="dashboard-content">
                <?php if ($success): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: '<?php echo $success; ?>',
                                timer: 2000,
                                showConfirmButton: false
                            });
                        });
                    </script>
                <?php endif; ?>

                <div class="report-form-container">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h2><?php echo $info['nama_mapel']; ?></h2>
                            <p>Kelas: <strong><?php echo $info['nama_kelas']; ?></strong> | Tahun Ajaran: <?php echo $info['tahun_ajaran']; ?></p>
                        </div>
                        <button type="submit" form="nilaiForm" style="background: #27ae60;"><i class="fas fa-save"></i> Simpan Semua Nilai</button>
                    </div>
                </div>

                <div class="table-container">
                    <form id="nilaiForm" method="POST">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th style="text-align: center; width: 100px;">Tugas (30%)</th>
                                    <th style="text-align: center; width: 100px;">UTS (30%)</th>
                                    <th style="text-align: center; width: 100px;">UAS (40%)</th>
                                    <th style="text-align: center; width: 80px;">Akhir</th>
                                    <th style="text-align: center; width: 60px;">Grade</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($students->num_rows > 0): ?>
                                    <?php $no = 1;
                                    while ($row = $students->fetch_assoc()): ?>
                                        <tr>
                                            <td style="text-align: center;"><?php echo $no++; ?></td>
                                            <td><?php echo $row['nis']; ?></td>
                                            <td>
                                                <strong><?php echo $row['nama_lengkap']; ?></strong>
                                                <input type="hidden" name="siswa_id[]" value="<?php echo $row['id']; ?>">
                                            </td>
                                            <td>
                                                <input type="number" step="0.1" min="0" max="100" name="tugas[<?php echo $row['id']; ?>]" value="<?php echo $row['tugas'] ?? 0; ?>" class="form-control" style="text-align: center;">
                                            </td>
                                            <td>
                                                <input type="number" step="0.1" min="0" max="100" name="uts[<?php echo $row['id']; ?>]" value="<?php echo $row['uts'] ?? 0; ?>" class="form-control" style="text-align: center;">
                                            </td>
                                            <td>
                                                <input type="number" step="0.1" min="0" max="100" name="uas[<?php echo $row['id']; ?>]" value="<?php echo $row['uas'] ?? 0; ?>" class="form-control" style="text-align: center;">
                                            </td>
                                            <td style="text-align: center; font-weight: bold; background: #f9f9f9;">
                                                <?php echo number_format($row['nilai_akhir'] ?? 0, 1); ?>
                                            </td>
                                            <td style="text-align: center; font-weight: bold;">
                                                <?php
                                                $g = $row['grade'];
                                                $color = ($g == 'A' || $g == 'B') ? '#27ae60' : (($g == 'C') ? '#f39c12' : '#c0392b');
                                                if ($g) echo "<span style='color: $color;'>$g</span>";
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" style="text-align: center;">Tidak ada siswa di kelas ini.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </form>
                </div>

            </div>
        </main>
    </div>
</body>

</html>