<?php
session_start();
include "database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$payment_method = $_POST['payment_method'] ?? '';
$total_amount = $_POST['total'] ?? 0;

// Decide payment status
$payment_status = ($payment_method == "COD") ? "Pending" : "Paid";

// Get user's address
$addressQuery = mysqli_query($con, "SELECT * FROM user_address WHERE user_id='$user_id'");

if (!$addressQuery || mysqli_num_rows($addressQuery) == 0) {
    die("Address not found.");
}

$address = mysqli_fetch_assoc($addressQuery);

// Get all cart items
$cartQuery = mysqli_query($con, "
SELECT c.*, p.price
FROM cart c
JOIN products p ON c.product_id = p.id
WHERE c.user_id='$user_id'
");

if (!$cartQuery) {
    die(mysqli_error($con));
}

$last_order_id = 0;

while ($item = mysqli_fetch_assoc($cartQuery)) {

    $item_total = $item['price'] * $item['quantity'];

    // Insert Order
    $sqlOrder = "
    INSERT INTO orders
    (
        user_id,
        product_id,
        quantity,
        total_amount,
        address,
        city,
        state,
        country,
        postal_code,
        payment_status
    )
    VALUES
    (
        '$user_id',
        '{$item['product_id']}',
        '{$item['quantity']}',
        '$item_total',
        '{$address['address']}',
        '{$address['city']}',
        '{$address['state']}',
        '{$address['country']}',
        '{$address['postal_code']}',
        '$payment_status'
    )";

    if (!mysqli_query($con, $sqlOrder)) {
        die("Order Error : " . mysqli_error($con));
    }

    $last_order_id = mysqli_insert_id($con);

    // Insert Payment
    $sqlPayment = "
    INSERT INTO payments
    (
        order_id,
        payment_method,
        payment_status,
        amount
    )
    VALUES
    (
        '$last_order_id',
        '$payment_method',
        '$payment_status',
        '$item_total'
    )";

    if (!mysqli_query($con, $sqlPayment)) {
        die("Payment Error : " . mysqli_error($con));
    }
}

// Empty cart
mysqli_query($con, "DELETE FROM cart WHERE user_id='$user_id'");

// Redirect to confirmation page
header("Location: order_confirmation.php?order_id=".$last_order_id);
exit();