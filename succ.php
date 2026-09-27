<?php
session_start();
include "db.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$orderId = $_GET['order_id'] ?? ($_SESSION['order_id'] ?? '');
$order = null;

if ($orderId !== '') {
    $stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE order_id=? ORDER BY id DESC LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $orderId);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && mysqli_num_rows($res) > 0) {
            $order = mysqli_fetch_assoc($res);
        }
    }
}

$status = $order['status'] ?? 'Pending';
$paymentStatus = $order['payment_status'] ?? 'Paid';
$items = $order['food_name'] ?? 'Your order';
$total = $order['price'] ?? ($_SESSION['order_total'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodie Express - Order Tracking</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
</head>
<body class="page-tracking">

<header>
    <div class="logo">🍔 <span>Foodie Express</span></div>

    <div class="delivery-time">
        <i class="fa-regular fa-clock"></i>
        Estimated Delivery :
        <b id="eta">25 min</b>
    </div>
</header>

<div class="container">
    <div class="left">
        <h2>Your Order Status</h2>

        <div class="timeline">
            <div class="step active" id="step1">
                <div class="circle"><i class="fa-solid fa-check"></i></div>
                <div class="text">
                    <h3>Order Placed</h3>
                    <p>Your order has been placed successfully.</p>
                </div>
            </div>

            <div class="step" id="step2">
                <div class="circle"></div>
                <div class="text">
                    <h3>Payment Successful</h3>
                    <p>Payment status: <?php echo e($paymentStatus); ?></p>
                </div>
            </div>

            <div class="step" id="step3">
                <div class="circle"></div>
                <div class="text">
                    <h3>Restaurant Accepted</h3>
                    <p>Current restaurant status: <?php echo e($status); ?></p>
                </div>
            </div>

            <div class="step" id="step4">
                <div class="circle"></div>
                <div class="text">
                    <h3>Food Preparing</h3>
                    <p>Your food is being prepared.</p>
                </div>
            </div>

            <div class="step" id="step5">
                <div class="circle"></div>
                <div class="text">
                    <h3>Food Packed</h3>
                    <p>Your order has been packed.</p>
                </div>
            </div>

            <div class="step" id="step6">
                <div class="circle"></div>
                <div class="text">
                    <h3>Out For Delivery</h3>
                    <p>Delivery partner is on the way.</p>
                </div>
            </div>

            <div class="step" id="step7">
                <div class="circle"></div>
                <div class="text">
                    <h3>Delivered</h3>
                    <p>Enjoy your meal.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="right">
        <div class="map-box">
            <h2><i class="fa-solid fa-location-dot"></i> Live Location</h2>
            <div id="map"></div>
        </div>

        <div class="order-box">
            <h2>Order Details</h2>

            <?php if ($order) { ?>
                <p><b>Order ID :</b> <?php echo e($orderId); ?></p>
                <p><b>Customer :</b> <?php echo e($order['customer_name'] ?? ''); ?></p>
                <p><b>Mobile :</b> <?php echo e($order['mobile'] ?? ''); ?></p>
                <p><b>Address :</b> <?php echo e($order['address'] ?? ''); ?></p>
                <p><b>Items :</b> <?php echo e($items); ?></p>
                <p><b>Status :</b> <?php echo e($status); ?></p>
                <hr>
                <h3>Total Paid : ₹<?php echo e($total); ?></h3>
                <p><a href="customer_status.php?order_id=<?php echo urlencode($orderId); ?>">Track this order by Order ID</a></p>
            <?php } else { ?>
                <p>Order details not found.</p>
                <p><a href="customer_status.php">Track Order</a></p>
            <?php } ?>
        </div>

        <div class="delivery-boy">
            <img src="delivery-boy.png" alt="Delivery partner">
            <div>
                <h3>Ravi Kumar</h3>
                <p>Delivery Partner</p>
                <p>⭐ 4.9</p>
                <p>📞 9876543210</p>
            </div>
        </div>
    </div>
</div>

<div id="popup">
    <div class="popup-content">
        <h1>🎉</h1>
        <h2>Thank You For Ordering</h2>
        <p>Your order has been delivered successfully.</p>
        <button onclick="location.href='index.html'">Back To Home</button>
    </div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="main.js"></script>
<script src="map.js"></script>
</body>
</html>
