<?php
session_start();
include("db_connect.php");

// If cart is empty → redirect
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$cart = $_SESSION['cart'];
$grand_total = 0;

foreach ($cart as $item) {
    $grand_total += $item['price'] * $item['qty'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout – FoodHub</title>
    <style>
        body { font-family: Arial; background:#f7f7f7; padding:20px; }
        .box {
            width: 50%;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn {
            background:#ff4d4d;
            padding:12px;
            color:white;
            border:none;
            width:100%;
            margin-top:20px;
            border-radius:5px;
            cursor:pointer;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>Checkout</h2>
    <p><strong>Total Amount:</strong> ₹<?= $grand_total ?></p>

    <form action="process_order.php" method="POST">

        <label>Full Name</label>
        <input type="text" name="fullname" required>

        <label>Phone Number</label>
        <input type="text" name="phone" required>

        <label>Delivery Address</label>
        <textarea name="address" required></textarea>

        <label>Payment Method</label>
        <select name="payment" required>
            <option value="COD">Cash on Delivery</option>
            <option value="Card">Credit/Debit Card</option>
        </select>

        <button class="btn">Place Order</button>
    </form>
</div>

</body>
</html>
