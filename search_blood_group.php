<?php
require_once __DIR__ . '/helpers.php';
include 'conn.php';

$bg = (int) ($_POST['blood'] ?? 0);
$stmt = mysqli_prepare($conn, 'select * from donor_details join blood on donor_details.donor_blood = blood.blood_id where donor_blood = ? order by rand() limit 5');
mysqli_stmt_bind_param($stmt, 'i', $bg);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="row">
        <div class="col-lg-4 col-sm-6 portfolio-item" ><br>
        <div class="card" style="width:300px">
            <img class="card-img-top" src="image\blood_drop_logo.jpg" alt="Card image" style="width:100%;height:300px">
            <div class="card-body">
              <h3 class="card-title"><?php echo e($row['donor_name']); ?></h3>
              <p class="card-text">
                <b>Blood Group : </b> <b><?php echo e($row['blood_group']); ?></b><br>
                <b>Mobile No. : </b> <?php echo e($row['donor_number']); ?><br>
                <b>Gender : </b><?php echo e($row['donor_gender']); ?><br>
                <b>Age : </b><?php echo e($row['donor_age']); ?><br>
                <b>Address : </b><?php echo e($row['donor_address']); ?><br>
              </p>

            </div>
          </div>
        </div>
        </div>
        <?php
    }
} else {
    echo '<div class="alert alert-danger">No Donor Found For your search Blood group </div>';
}
mysqli_stmt_close($stmt);
?>
