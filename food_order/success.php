<?php
session_start();
$order_id = $_GET['order_id'] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <style>
        body { font-family: Arial; background:#f7f7f7; }
        .box {
            width: 50%;
            margin: 60px auto;
            background:white;
            padding:40px;
            text-align:center;
            border-radius:15px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }
        .btn {
            background:#ff4d4d;
            color:white;
            padding:12px 20px;
            border:none;
            border-radius:8px;
            cursor:pointer;
            font-size:16px;
            margin-top:15px;
            display:block;
            width:60%;
            margin-left:auto;
            margin-right:auto;
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>🎉 Order Placed Successfully!</h1>

    <p>Your order ID is:</p>
    <h2>#<?= $order_id ?></h2>

    <p>You will receive a confirmation soon.</p>

    <a href="index.php" class="btn">Return to Home</a>

    <!-- ⭐ Add This NEW Button -->
    <a href="track_orders.php?order_id=<?= $order_id ?>" class="btn" style="background:#007bff;">
        Track My Order
    </a>
</div>

</body>
</html>
