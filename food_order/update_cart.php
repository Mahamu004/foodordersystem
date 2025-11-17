<?php
session_start();

foreach ($_POST['qty'] as $id => $qty) {
    $_SESSION['cart'][$id]['qty'] = $qty;
}

header("Location: cart.php");
