<?php
session_start();
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM mata_pelajaran WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Mata pelajaran berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus data: " . $stmt->error;
    }
    $stmt->close();
}

header("Location: index.php");
exit;
