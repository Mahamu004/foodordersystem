<?php
session_start();
if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = $_GET['order_id'];

// Clear the cart
unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Success – FoodHub</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .success-box{
            width: 50%;
            margin: 80px auto;
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .success-box h2{color:#28a745;}
        .success-box a{
            display:block;
            margin-top:20px;
            padding:10px;
            background:#ff4d4d;
            color:white;
            text-decoration:none;
            border-radius:5px;
            width:200px;
            margin-left:auto;
            margin-right:auto;
        }
    </style>
</head>
<body>

<div class="success-box">
    <h2>🎉 Order Placed Successfully!</h2>
    <p>Your order ID:</p>
    <h3>#<?= $order_id ?></h3>
    <p>Thank you for ordering with FoodHub!</p>

    <a href="menu.php">Continue Ordering</a>
</div>

</body>
</html>
