<?php
include "db.php";

if (isset($_GET['id'], $_GET['status'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['status'];
    $allowed = ['Pending', 'Accepted', 'Rejected', 'Preparing', 'Out For Delivery', 'Delivered'];

    if ($id > 0 && in_array($status, $allowed, true)) {
        $stmt = mysqli_prepare($conn, "UPDATE orders SET status=? WHERE id=?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "si", $status, $id);
            mysqli_stmt_execute($stmt);
        }
    }
}

header("Location: admin.php");
exit();
?>
