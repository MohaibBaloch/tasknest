<?php
// config.php

$host = "localhost";
$user = "root"; 
$pass = "";
$dbname = "tasknest_db";

// 1. Connect
$conn = new mysqli($host, $user, $pass, $dbname);

// 2. Check Error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. CRITICAL: Set Charset to utf8mb4
// This allows your chat to save Emojis (😃) and prevents weird symbols like â€™
$conn->set_charset("utf8mb4");

// 4. Start Session Globally
// This ensures $_SESSION['user_id'] is available in every file that includes this config
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>