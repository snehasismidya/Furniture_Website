<?php
session_start();
include "database.php";
include "header.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    die("Invalid Order ID.");
}

$order_id = (int)$_GET['order_id'];

$sql = "SELECT o.*, p.product_name, p.price, p.image_path
        FROM orders o
        JOIN products p ON o.product_id = p.id
        WHERE o.id = '$order_id'";

$result = mysqli_query($con, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Order not found.");
}

$order = mysqli_fetch_assoc($result);
?>

<div class="container py-5">

    <!-- Success Message -->
    <div class="card border-0 shadow-lg mb-4">
        <div class="card-body text-center py-5">

            <div style="font-size:50px;">✅</div>

            <h2 class="text-success fw-bold mt-3">
                Order Confirmed!
            </h2>

            <h5 class="mt-3">
                Thank you,
                <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>
            </h5>

            <p class="text-muted">
                Your order has been placed successfully.
            </p>

            <h4 class="mt-3">
                Order ID :
                <span class="text-primary">
                    #<?php echo $order['id']; ?>
                </span>
            </h4>

        </div>
    </div>

    <div class="row">

        <!-- Product Details -->
        <div class="col-lg-8">

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>

                <div class="card-body">

                    <div class="row align-items-center">

                        <div class="col-md-4 text-center">

                            <img src="<?php echo $order['image_path']; ?>"
                                 class="img-fluid rounded"
                                 style="max-height:220px;">

                        </div>

                        <div class="col-md-8">

                            <h3 class="mb-3">
                                <?php echo htmlspecialchars($order['product_name']); ?>
                            </h3>

                            <table class="table table-borderless">

                                <tr>
                                    <th width="40%">Price</th>
                                    <td>₹<?php echo number_format($order['price'],2); ?></td>
                                </tr>

                                <tr>
                                    <th>Quantity</th>
                                    <td><?php echo $order['quantity']; ?></td>
                                </tr>

                                <tr>
                                    <th>Total Amount</th>
                                    <td class="fw-bold text-success">
                                        ₹<?php echo number_format($order['total_amount'],2); ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Payment Status</th>
                                    <td>

                                        <?php
                                        if($order['payment_status']=="Pending"){
                                            echo '<span class="badge bg-warning text-dark">Pending</span>';
                                        }else{
                                            echo '<span class="badge bg-success">Paid</span>';
                                        }
                                        ?>

                                    </td>
                                </tr>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Right Side -->
        <div class="col-lg-4">

            <!-- Delivery Address -->
            <div class="card shadow-sm mb-4">

                <div class="card-header bg-primary text-white">
                    Delivery Address
                </div>

                <div class="card-body">

                    <strong>
                        <?php echo htmlspecialchars($_SESSION['name']); ?>
                    </strong>

                    <hr>

                    <?php echo htmlspecialchars($order['address']); ?><br>

                    <?php echo htmlspecialchars($order['city']); ?><br>

                    <?php echo ucwords(htmlspecialchars($order['state'])); ?><br>

                    <?php echo htmlspecialchars($order['country']); ?> -
                    <?php echo htmlspecialchars($order['postal_code']); ?>

                </div>

            </div>

            <!-- Delivery Info -->
            <div class="card shadow-sm">

                <div class="card-header bg-success text-white">
                    Delivery Information
                </div>

                <div class="card-body">

                    <p class="mb-2">
                        🚚 <strong>Estimated Delivery</strong>
                    </p>

                    <p class="text-success fw-bold">
                        5 - 7 Business Days
                    </p>

                    <hr>

                    <p class="mb-1">
                        Payment Status
                    </p>

                    <span class="badge bg-warning text-dark fs-6">
                        <?php echo $order['payment_status']; ?>
                    </span>

                </div>

            </div>

        </div>

    </div>

    <!-- Buttons -->
    <div class="text-center mt-5">

        <a href="shop.php" class="btn btn-success btn-lg me-3">
            🛒 Continue Shopping
        </a>

        <a href="my_orders.php" class="btn btn-primary btn-lg">
            📦 My Orders
        </a>
        <a href="download_invoice.php?order_id=<?php echo $order['id']; ?>"
class="btn btn-dark">

📄 Download Invoice

</a>

    </div>

</div>

<?php include("footer.php"); ?>