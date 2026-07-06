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

// Check if order ID is provided
if (isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];

    // Delete the order item from the orders table
    $sql = "DELETE FROM orders WHERE order_id = $order_id AND user_id = $user_id";
    if (mysqli_query($con, $sql)) {
        echo "Order item canceled successfully.";
    } else {
        echo "Error canceling order item: " . mysqli_error($con);
    }
}

// Redirect back to the orders page
header("Location: order_confirmation.php");
exit();
?>
