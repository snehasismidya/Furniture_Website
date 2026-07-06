<?php
session_start();
include "database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['change_password'])){

    $current_password = mysqli_real_escape_string($con,$_POST['current_password']);
    $new_password = mysqli_real_escape_string($con,$_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($con,$_POST['confirm_password']);

    // Get current password
    $result = mysqli_query($con,"SELECT * FROM usertable WHERE id='$user_id'");
    $user = mysqli_fetch_assoc($result);

    if($user['password'] != $current_password){

        echo "<script>alert('Current Password is Incorrect!');</script>";

    }elseif($new_password != $confirm_password){

        echo "<script>alert('New Password and Confirm Password do not match!');</script>";

    }else{

        $update = mysqli_query($con,"
        UPDATE usertable
        SET
        password='$new_password',
        confirmpassword='$confirm_password'
        WHERE id='$user_id'
        ");

        if($update){

            echo "<script>
            alert('Password Changed Successfully!');
            window.location='profile.php';
            </script>";

        }else{

            echo "<script>alert('Something went wrong!');</script>";

        }

    }

}

include "header.php";
?>

<div class="container mt-5 mb-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header text-white" style="background:#3b5d50;">

<h3 class="mb-0">Change Password</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Current Password</label>

<input
type="password"
name="current_password"
class="form-control"
required>

</div>

<div class="mb-3">

<label>New Password</label>

<input
type="password"
name="new_password"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Confirm New Password</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

<button
type="submit"
name="change_password"
class="btn btn-success">

Change Password

</button>

<a href="profile.php" class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

</div>

<?php include "footer.php"; ?>