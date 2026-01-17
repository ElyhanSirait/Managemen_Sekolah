<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function check_auth($allowed_roles = [], $root_path = '../../')
{
    if (!isset($_SESSION['role'])) {
        // Redirect to login if not logged in
        // Determine depth to find login.php
        $depth = count(explode(DIRECTORY_SEPARATOR, getcwd())) - count(explode(DIRECTORY_SEPARATOR, __DIR__)) + 1;
        // This path logic might be flaky. Safer to assume standard structure.
        // If called from pages/guru/index.php, we are in pages/guru.
        // includes is in root/includes.
        // Root is ../../

        // Simple relative path guess based on typical location
        header("Location: " . $root_path . "login.php");
        exit;
    }

    if (!empty($allowed_roles)) {
        if (!in_array($_SESSION['role'], $allowed_roles)) {
            // Access denied
            echo "<div style='display:flex; justify-content:center; align-items:center; height:100vh; flex-direction:column; font-family:sans-serif;'>
                    <h1 style='color:red;'>403 Akses Ditolak</h1>
                    <p>Anda tidak memiliki izin untuk mengakses halaman ini.</p>
                    <a href='javascript:history.back()'>Kembali</a>
                  </div>";
            exit;
        }
    }
}
