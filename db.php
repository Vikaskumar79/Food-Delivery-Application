<?php
$host = "localhost";
$port = 3306;
$user = "root";
$password = "";
$database = "foodie";

$conn = mysqli_connect($host, $user, $password, '', $port);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

if (!mysqli_select_db($conn, $database)) {
    die("Database Selection Failed: " . mysqli_error($conn));
}
?>
