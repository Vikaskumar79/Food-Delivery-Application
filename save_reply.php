<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin.php");
    exit();
}

$id = (int)($_POST['id'] ?? 0);
$reply = trim($_POST['reply'] ?? '');

if ($id > 0 && $reply !== '') {
    $stmt = mysqli_prepare($conn, "UPDATE notifications SET reply=?, status='replied' WHERE id=?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "si", $reply, $id);
        mysqli_stmt_execute($stmt);
    }
}

echo "<script>alert('Reply Sent Successfully'); window.location='admin.php';</script>";
exit();
?>
