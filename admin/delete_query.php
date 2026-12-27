<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../conn.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    http_response_code(403);
    die('Please login first.');
}

$que_id = (int) ($_GET['id'] ?? 0);
if ($que_id > 0) {
    $stmt = mysqli_prepare($conn, 'DELETE FROM contact_query WHERE query_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $que_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
header('Location: query.php');
exit;
?>
