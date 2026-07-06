<?php
session_start();
include "database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$userQuery = mysqli_query($con, "SELECT * FROM usertable WHERE id='$user_id'");
$user = mysqli_fetch_assoc($userQuery);


// Fetch address
$addressQuery = mysqli_query($con, "SELECT * FROM user_address WHERE user_id='$user_id'");
$address = mysqli_fetch_assoc($addressQuery);

include "header.php";
?>

<style>
.profile-section{
    background:#f8f9fa;
    padding:60px 0;
    min-height:100vh;
}
.profile-card{
    background:#fff;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.1);
    overflow:hidden;
}
.profile-header{
    background:#3b5d50;
    color:#fff;
    text-align:center;
    padding:40px 20px;
}
.profile-avatar{
    width:120px;
    height:120px;
    border-radius:50%;
    background:#fff;
    color:#3b5d50;
    font-size:60px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    margin-bottom:15px;
}
.info-box{
    padding:30px;
}
.info-box h5{
    color:#3b5d50;
    margin-bottom:20px;
    border-bottom:2px solid #eee;
    padding-bottom:10px;
}
.action-btn{
    margin-bottom:15px;
}
</style>

<div class="profile-section">

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="profile-card">

<div class="profile-header">
   

<?php
$image = "uploads/profile/default.png";

if (is_array($user) && isset($user['profile_image']) && !empty($user['profile_image'])) {
    $image = "uploads/profile/" . $user['profile_image'];
}
?>

<img
id="previewImage"
src="<?php echo $image; ?>"
style="
width:140px;
height:140px;
border-radius:50%;
object-fit:cover;
border:5px solid #fff;
box-shadow:0 5px 15px rgba(0,0,0,.25);
margin-bottom:15px;
">

<h3><?php echo htmlspecialchars($user['name']); ?></h3>

<p><?php echo htmlspecialchars($user['email']); ?></p>

<form action="upload_profile_image.php" method="POST" enctype="multipart/form-data" class="mt-3">

<input
type="file"
name="profile_image"
id="profileImage"
class="form-control mb-3"
accept="image/*"
required>

<button
type="submit"
name="upload"
class="btn btn-light">

📷 Change Picture

</button>

<a
href="remove_profile_image.php"
class="btn btn-danger">

🗑 Remove Picture

</a>

</form>

</div>

<div class="info-box">

<h5>Personal Information</h5>

<p><strong>Name :</strong> <?php echo htmlspecialchars($user['name']); ?></p>

<p><strong>Email :</strong> <?php echo htmlspecialchars($user['email']); ?></p>

<hr>

<h5>Saved Address</h5>

<?php if($address){ ?>

<p>
<?php echo htmlspecialchars($address['address']); ?><br>
<?php echo htmlspecialchars($address['city']); ?><br>
<?php echo htmlspecialchars($address['state']); ?><br>
<?php echo htmlspecialchars($address['country']); ?><br>
<?php echo htmlspecialchars($address['postal_code']); ?>
</p>

<?php } else { ?>

<p class="text-danger">No address added.</p>

<?php } ?>

<hr>

<h5>Account</h5>

<a href="edit_profile.php" class="btn btn-primary w-100 action-btn">
📝 Edit Profile
</a>

<a href="manage_address.php" class="btn btn-warning w-100 action-btn">
    📍 Manage Address
</a>

<a href="my_orders.php" class="btn btn-success w-100 action-btn">
📦 My Orders
</a>

<a href="change_password.php" class="btn btn-info w-100 action-btn">
🔒 Change Password
</a>

<a href="logout.php" class="btn btn-danger w-100">
🚪 Logout
</a>

</div>

</div>

</div>

</div>

</div>

</div>
<script>
document.getElementById("profileImage").addEventListener("change", function(e){

    const file = e.target.files[0];

    if(file){

        const reader = new FileReader();

        reader.onload = function(event){

            document.getElementById("previewImage").src = event.target.result;

        }

        reader.readAsDataURL(file);

    }

});
</script>

<?php include "footer.php"; ?>