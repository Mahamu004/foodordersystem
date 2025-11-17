<?php
session_start();
include("db_connect.php");

// Only logged-in users
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'];

// Check if order belongs to this user AND is Pending
$sql = "SELECT * FROM orders WHERE id='$order_id' AND user_id='$user_id' AND status='Pending'";
$res = mysqli_query($conn, $sql);

if (mysqli_num_rows($res) == 1) {
    // Cancel order
    mysqli_query($conn, "UPDATE orders SET status='Cancelled' WHERE id='$order_id'");
    header("Location: track_orders.php?cancel=success");
    exit();
} else {
    header("Location: track_orders.php?cancel=failed");
    exit();
}
?>
