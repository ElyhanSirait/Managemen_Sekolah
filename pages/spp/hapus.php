<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM pembayaran_spp WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Data pembayaran SPP berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus data: " . $conn->error;
    }
}

header("Location: index.php");
exit;
