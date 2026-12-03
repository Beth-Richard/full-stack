<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', '2460882');
define('DB_PASS', 'Oghenevwegba@60');
define('DB_NAME', 'db2460882');

// Connect to database
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_errno) {
    die("❌ Database connection failed: " . $mysqli->connect_error);
}

// Set proper encoding
$mysqli->set_charset("utf8mb4");
?>
