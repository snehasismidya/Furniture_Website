<?php
session_start();
include "database.php";

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Retrieve user ID from session
$user_id = $_SESSION['user_id'];

// Check if cart item ID is provided
if (isset($_POST['cart_id'])) {
    $cart_id = $_POST['cart_id'];

    // Delete the cart item from the cart table
    $sql = "DELETE FROM cart WHERE cart_id = $cart_id AND user_id = $user_id";
    if (mysqli_query($con, $sql)) {
        echo "Cart item removed successfully.";
    } else {
        echo "Error removing cart item: " . mysqli_error($con);
    }
}

// Redirect back to the cart page
header("Location: cart.php");
exit();
?>
