<?php
session_start();
include '../../includes/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM poin_prestasi WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Data prestasi berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus data: " . $stmt->error;
    }
    $stmt->close();
}

header("Location: index.php");
exit;
