<?php
include 'includes/db.php';

function run_sql_file($conn, $filename) {
    if (!file_exists($filename)) return false;
    $sql = file_get_contents($filename);
    if ($conn->multi_query($sql)) {
        do {
            if ($result = $conn->store_result()) $result->free();
        } while ($conn->next_result());
        return true;
    }
    return false;
}

echo "Seeding Main Database...\n";
if (run_sql_file($conn, 'database_seeding_v3.sql')) {
    echo "Main Database seeded successfully.\n";
} else {
    echo "Error seeding Main Database: " . $conn->error . "\n";
}

echo "Seeding Nilai...\n";
// Re-connect to ensure sync
$conn->close();
include 'includes/db.php';

if (run_sql_file($conn, 'seed_nilai_real.sql')) {
    echo "Nilai seeded successfully.\n";
} else {
    echo "Error seeding Nilai: " . $conn->error . "\n";
}
?>
