<?php
include '../../includes/db.php';
include '../../includes/auth.php';
check_auth(['admin']);

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM poin_kategori WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Kategori berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus kategori: " . $stmt->error;
    }
    $stmt->close();
}

header("Location: index.php");
exit;
