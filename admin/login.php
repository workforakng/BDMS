<?php
session_start();
require_once __DIR__ . '/../conn.php';
require_once __DIR__ . '/../helpers.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $stmt = mysqli_prepare($conn, 'SELECT admin_id, admin_username, admin_password FROM admin_info WHERE admin_username = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    $ok = false;
    if ($row) {
        $stored = (string) $row['admin_password'];
        $is_hash = str_starts_with($stored, '$2y$') || str_starts_with($stored, '$argon2');
        $ok = $is_hash ? password_verify($password, $stored) : hash_equals($stored, $password);
        if ($ok && !$is_hash) {
            // Upgrade a legacy plain-text password on first successful login.
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            $upd = mysqli_prepare($conn, 'UPDATE admin_info SET admin_password = ? WHERE admin_id = ?');
            mysqli_stmt_bind_param($upd, 'si', $new_hash, $row['admin_id']);
            mysqli_stmt_execute($upd);
            mysqli_stmt_close($upd);
        }
    }
    if ($ok) {
        session_regenerate_id(true);
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $row['admin_username'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Username and Password are not matched!';
}
?>
<html>

<head>  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script></head>
<body background="admin_image\blood-cells.jpg">


  <form class="" action="login.php" method="post">

    <div class="container" style="margin-top:200px;">
      <div class="row justify-content-center">
          <div class="col-lg-6">
              <h1 class="mt-4 mb-3" style="color:#D2F015 ;">
                  Blood Bank & Management
                  <br>Admin Login Portal
                </h1>

            </div>
      </div>
      <div class="card" style="height:250px; background-image:url('admin_image/glossy1.jpg');">
          <div class="card-body">

      <div class="row justify-content-lg-center justify-content-mb-center" >
      <div class="col-lg-6 mb-6 ">
      <div class="font-italic" style="font-weight:bold">Username<span style="color:red">*</span></div>
      <div><input type="text" name="username" placeholder="Enter your username" class="form-control" value="" required></div>
    </div>
    </div>
    <div class="row justify-content-lg-center justify-content-mb-center">
    <div class="col-lg-6 mb-6 "><br>
    <div class="font-italic"style="font-weight:bold">Password<span style="color:red">*</span></div>
    <div><input type="password" name="password" placeholder="Enter your Password" class="form-control" value="" required></div>
    </div>
  </div>
  <div class="row justify-content-lg-center justify-content-mb-center">
    <div class="col-lg-4 mb-4 " style="text-align:center"><br>
    <div><input type="submit" name="login" class="btn btn-primary" value="LOGIN" style="cursor:pointer"></div>
    </div>
  </div>
    </div>
  </div></div>
<br>
  <?php if ($error !== ''): ?>
    <div class="alert alert-danger" style="font-weight:bold"><?php echo e($error); ?></div>
  <?php endif; ?>
 </form>
</body>
</html>
