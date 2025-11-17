<?php
session_start();
include("db_connect.php");

if (!isset($_GET['id'])) {
    die("Invalid order!");
}

$order_id = $_GET['id'];

$sql = "SELECT * FROM orders WHERE id=$order_id";
$result = mysqli_query($conn, $sql);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    die("Order not found!");
}

$status = strtolower($order['status']);
?>
<!DOCTYPE html>
<html>
<head>
<title>Track Order</title>
<style>
body { font-family: Arial; background:#f5f5f5; padding:20px; }
.track-box {
    width:60%; margin:auto; background:white; padding:20px;
    border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1);
}
.step { margin:20px 0; padding:10px; font-size:18px; }
.done { color:green; font-weight:bold; }
.active { color:#ff6600; font-weight:bold; }
.pending { color:#bbb; }
</style>
</head>
<body>

<div class="track-box">
<h2>Track Order #<?= $order_id ?></h2>

<div class="step <?= ($status=='pending' || $status=='confirmed' || $status=='delivery' || $status=='delivered') ? 'done' : 'pending' ?>">🟡 Order Placed</div>

<div class="step <?= ($status=='confirmed' || $status=='delivery' || $status=='delivered') ? 'done' : 'pending' ?>">🟢 Order Confirmed</div>

<div class="step <?= ($status=='delivery' || $status=='delivered') ? 'done' : 'pending' ?>">🔵 Out for Delivery</div>

<div class="step <?= ($status=='delivered') ? 'done' : 'pending' ?>">🟣 Delivered</div>

</div>

</body>
</html>
