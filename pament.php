<?php
session_start();
include "db.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$orderId = $_GET['order_id'] ?? ($_SESSION['order_id'] ?? '');
$order = null;
$total = $_SESSION['order_total'] ?? 299;

if ($orderId !== '') {
    $stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE order_id=? ORDER BY id DESC LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $orderId);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && mysqli_num_rows($res) > 0) {
            $order = mysqli_fetch_assoc($res);
            $total = (int)($order['price'] ?? $total);
            $_SESSION['order_id'] = $orderId;
            $_SESSION['order_total'] = $total;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Secure Payment Gateway</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="page-payment-gateway">

<div class="payment-container" data-order-id="<?php echo e($orderId); ?>">

    <h1>💳 Secure Payment</h1>

    <?php if ($orderId === '' || !$order) { ?>
        <div class="payment-warning">
            Order not found. Please place your order again.
            <br><br>
            <a href="Categories.html">Go to Categories</a>
        </div>
    <?php } else { ?>

        <div class="payment-summary">
            <p><b>Order ID:</b> <?php echo e($orderId); ?></p>
            <p><b>Customer:</b> <?php echo e($order['customer_name'] ?? ''); ?></p>
            <p><b>Items:</b> <?php echo e($order['food_name'] ?? ''); ?></p>
            <h3>Total Payable: ₹<?php echo e($total); ?></h3>
        </div>

        <input type="hidden" id="paymentOrderId" value="<?php echo e($orderId); ?>">

        <div class="tabs">
            <button type="button" class="tab active" onclick="openTab(event,'upi')">UPI</button>
            <button type="button" class="tab" onclick="openTab(event,'card')">CARD</button>
            <button type="button" class="tab" onclick="openTab(event,'cod')">COD</button>
        </div>

        <!-- UPI -->
        <div id="upi" class="content active">
            <h2>Pay with UPI</h2>

            <input id="upiId" type="text" placeholder="Enter UPI ID (example@upi)">

            <h3 class="heading">Choose Your App</h3>

            <div class="apps">
                <button type="button" class="wallet-btn" onclick="showWallet('phonepe',this)">
                    <img src="image/png.jpg" alt="PhonePe">
                    <span>PhonePe</span>
                </button>

                <button type="button" class="wallet-btn" onclick="showWallet('gpay',this)">
                    <img src="image/google pay.png" alt="Google Pay">
                    <span>Google Pay</span>
                </button>

                <button type="button" class="wallet-btn" onclick="showWallet('paytm',this)">
                    <img src="image/Paytm.png" alt="Paytm">
                    <span>Paytm</span>
                </button>
            </div>

            <h3 id="selectedAppText" class="selected-payment-app">
                Select Payment App
            </h3>

            <div class="payment-option">
                <span>📱 Pay Using App</span>
                <input type="radio" name="walletOption" value="form" onchange="changeWalletOption()">
            </div>

            <hr>

            <div class="payment-option">
                <span>📷 Scan QR Code</span>
                <input type="radio" name="walletOption" value="qr" onchange="changeWalletOption()">
            </div>

            <div id="walletFields">
                <input id="walletMobile" type="text" placeholder="Mobile Number">
                <input id="upiPin" type="password" placeholder="UPI PIN">
            </div>

            <img id="walletQR" class="qr" alt="UPI QR Code">

            <button type="button" class="pay-btn" onclick="fakePay()">
                Pay ₹<?php echo e($total); ?>
            </button>
        </div>

        <!-- CARD -->
        <div id="card" class="content">
            <h2>Card Payment</h2>

            <input id="cardNumber" placeholder="Card Number" maxlength="19">
            <input id="cardHolder" placeholder="Card Holder Name">

            <div class="row">
                <input id="expiry" placeholder="MM/YY" maxlength="5">
                <input id="cvv" placeholder="CVV" maxlength="4">
            </div>

            <button type="button" class="pay-btn" onclick="cardPayment()">
                Pay Now
            </button>
        </div>

        <!-- COD -->
        <div id="cod" class="content">
            <h2>Cash On Delivery</h2>

            <p>Pay after your order is delivered.</p>

            <button type="button" class="pay-btn" onclick="paymentProcess('COD')">
                Confirm Order
            </button>
        </div>

    <?php } ?>
</div>

<!-- Popup -->
<div id="paymentPopup" class="payment-popup">
    <div class="popup-box">
        <div id="loader" class="loader"></div>

        <div id="successIcon" class="coin">
            ✅
        </div>

        <h2 id="popupTitle">
            Processing Payment...
        </h2>

        <p id="popupText">
            Please wait...
        </p>
    </div>
</div>

<script src="main.js"></script>
</body>
</html>
