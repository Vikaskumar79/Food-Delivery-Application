<?php
include "db.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$notify = mysqli_query($conn, "SELECT * FROM notifications WHERE status='unread' ORDER BY id DESC");
$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");

$notifyCount = $notify ? mysqli_num_rows($notify) : 0;
$latestNotifyId = 0;
$latestNotifyResult = mysqli_query($conn, "SELECT MAX(id) AS latest_id FROM notifications WHERE status='unread'");
if ($latestNotifyResult) {
    $latestNotifyRow = mysqli_fetch_assoc($latestNotifyResult);
    $latestNotifyId = (int)($latestNotifyRow['latest_id'] ?? 0);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Admin Panel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-admin">

<div class="admin-page">

    <button type="button" class="admin-notification-toggle" id="adminNotificationToggle" data-count="<?php echo $notifyCount; ?>" data-latest-id="<?php echo $latestNotifyId; ?>" aria-label="Open notifications">
        🔔
        <span><?php echo $notifyCount; ?></span>
    </button>

    <aside class="admin-notification-box" id="adminNotificationBox" data-count="<?php echo $notifyCount; ?>" data-latest-id="<?php echo $latestNotifyId; ?>" aria-label="Admin notifications" aria-hidden="true">
        <div class="admin-notification-header">
            <span>🔔 Notifications</span>
            <strong><?php echo $notifyCount; ?></strong>
            <button type="button" class="admin-notification-close" id="adminNotificationClose" aria-label="Close notifications">&times;</button>
        </div>

        <div class="admin-notification-body">
            <?php if ($notify && $notifyCount > 0) { ?>
                <?php while ($n = mysqli_fetch_assoc($notify)) { ?>
                    <div class="admin-notify-box admin-message" data-message-id="<?php echo (int)$n['id']; ?>">
                        <p><?php echo e($n['message']); ?></p>

                        <button type="button" class="admin-reply-btn" data-reply-id="<?php echo (int)$n['id']; ?>">
                            Reply
                        </button>

                        <div id="replyBox<?php echo (int)$n['id']; ?>" class="admin-reply-box" hidden>
                            <form action="save_reply.php" method="POST">
                                <input type="hidden" name="id" value="<?php echo (int)$n['id']; ?>">

                                <textarea class="admin-reply-textarea" name="reply" placeholder="Type your reply..." required></textarea>

                                <button type="submit" class="admin-send-btn">
                                    Send Reply
                                </button>
                            </form>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p class="admin-empty">No New Orders</p>
            <?php } ?>
        </div>
    </aside>

    <h1 class="admin-title">🍽 Restaurant Admin Panel</h1>

    <div class="admin-table-wrap">
        <table class="admin-orders-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Mobile</th>
                    <th>Food</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <?php
                            $status = $row['status'] ?? 'Pending';
                            $statusClass = 'admin-status-pending';

                            if ($status === 'Accepted' || $status === 'Preparing' || $status === 'Out For Delivery' || $status === 'Delivered') {
                                $statusClass = 'admin-status-accepted';
                            } elseif ($status === 'Rejected') {
                                $statusClass = 'admin-status-rejected';
                            }
                        ?>

                        <tr>
                            <td><?php echo (int)$row['id']; ?></td>
                            <td><?php echo e($row['order_id'] ?? ''); ?></td>
                            <td><?php echo e($row['customer_name'] ?? ''); ?></td>
                            <td><?php echo e($row['mobile'] ?? ''); ?></td>
                            <td><?php echo e($row['food_name'] ?? ''); ?></td>
                            <td>₹<?php echo e($row['price'] ?? 0); ?></td>
                            <td><?php echo e($row['quantity'] ?? 1); ?></td>
                            <td><?php echo e($row['payment_status'] ?? ''); ?></td>
                            <td>
                                <span class="admin-status <?php echo $statusClass; ?>">
                                    <?php echo e($status); ?>
                                </span>
                            </td>
                            <td class="admin-actions">
                                <a class="admin-action-btn admin-accept" href="update_status.php?id=<?php echo (int)$row['id']; ?>&amp;status=Accepted">Accept</a>
                                <a class="admin-action-btn admin-reject" href="update_status.php?id=<?php echo (int)$row['id']; ?>&amp;status=Rejected">Reject</a>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="10" class="admin-empty">No orders found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<script src="main.js"></script>
</body>
</html>
