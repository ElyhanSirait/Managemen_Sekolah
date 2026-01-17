<?php
include 'includes/db.php';

echo "Starting Auth Schema Update...\n";

// 1. Create Admin Table
$sql_admin = "CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL
)";

if ($conn->query($sql_admin) === TRUE) {
    echo "Table 'admin' created or checks out.\n";
} else {
    echo "Error creating table 'admin': " . $conn->error . "\n";
}

// 2. Add password column to Guru
$check_guru = $conn->query("SHOW COLUMNS FROM guru LIKE 'password'");
if ($check_guru->num_rows == 0) {
    $sql_alter_guru = "ALTER TABLE guru ADD COLUMN password VARCHAR(255) DEFAULT NULL";
    if ($conn->query($sql_alter_guru) === TRUE) {
        echo "Added 'password' column to 'guru'.\n";
    } else {
        echo "Error altering 'guru': " . $conn->error . "\n";
    }
} else {
    echo "'password' column already exists in 'guru'.\n";
}

// 3. Add password column to Siswa
$check_siswa = $conn->query("SHOW COLUMNS FROM siswa LIKE 'password'");
if ($check_siswa->num_rows == 0) {
    $sql_alter_siswa = "ALTER TABLE siswa ADD COLUMN password VARCHAR(255) DEFAULT NULL";
    if ($conn->query($sql_alter_siswa) === TRUE) {
        echo "Added 'password' column to 'siswa'.\n";
    } else {
        echo "Error altering 'siswa': " . $conn->error . "\n";
    }
} else {
    echo "'password' column already exists in 'siswa'.\n";
}

// 4. Seed Default Admin
$admin_user = 'admin';
$admin_pass = 'admin123'; // Plain text for simplicity as requested, but ideally hashed
// For "simple", let's stick to simple comparison or basic hash. 
// Let's use MD5 for simplicity in this legacy/simple context, OR preferably password_hash (bcrypt) which is standard PHP.
// I'll use password_hash to be safe but keep it simple to invoke.

$admin_pass_hash = password_hash($admin_pass, PASSWORD_DEFAULT);
$admin_nama = 'Administrator';

$check_admin_exist = $conn->query("SELECT id FROM admin WHERE username = '$admin_user'");
if ($check_admin_exist->num_rows == 0) {
    $stmt = $conn->prepare("INSERT INTO admin (username, password, nama) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $admin_user, $admin_pass_hash, $admin_nama);
    if ($stmt->execute()) {
        echo "Default admin created. User: $admin_user, Pass: $admin_pass\n";
    } else {
        echo "Error creating default admin: " . $stmt->error . "\n";
    }
} else {
    echo "Default admin already exists.\n";
}

// 5. Update Existing Guru and Siswa with default passwords if null
$default_pass = '123456';
$default_pass_hash = password_hash($default_pass, PASSWORD_DEFAULT);

$conn->query("UPDATE guru SET password = '$default_pass_hash' WHERE password IS NULL OR password = ''");
echo "Updated empty guru passwords to '$default_pass'.\n";

$conn->query("UPDATE siswa SET password = '$default_pass_hash' WHERE password IS NULL OR password = ''");
echo "Updated empty siswa passwords to '$default_pass'.\n";

echo "Auth Schema Update Complete.\n";
