<?php
session_start();
include "database.php";
include "header.php";

$user_id=$_SESSION['user_id'];

$sql="
SELECT o.*,p.product_name,p.image_path,p.price
FROM orders o
JOIN products p ON o.product_id=p.id
WHERE o.user_id='$user_id'
ORDER BY o.id DESC
";

$result=mysqli_query($con,$sql);
?>

<div class="container mt-5">

<h2>My Orders</h2>

<table class="table table-bordered">

<tr>

<th>Order ID</th>
<th>Image</th>
<th>Product</th>
<th>Qty</th>
<th>Total</th>
<th>Status</th>
<th>Order Date</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>#<?php echo $row['id']; ?></td>

<td>

<img src="<?php echo $row['image_path']; ?>" width="80">

</td>

<td><?php echo $row['product_name']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td>

<?php

if($row['payment_status']=="Pending"){

echo "<span class='badge bg-warning'>Pending</span>";

}else{

echo "<span class='badge bg-success'>Paid</span>";

}

?>

</td>

<td><?php echo $row['order_date']; ?></td>

</tr>

<?php } ?>

</table>

</div>