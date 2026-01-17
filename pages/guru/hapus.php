<?php
session_start();
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete from users table (role='guru')
    // Ideally we should check role first for safety, but ID is PK.
    // Constraints should handle related data if ON DELETE CASCADE is set properly in child tables (e.g. jadwal_kelas).
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'guru'");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Data guru berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus data: " . $stmt->error;
    }
    $stmt->close();
}

header("Location: index.php");
exit;
