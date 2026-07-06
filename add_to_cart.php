<?php
include "database.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = mysqli_real_escape_string($con, $_POST['product_id']);
    $quantity = mysqli_real_escape_string($con, $_POST['quantity']);

    $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', '$quantity')
            ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)";
    if (mysqli_query($con, $sql)) {
        header("Location: shop_details.php?product_id=$product_id&success=1");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($con);
    }
}
?>
