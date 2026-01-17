<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin', 'guru']);

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    $role = $_SESSION['role'];

    // Security check: Only author or admin can delete
    $announcement = $conn->query("SELECT * FROM pengumuman WHERE id = $id")->fetch_assoc();
    if (!$announcement || ($role != 'admin' && $announcement['penulis_id'] != $user_id)) {
        $_SESSION['error'] = "Anda tidak memiliki akses untuk menghapus pengumuman ini.";
    } else {
        $stmt = $conn->prepare("DELETE FROM pengumuman WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Pengumuman berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus data: " . $conn->error;
        }
    }
}

header("Location: index.php");
exit;
