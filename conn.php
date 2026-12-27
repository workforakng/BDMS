<?php
// Database connection settings come from the environment when set (see docker-compose.yml),
// with the original XAMPP defaults as a fallback for local installs.
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';
$db_name = getenv('DB_NAME') ?: 'blood_donation';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name) or die('Connection error');
mysqli_set_charset($conn, 'utf8mb4');
?>
