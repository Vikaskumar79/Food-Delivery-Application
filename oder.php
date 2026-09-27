<?php
session_start();
include "db.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function parse_price_php($value) {
    return (int)preg_replace('/[^0-9]/', '', (string)$value);
}

function valid_mobile($mobile) {
    return preg_match('/^[6-9][0-9]{9}$/', $mobile);
}

function table_has_column($conn, $table, $column) {
    $table = mysqli_real_escape_string($conn, $table);
    $column = mysqli_real_escape_string($conn, $column);
    $res = mysqli_query($conn, "SHOW COLUMNS FROM `$table` LIKE '$column'");
    return $res && mysqli_num_rows($res) > 0;
}

function insert_dynamic($conn, $table, $data) {
    $cols = [];
    $vals = [];
    $types = '';

    foreach ($data as $col => $val) {
        if (table_has_column($conn, $table, $col)) {
            $cols[] = $col;
            $vals[] = $val;
            $types .= is_int($val) ? 'i' : 's';
        }
    }

    if (!$cols) {
        return false;
    }

    $colSql = '`' . implode('`,`', $cols) . '`';
    $placeholders = implode(',', array_fill(0, count($cols), '?'));
    $sql = "INSERT INTO `$table` ($colSql) VALUES ($placeholders)";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, $types, ...$vals);
    return mysqli_stmt_execute($stmt);
}

$errors = [];
$old = [
    'name' => '',
    'mobile' => '',
    'address' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $cartJson = $_POST['cart_json'] ?? '';

    $old = [
        'name' => $name,
        'mobile' => $mobile,
        'address' => $address
    ];

    if ($name === '' || strlen($name) < 2 || strlen($name) > 60 || !preg_match('/^[a-zA-Z\s.]+$/', $name)) {
        $errors[] = "Please enter a valid full name.";
    }

    if (!valid_mobile($mobile)) {
        $errors[] = "Please enter a valid 10 digit Indian mobile number.";
    }

    if ($address === '' || strlen($address) < 10 || strlen($address) > 250) {
        $errors[] = "Please enter a complete delivery address.";
    }

    $cart = json_decode($cartJson, true);
    if (!is_array($cart) || count($cart) === 0) {
        $errors[] = "Cart is empty. Please select food again.";
    }

    $items = [];
    $totalQty = 0;
    $subtotal = 0;

    if (is_array($cart)) {
        foreach ($cart as $item) {
            $itemName = trim((string)($item['name'] ?? ''));
            $price = parse_price_php($item['price'] ?? 0);
            $qty = (int)($item['qty'] ?? 1);

            if ($itemName === '' || $price <= 0 || $qty <= 0 || $qty > 99) {
                continue;
            }

            $items[] = $itemName . " × " . $qty;
            $totalQty += $qty;
            $subtotal += $price * $qty;
        }
    }

    if (!$items) {
        $errors[] = "Invalid cart items. Please select food again.";
    }

    if (!$errors) {
        $deliveryFee = 40;
        $total = $subtotal + $deliveryFee;
        $orderId = 'FDX' . date('YmdHis') . rand(100, 999);
        $foodName = implode(', ', $items);

        $orderData = [
            'order_id' => $orderId,
            'customer_name' => $name,
            'mobile' => $mobile,
            'address' => $address,
            'food_name' => $foodName,
            'price' => $total,
            'quantity' => $totalQty,
            'status' => 'Pending',
            'payment_status' => 'Pending',
            'payment_method' => '',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $inserted = insert_dynamic($conn, 'orders', $orderData);

        if ($inserted) {
            $message = "New order received from $name. Order ID: $orderId. Items: $foodName. Total: ₹$total";
            insert_dynamic($conn, 'notifications', [
                'order_id' => $orderId,
                'message' => $message,
                'status' => 'unread',
                'reply' => '',
                'created_at' => date('Y-m-d H:i:s')
            ]);

            $_SESSION['order_id'] = $orderId;
            $_SESSION['order_total'] = $total;
            $_SESSION['customer_name'] = $name;
            $_SESSION['customer_mobile'] = $mobile;
            $_SESSION['customer_address'] = $address;

            header("Location: pament.php?order_id=" . urlencode($orderId));
            exit();
        }

        $errors[] = "Order could not be saved. Please check database table/columns.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Food</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="page-order">

<div class="order-page">
    <img id="foodImg" alt="Selected food">

    <h2 id="foodName">Selected Food</h2>

    <h3 id="foodPrice">₹0</h3>

    <?php if ($errors) { ?>
        <div class="form-errors">
            <?php foreach ($errors as $error) { ?>
                <p><?php echo e($error); ?></p>
            <?php } ?>
        </div>
    <?php } ?>

    <form id="orderForm" method="POST" action="oder.php" novalidate>
        <input type="hidden" id="cartJson" name="cart_json">

        <input type="text" id="name" name="name" placeholder="Full Name" value="<?php echo e($old['name']); ?>" required minlength="2" maxlength="60" pattern="[A-Za-z .]+">
        <small class="field-error" id="nameError"></small>

        <input type="tel" id="mobile" name="mobile" placeholder="Mobile Number" value="<?php echo e($old['mobile']); ?>" required pattern="[6-9][0-9]{9}" maxlength="10">
        <small class="field-error" id="mobileError"></small>

        <textarea id="address" name="address" placeholder="Delivery Address" required minlength="10" maxlength="250"><?php echo e($old['address']); ?></textarea>
        <small class="field-error" id="addressError"></small>

        <button type="submit">
            Continue to Payment
        </button>
    </form>
</div>

<script src="main.js"></script>
</body>
</html>
