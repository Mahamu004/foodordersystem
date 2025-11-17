<?php
session_start();
include("db_connect.php");

// Validate ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid item ID!");
}

$id = intval($_GET['id']);

// Fetch food item from DB
$result = mysqli_query($conn, "SELECT * FROM food_items WHERE id = $id");
$item = mysqli_fetch_assoc($result);

if (!$item) {
    die("Item not found!");
}

// Create cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add item to cart
if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['qty'] += 1;
} else {
    $_SESSION['cart'][$id] = [
        'name' => $item['name'],    // THIS WAS MISSING
        'price' => $item['price'],  // THIS WAS MISSING
        'qty' => 1
    ];
}

// Redirect to cart
header("Location: cart.php");
exit();
?>
