<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../conn.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    http_response_code(403);
    die('Please login first.');
}

$donor_id = (int) ($_GET['id'] ?? 0);
if ($donor_id > 0) {
    $stmt = mysqli_prepare($conn, 'DELETE FROM donor_details WHERE donor_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $donor_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
header('Location: donor_list.php');
exit;
?>
