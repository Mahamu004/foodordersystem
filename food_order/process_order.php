<?php
session_start();
include("db_connect.php");

// Check login
if (!isset($_SESSION['user_id'])) {
    die("Error: You must be logged in to place an order.");
}

$user_id = $_SESSION['user_id'];

// Check cart
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("Error: Cart is empty.");
}

$cart = $_SESSION['cart'];
$grand_total = 0;

foreach ($cart as $item) {
    $grand_total += $item['price'] * $item['qty'];
}

// Checkout data
$fullname = $_POST['fullname'];
$phone    = $_POST['phone'];
$address  = $_POST['address'];
$payment  = $_POST['payment'];

// Insert into orders table
$sql = "INSERT INTO orders (user_id, fullname, phone, address, payment, total_price, status)
        VALUES ('$user_id', '$fullname', '$phone', '$address', '$payment', '$grand_total', 'Pending')";

if (!mysqli_query($conn, $sql)) {
    die("Order Insert Error: " . mysqli_error($conn));
}

$order_id = mysqli_insert_id($conn);

// Insert items
foreach ($cart as $food_id => $item) {
    $qty = $item['qty'];
    $price = $item['price'];

    mysqli_query($conn, 
    "INSERT INTO order_items (order_id, food_id, quantity, price)
     VALUES ($order_id, $food_id, $qty, $price)");
}

// Clear cart
unset($_SESSION['cart']);

header("Location: success.php?order_id=" . $order_id);
exit();
?>
