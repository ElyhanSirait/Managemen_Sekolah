<?php
// Database connection using MySQLi

$host = 'localhost'; // Change if your MySQL server is on a different host
$user = 'root'; // Default MySQL user, change if necessary
$password = ''; // Default password is empty, change if set
$dbname = 'managemen_sekolah';

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");
