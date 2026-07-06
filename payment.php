<?php
session_start();
include "database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$total = $_POST['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<h2>Payment</h2>

<hr>

<h4>Total Amount</h4>

<h3 class="text-success">₹<?php echo $total; ?></h3>

<form action="process_order.php" method="POST">

<input type="hidden" name="total" value="<?php echo $total; ?>">

<div class="mb-3">

<label class="form-label">Payment Method</label>

<select class="form-control" name="payment_method" required>

<option value="">Select Payment</option>

<option value="COD">Cash On Delivery</option>

<option value="UPI">UPI</option>

<option value="Card">Debit/Credit Card</option>

</select>

</div>

<button class="btn btn-primary">

Confirm Order

</button>

</form>

</div>

</body>
</html>