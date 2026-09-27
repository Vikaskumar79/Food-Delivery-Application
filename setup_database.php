<?php
include "db.php";

function add_column_if_missing($conn, $table, $column, $definition) {
    $tableSafe = mysqli_real_escape_string($conn, $table);
    $columnSafe = mysqli_real_escape_string($conn, $column);
    $check = mysqli_query($conn, "SHOW COLUMNS FROM `$tableSafe` LIKE '$columnSafe'");

    if ($check && mysqli_num_rows($check) === 0) {
        mysqli_query($conn, "ALTER TABLE `$tableSafe` ADD `$columnSafe` $definition");
    }
}

mysqli_query($conn, "
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(40) NOT NULL UNIQUE,
    customer_name VARCHAR(100) NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    food_name TEXT NOT NULL,
    price INT NOT NULL DEFAULT 0,
    quantity INT NOT NULL DEFAULT 1,
    status VARCHAR(40) NOT NULL DEFAULT 'Pending',
    payment_status VARCHAR(40) NOT NULL DEFAULT 'Pending',
    payment_method VARCHAR(30) DEFAULT '',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

mysqli_query($conn, "
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(40) DEFAULT NULL,
    message TEXT NOT NULL,
    reply TEXT DEFAULT NULL,
    status VARCHAR(40) NOT NULL DEFAULT 'unread',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

add_column_if_missing($conn, 'orders', 'order_id', "VARCHAR(40) NULL");
add_column_if_missing($conn, 'orders', 'customer_name', "VARCHAR(100) NULL");
add_column_if_missing($conn, 'orders', 'mobile', "VARCHAR(15) NULL");
add_column_if_missing($conn, 'orders', 'address', "TEXT NULL");
add_column_if_missing($conn, 'orders', 'food_name', "TEXT NULL");
add_column_if_missing($conn, 'orders', 'price', "INT NOT NULL DEFAULT 0");
add_column_if_missing($conn, 'orders', 'quantity', "INT NOT NULL DEFAULT 1");
add_column_if_missing($conn, 'orders', 'status', "VARCHAR(40) NOT NULL DEFAULT 'Pending'");
add_column_if_missing($conn, 'orders', 'payment_status', "VARCHAR(40) NOT NULL DEFAULT 'Pending'");
add_column_if_missing($conn, 'orders', 'payment_method', "VARCHAR(30) DEFAULT ''");
add_column_if_missing($conn, 'orders', 'created_at', "DATETIME DEFAULT CURRENT_TIMESTAMP");
add_column_if_missing($conn, 'orders', 'updated_at', "DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");

add_column_if_missing($conn, 'notifications', 'order_id', "VARCHAR(40) NULL");
add_column_if_missing($conn, 'notifications', 'message', "TEXT NULL");
add_column_if_missing($conn, 'notifications', 'reply', "TEXT NULL");
add_column_if_missing($conn, 'notifications', 'status', "VARCHAR(40) NOT NULL DEFAULT 'unread'");
add_column_if_missing($conn, 'notifications', 'created_at', "DATETIME DEFAULT CURRENT_TIMESTAMP");

echo "<h2 style='font-family:Arial;color:green;text-align:center;margin-top:60px;'>Database setup completed ✅</h2>";
echo "<p style='font-family:Arial;text-align:center;'><a href='index.html'>Go to Home</a> | <a href='admin.php'>Go to Admin</a></p>";
?>
