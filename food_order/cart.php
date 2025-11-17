<?php
session_start();
include("db_connect.php");

// If cart is empty, create it
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Shortcut
$cart = $_SESSION['cart'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Cart – FoodHub</title>
    <link rel="stylesheet" href="assets/style.css">

    <style>
        body { font-family: Arial; background:#f7f7f7; padding:20px; }
        .cart-container {
            width: 80%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        .btn {
            padding: 8px 12px;
            border: none;
            background: #ff4d4d;
            color: white;
            cursor: pointer;
            border-radius: 5px;
        }
        .btn:hover { background:#e63939; }
        .qty-input {
            width: 50px;
            padding: 5px;
            text-align: center;
        }
        .checkout-btn {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            font-size: 18px;
        }
    </style>
</head>

<body>

<div class="cart-container">

<h2>Your Cart</h2>

<?php if (empty($cart)) { ?>
    <p>Your cart is empty!</p>
    <a href="index.php" class="btn">Go to Menu</a>

<?php } else { ?>

<form action="update_cart.php" method="POST">

<table>
    <tr>
        <th>Food Item</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Total</th>
        <th>Action</th>
    </tr>

    <?php
    $grand_total = 0;

    foreach ($cart as $id => $item):
        $total = $item['price'] * $item['qty'];
        $grand_total += $total;
    ?>
    <tr>
        <td><?= $item['name'] ?></td>
        <td>₹<?= $item['price'] ?></td>

        <td>
            <input type="number"
                   name="qty[<?= $id ?>]"
                   value="<?= $item['qty'] ?>"
                   class="qty-input"
                   min="1">
        </td>

        <td>₹<?= $total ?></td>

        <td>
            <a href="remove_from_cart.php?id=<?= $id ?>" class="btn">Remove</a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

<h3>Total: ₹<?= $grand_total ?></h3>

<button type="submit" class="btn">Update Cart</button>
</form>

<a href="checkout.php">
    <button class="btn checkout-btn">Proceed to Checkout</button>
</a>

<?php } ?>

</div>
</body>
</html>
