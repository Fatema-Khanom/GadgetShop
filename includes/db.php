<?php
// Database connection — update these constants for your environment
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gadgetshop');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Database connection error: ' . $conn->connect_error);
}

// simple helper
function esc($s){ global $conn; return htmlspecialchars($conn->real_escape_string($s)); }
