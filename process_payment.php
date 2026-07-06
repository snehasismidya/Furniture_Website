<?php
require 'vendor/autoload.php';

// Set your secret key: remember to change this to your live secret key in production
\Stripe\Stripe::setApiKey('your-secret-key');

// Get the token from the form submission
$token = $_POST['stripeToken'];
$totalAmount = 5000; // Amount in cents, e.g. $50.00

try {
    // Create a charge: this will charge the user's card
    $charge = \Stripe\Charge::create([
        'amount' => $totalAmount, // Amount in cents
        'currency' => 'usd',
        'source' => $token,
        'description' => 'Example charge',
    ]);

    // You can save the order details in your database here
    // Database connection
    $mysqli = new mysqli("localhost", "username", "password", "database");

    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }

    $stmt = $mysqli->prepare("INSERT INTO orders (user_id, total_amount, payment_status) VALUES (?, ?, ?)");
    $stmt->bind_param("ids", $userId, $totalAmount / 100, $status);
    $userId = 1; // Example user ID
    $status = 'completed';

    $stmt->execute();
    $stmt->close();
    $mysqli->close();

    echo "Payment successful!";
} catch (\Stripe\Exception\CardException $e) {
    echo 'Error: ' . $e->getError()->message;
} 
?>
