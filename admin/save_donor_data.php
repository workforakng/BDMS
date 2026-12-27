<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../conn.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add_donor.php');
    exit;
}

$name = trim((string) ($_POST['fullname'] ?? ''));
$number = trim((string) ($_POST['mobileno'] ?? ''));
$email = trim((string) ($_POST['emailid'] ?? ''));
$age = (int) ($_POST['age'] ?? 0);
$gender = trim((string) ($_POST['gender'] ?? ''));
$blood_group = (int) ($_POST['blood'] ?? 0);
$address = trim((string) ($_POST['address'] ?? ''));

if ($name === '' || $number === '' || $blood_group <= 0 || $age < 1 || $age > 120) {
    die('Please fill in all required fields.');
}

$stmt = mysqli_prepare(
    $conn,
    'INSERT INTO donor_details (donor_name, donor_number, donor_mail, donor_age, donor_gender, donor_blood, donor_address)
     VALUES (?, ?, ?, ?, ?, ?, ?)'
);
mysqli_stmt_bind_param($stmt, 'sssisss', $name, $number, $email, $age, $gender, $blood_group, $address);
mysqli_stmt_execute($stmt) or die('query unsuccessful.');
mysqli_stmt_close($stmt);
mysqli_close($conn);

header('Location: donor_list.php');
exit;
?>
