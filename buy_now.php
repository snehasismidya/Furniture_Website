<?php
session_start();
include "database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];

// Save temporarily in session
$_SESSION['buy_now'] = [
    'product_id' => $product_id,
    'quantity' => $quantity
];

// Check if address exists
$check = mysqli_query($con, "SELECT * FROM user_address WHERE user_id='$user_id'");

if (mysqli_num_rows($check) > 0) {
    header("Location: order.php?buy_now=1");
} else {
    header("Location: address.php?buy_now=1");
}
exit();