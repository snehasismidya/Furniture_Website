<?php
session_start();
include "database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch existing address
$result = mysqli_query($con, "SELECT * FROM user_address WHERE user_id='$user_id'");
$address = mysqli_fetch_assoc($result);

// Default values
$address_line = $address['address'] ?? '';
$city = $address['city'] ?? '';
$state = $address['state'] ?? '';
$country = $address['country'] ?? '';
$postal_code = $address['postal_code'] ?? '';

// Save Address
if (isset($_POST['save_address'])) {

    $address_line = mysqli_real_escape_string($con, $_POST['address_line']);
    $city = mysqli_real_escape_string($con, $_POST['city']);
    $state = mysqli_real_escape_string($con, $_POST['state']);
    $country = mysqli_real_escape_string($con, $_POST['country']);
    $postal_code = mysqli_real_escape_string($con, $_POST['postal_code']);

    if ($address) {

        $sql = "UPDATE user_address
                SET
                address='$address_line',
                city='$city',
                state='$state',
                country='$country',
                postal_code='$postal_code'
                WHERE user_id='$user_id'";

    } else {

        $sql = "INSERT INTO user_address
                (user_id,address,city,state,country,postal_code)
                VALUES
                ('$user_id','$address_line','$city','$state','$country','$postal_code')";
    }

    if (mysqli_query($con, $sql)) {

        echo "<script>
                alert('Address Updated Successfully!');
                window.location='profile.php';
              </script>";
        exit();

    } else {

        die(mysqli_error($con));

    }
}

include "header.php";
?>

<div class="container mt-5 mb-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow">

<div class="card-header text-white" style="background:#3b5d50;">

<h3 class="mb-0">Manage Address</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label class="form-label">Address</label>

<input
type="text"
name="address_line"
class="form-control"
value="<?php echo htmlspecialchars($address_line); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">City</label>

<input
type="text"
name="city"
class="form-control"
value="<?php echo htmlspecialchars($city); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">State</label>

<input
type="text"
name="state"
class="form-control"
value="<?php echo htmlspecialchars($state); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">Country</label>

<input
type="text"
name="country"
class="form-control"
value="<?php echo htmlspecialchars($country); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">Postal Code</label>

<input
type="text"
name="postal_code"
class="form-control"
value="<?php echo htmlspecialchars($postal_code); ?>"
required>

</div>

<button
type="submit"
name="save_address"
class="btn btn-success">

Save Address

</button>

<a href="profile.php" class="btn btn-secondary">

Back to Profile

</a>

</form>

</div>

</div>

</div>

</div>

</div>

<?php include "footer.php"; ?>