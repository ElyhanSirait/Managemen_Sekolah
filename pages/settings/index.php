<?php
include '../../includes/db.php';
include '../../includes/auth.php';
include '../../includes/logger.php';
check_auth(['admin'], '../../login.php');

$success = '';
$error = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key != 'submit') {
            // Check if key exists
            $check = $conn->query("SELECT id FROM settings WHERE meta_key = '$key'");
            if ($check->num_rows > 0) {
                // Update
                $stmt = $conn->prepare("UPDATE settings SET meta_value = ? WHERE meta_key = ?");
                $stmt->bind_param("ss", $value, $key);
                $stmt->execute();
            } else {
                // Insert (Optional, but good for new keys)
                $stmt = $conn->prepare("INSERT INTO settings (meta_key, meta_value) VALUES (?, ?)");
                $stmt->bind_param("ss", $key, $value);
                $stmt->execute();
            }
        }
    }
    logActivity($conn, 'Update Settings', 'Mengubah pengaturan sistem');
    $success = "Pengaturan berhasil disimpan!";
}

// Fetch all settings
$settings = [];
$res = $conn->query("SELECT * FROM settings");
while ($row = $res->fetch_assoc()) {
    $settings[$row['meta_key']] = $row['meta_value'];
}

// Helper to safely get setting
function get_setting($key, $default = '', $settings_array)
{
    return isset($settings_array[$key]) ? htmlspecialchars($settings_array[$key]) : $default;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Sistem - Manajemen Sekolah</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php
        $path_to_root = "../../";
        $active_menu = 'settings';
        include '../../includes/sidebar.php';
        ?>

        <main class="main-content">
            <header class="top-header">
                <h1><i class="fas fa-cogs"></i> Pengaturan Sistem</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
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
                    <h3>Identitas Sekolah</h3>
                    <form method="POST" class="form" style="box-shadow: none; padding: 0;">
                        <div class="form-group">
                            <label>Nama Sekolah</label>
                            <input type="text" name="school_name" value="<?php echo get_setting('school_name', '', $settings); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat Sekolah</label>
                            <textarea name="school_address" rows="3"><?php echo get_setting('school_address', '', $settings); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Nama Kepala Sekolah</label>
                            <input type="text" name="headmaster_name" value="<?php echo get_setting('headmaster_name', '', $settings); ?>">
                        </div>

                        <h3 style="margin-top: 2rem; margin-bottom: 1rem; color: #444;">Periode Aktif</h3>
                        <div class="form-group">
                            <label>Tahun Ajaran Aktif</label>
                            <input type="text" name="academic_year" value="<?php echo get_setting('academic_year', '', $settings); ?>" placeholder="YYYY/YYYY">
                            <small>Pastikan format sesuai dengan data Tahun Ajaran.</small>
                        </div>

                        <button type="submit" name="submit" style="margin-top: 1rem;"><i class="fas fa-save"></i> Simpan Pengaturan</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>