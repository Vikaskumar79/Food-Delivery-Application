<?php
include "db.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$id = (int)($_GET['id'] ?? 0);
$msg = null;

if ($id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM notifications WHERE id=? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $data = mysqli_stmt_get_result($stmt);
        if ($data && mysqli_num_rows($data) > 0) {
            $msg = mysqli_fetch_assoc($data);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reply Customer</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="page-admin-reply">

<div class="reply-page-box">
    <h2>Reply Customer</h2>

    <?php if ($msg) { ?>
        <p><b>Customer Message:</b></p>
        <p class="reply-customer-message"><?php echo e($msg['message']); ?></p>

        <form action="save_reply.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <textarea name="reply" required placeholder="Type reply here..."><?php echo e($msg['reply'] ?? ''); ?></textarea>
            <br><br>
            <button type="submit">Send Reply</button>
            <a class="reply-back-link" href="admin.php">Back</a>
        </form>
    <?php } else { ?>
        <p>Message not found.</p>
        <a class="reply-back-link" href="admin.php">Back to Admin</a>
    <?php } ?>
</div>

</body>
</html>
