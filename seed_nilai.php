<?php
include 'includes/db.php';

// Read the SQL file
$sql = file_get_contents('seed_nilai_real.sql');

// Execute multi-query
if ($conn->multi_query($sql)) {
    do {
        // Store first result set
        if ($result = $conn->store_result()) {
            $result->free();
        }
        // Check for more results
    } while ($conn->next_result());
    echo "Database planted successfully!";
} else {
    echo "Error executing SQL: " . $conn->error;
}
