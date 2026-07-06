<?php
session_start();
include "database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch address
$addressQuery = mysqli_query($con, "SELECT * FROM user_address WHERE user_id='$user_id'");
$address = mysqli_fetch_assoc($addressQuery);

// Fetch cart products
$cartQuery = mysqli_query($con, "
SELECT c.*, p.product_name, p.price
FROM cart c
JOIN products p ON c.product_id=p.id
WHERE c.user_id='$user_id'
");

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Review Order</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">

<h2>Review Your Order</h2>

<hr>

<h4>Delivery Address</h4>

<?php if($address){ ?>

<p>
<?php echo $address['address']; ?><br>
<?php echo $address['city']; ?><br>
<?php echo $address['state']; ?><br>
<?php echo $address['country']; ?><br>
<?php echo $address['postal_code']; ?>
</p>

<?php } ?>

<hr>

<table class="table table-bordered">

<tr>

<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($cartQuery))
{

$itemTotal=$row['price']*$row['quantity'];

$total+=$itemTotal;

?>

<tr>

<td><?php echo $row['product_name']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td>₹<?php echo $itemTotal; ?></td>

</tr>

<?php } ?>

<tr>

<th colspan="3">Grand Total</th>

<th>₹<?php echo $total; ?></th>

</tr>

</table>

<form action="payment.php" method="POST">

<input type="hidden" name="total" value="<?php echo $total; ?>">

<button class="btn btn-success">

Proceed To Payment

</button>

</form>

</div>

</body>
</html>