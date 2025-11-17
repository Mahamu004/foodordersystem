<?php
// payment_success.php - simulate payment gateway callback
require 'db_connect.php';

$order_id = intval($_GET['order_id'] ?? 0);
$simulate = isset($_GET['simulate']) ? 1 : 0;

if (!$order_id) { die('No order'); }

// In real world: verify gateway signature etc.
// Here, we simply mark payment as Paid and add a reference.
$payment_reference = 'PAY-'.time().'-'.random_int(1000,9999);

$stmt = $conn->prepare("UPDATE orders SET payment_status='Paid', payment_reference=? WHERE id=?");
$stmt->bind_param('si', $payment_reference, $order_id);
$stmt->execute();
$stmt->close();

// clear cart & pending
unset($_SESSION['cart'], $_SESSION['pending_order_id']);

header("Location: order_success.php?id=$order_id");
exit;
