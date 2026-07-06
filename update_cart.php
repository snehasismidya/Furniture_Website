<?php
session_start();
include "database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cart_id = mysqli_real_escape_string($con, $_POST['cart_id']);
    $quantity = mysqli_real_escape_string($con, $_POST['quantity']);

    $sql = "UPDATE cart SET quantity = $quantity WHERE cart_id = $cart_id";
    
    if (mysqli_query($con, $sql)) {
        header("Location: cart.php");
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
