<?php
session_start();
include "database.php";

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle form submission for product ID and quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['quantity'])) {
    $product_id = mysqli_real_escape_string($con, $_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    // Store product ID and quantity in session
    $_SESSION['product_id'] = $product_id;
    $_SESSION['quantity'] = $quantity;
}

// Fetch user's existing address (if any)
$sql = "SELECT * FROM user_address WHERE user_id = $user_id";
$result = mysqli_query($con, $sql);
$address = mysqli_fetch_assoc($result);

// Initialize variables for form fields
$address_line = $address['address'] ?? '';
$city = $address['city'] ?? '';
$state = $address['state'] ?? '';
$country = $address['country'] ?? '';
$postal_code = $address['postal_code'] ?? '';

// Handle address form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['address_line'], $_POST['city'], $_POST['state'], $_POST['country'], $_POST['postal_code'])) {
    $address_line = mysqli_real_escape_string($con, $_POST['address_line']);
    $city = mysqli_real_escape_string($con, $_POST['city']);
    $state = mysqli_real_escape_string($con, $_POST['state']);
    $country = mysqli_real_escape_string($con, $_POST['country']);
    $postal_code = mysqli_real_escape_string($con, $_POST['postal_code']);

    // Check if the user already has an address
    if ($address) {
        // Update existing address
        $sql = "UPDATE user_address SET address = '$address_line', city = '$city', state = '$state', country = '$country', postal_code = '$postal_code' WHERE user_id = $user_id";
    } else {
        // Insert new address
        $sql = "INSERT INTO user_address (user_id, address, city, state, country, postal_code) VALUES ($user_id, '$address_line', '$city', '$state', '$country', '$postal_code')";
    }

    if (mysqli_query($con, $sql)) {
        // Address added/updated successfully, redirect to payment page
        header("Location: payment.php?quantity=".$quantity);
        exit();
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add/Edit Address</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1 class="mt-5">Add/Edit Address</h1>
        <form action="address.php" method="POST">
            <div class="mb-3">
                <label for="address_line" class="form-label">Address Line</label>
                <input type="text" class="form-control" id="address_line" name="address_line" value="<?php echo htmlspecialchars($address_line); ?>" required>
            </div>
            <div class="mb-3">
                <label for="city" class="form-label">City</label>
                <input type="text" class="form-control" id="city" name="city" value="<?php echo htmlspecialchars($city); ?>" required>
            </div>
            <div class="mb-3">
                <label for="state" class="form-label">State</label>
                <input type="text" class="form-control" id="state" name="state" value="<?php echo htmlspecialchars($state); ?>" required>
            </div>
            <div class="mb-3">
                <label for="country" class="form-label">Country</label>
                <input type="text" class="form-control" id="country" name="country" value="<?php echo htmlspecialchars($country); ?>" required>
            </div>
            <div class="mb-3">
                <label for="postal_code" class="form-label">Postal Code</label>
                <input type="text" class="form-control" id="postal_code" name="postal_code" value="<?php echo htmlspecialchars($postal_code); ?>" required>
            </div>
            <input type="hidden" name="quantity" value="<?php echo htmlspecialchars($quantity); ?>">
            <button type="submit" class="btn btn-primary">Save Address</button>
        </form>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
