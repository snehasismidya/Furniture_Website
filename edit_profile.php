<?php
session_start();
include "database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Update Profile
if (isset($_POST['update'])) {

    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);

    $update = mysqli_query($con,"
    UPDATE usertable
    SET
        name='$name',
        email='$email'
    WHERE id='$user_id'
    ");

    if($update){
        echo "<script>
        alert('Profile Updated Successfully!');
        window.location='profile.php';
        </script>";
        exit();
    }else{
        echo "<script>alert('Something went wrong!');</script>";
    }
}

// Fetch user details
$user = mysqli_fetch_assoc(mysqli_query($con,"
SELECT * FROM usertable WHERE id='$user_id'
"));

include "header.php";
?>

<div class="container mt-5 mb-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card shadow">

<div class="card-header text-white" style="background:#3b5d50;">
<h3 class="mb-0">Edit Profile</h3>
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>Name</label>
<input
type="text"
name="name"
class="form-control"
value="<?php echo htmlspecialchars($user['name']); ?>"
required>
</div>

<div class="mb-3">
<label>Email</label>
<input
type="email"
name="email"
class="form-control"
value="<?php echo htmlspecialchars($user['email']); ?>"
required>
</div>

<button
type="submit"
name="update"
class="btn btn-success">

Update Profile

</button>

<a href="profile.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

</div>

<?php include "footer.php"; ?>