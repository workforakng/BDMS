<?php
require_once __DIR__ . '/conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: donate_blood.php');
    exit;
}

$required = ['fullname', 'mobileno', 'emailid', 'age', 'gender', 'blood', 'address'];
foreach ($required as $field) {
    if (!isset($_POST[$field]) || trim((string) $_POST[$field]) === '') {
        die('Please fill in all required fields.');
    }
}

$name = trim((string) $_POST['fullname']);
$number = trim((string) $_POST['mobileno']);
$email = trim((string) $_POST['emailid']);
$age = (int) $_POST['age'];
$gender = trim((string) $_POST['gender']);
$blood_group = (int) $_POST['blood'];
$address = trim((string) $_POST['address']);

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $age < 1 || $age > 120) {
    die('Please enter a valid email address and age.');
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

header('Location: home.php');
exit;
?>
