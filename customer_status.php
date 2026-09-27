<?php
include "db.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function table_has_column($conn, $table, $column) {
    $table = mysqli_real_escape_string($conn, $table);
    $column = mysqli_real_escape_string($conn, $column);
    $res = mysqli_query($conn, "SHOW COLUMNS FROM `$table` LIKE '$column'");
    return $res && mysqli_num_rows($res) > 0;
}

$order = null;
$reply = null;
$error = '';
$orderId = trim($_POST['order_id'] ?? ($_GET['order_id'] ?? ''));

if ($orderId !== '') {
    $hasOrderIdColumn = table_has_column($conn, 'orders', 'order_id');

    if ($hasOrderIdColumn) {
        $stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE order_id=? ORDER BY id DESC LIMIT 1");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $orderId);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if ($result && mysqli_num_rows($result) > 0) {
                $order = mysqli_fetch_assoc($result);
            }
        }
    } elseif (ctype_digit($orderId)) {
        $id = (int)$orderId;
        $stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id=? LIMIT 1");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if ($result && mysqli_num_rows($result) > 0) {
                $order = mysqli_fetch_assoc($result);
            }
        }
    }

    if (!$order) {
        $error = 'Order ID Not Found ❌';
    } else {
        if (table_has_column($conn, 'notifications', 'order_id')) {
            $stmt = mysqli_prepare($conn, "SELECT reply FROM notifications WHERE order_id=? AND reply!='' ORDER BY id DESC LIMIT 1");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "s", $orderId);
                mysqli_stmt_execute($stmt);
                $note = mysqli_stmt_get_result($stmt);
                if ($note && mysqli_num_rows($note) > 0) {
                    $r = mysqli_fetch_assoc($note);
                    $reply = $r['reply'] ?? null;
                }
            }
        }

        if (!$reply) {
            $note = mysqli_query($conn, "SELECT reply FROM notifications WHERE reply!='' ORDER BY id DESC LIMIT 1");
            if ($note && mysqli_num_rows($note) > 0) {
                $r = mysqli_fetch_assoc($note);
                $reply = $r['reply'] ?? null;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Tracking</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="page-customer-status">

<div class="customer-track-box">
    <h2>Track Your Order</h2>

    <form method="POST" action="customer_status.php">
        <input type="text" name="order_id" placeholder="Enter Order ID" value="<?php echo e($orderId); ?>" required>
        <button name="track" type="submit">Track Order</button>
    </form>
</div>

<?php if ($error) { ?>
    <h2 class="track-error"><?php echo e($error); ?></h2>
<?php } ?>

<?php if ($order) { ?>
    <div class="customer-order-box">
        <h2>Order Found ✅</h2>

        <p><b>Order ID :</b> <?php echo e($order['order_id'] ?? $order['id']); ?></p>
        <p><b>Customer Name :</b> <?php echo e($order['customer_name'] ?? ''); ?></p>
        <p><b>Mobile :</b> <?php echo e($order['mobile'] ?? ''); ?></p>
        <p><b>Food :</b> <?php echo e($order['food_name'] ?? ''); ?></p>
        <p><b>Total :</b> ₹<?php echo e($order['price'] ?? ''); ?></p>
        <p><b>Payment :</b> <?php echo e($order['payment_status'] ?? ''); ?></p>

        <p>
            <b>Status :</b>
            <span class="customer-status-pill">
                <?php echo e($order['status'] ?? 'Pending'); ?>
            </span>
        </p>

        <?php if ($reply) { ?>
            <div class="admin-reply-alert">
                <b>Admin Reply:</b><br>
                <?php echo e($reply); ?>
            </div>
        <?php } ?>
    </div>
<?php } ?>

</body>
</html>
