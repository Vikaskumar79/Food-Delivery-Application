<?php
session_start();
include "db.php";

header('Content-Type: application/json');

function json_response($ok, $message, $extra = []) {
    echo json_encode(array_merge([
        'success' => $ok,
        'message' => $message
    ], $extra));
    exit();
}

function table_has_column($conn, $table, $column) {
    $table = mysqli_real_escape_string($conn, $table);
    $column = mysqli_real_escape_string($conn, $column);
    $res = mysqli_query($conn, "SHOW COLUMNS FROM `$table` LIKE '$column'");
    return $res && mysqli_num_rows($res) > 0;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$orderId = trim($_POST['order_id'] ?? ($_SESSION['order_id'] ?? ''));
$method = strtoupper(trim($_POST['method'] ?? ''));

$allowedMethods = ['UPI', 'CARD', 'COD'];
if ($orderId === '') {
    json_response(false, 'Order ID missing');
}

if (!in_array($method, $allowedMethods, true)) {
    json_response(false, 'Invalid payment method');
}

$setParts = [];
$values = [];
$types = '';

if (table_has_column($conn, 'orders', 'payment_method')) {
    $setParts[] = "payment_method=?";
    $values[] = $method;
    $types .= 's';
}

if (table_has_column($conn, 'orders', 'payment_status')) {
    $setParts[] = "payment_status=?";
    $values[] = ($method === 'COD') ? 'COD' : 'Paid';
    $types .= 's';
}

if (table_has_column($conn, 'orders', 'status')) {
    $setParts[] = "status=?";
    $values[] = 'Pending';
    $types .= 's';
}

if (table_has_column($conn, 'orders', 'updated_at')) {
    $setParts[] = "updated_at=?";
    $values[] = date('Y-m-d H:i:s');
    $types .= 's';
}

if (!$setParts) {
    json_response(false, 'No payment columns found in orders table');
}

$values[] = $orderId;
$types .= 's';

$sql = "UPDATE orders SET " . implode(', ', $setParts) . " WHERE order_id=?";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    json_response(false, 'Payment update query failed');
}

mysqli_stmt_bind_param($stmt, $types, ...$values);
$ok = mysqli_stmt_execute($stmt);

if (!$ok) {
    json_response(false, 'Payment could not be saved');
}

$_SESSION['payment_done'] = true;
$_SESSION['payment_method'] = $method;

json_response(true, 'Payment saved successfully', [
    'order_id' => $orderId,
    'redirect' => 'succ.php?order_id=' . urlencode($orderId)
]);
?>
