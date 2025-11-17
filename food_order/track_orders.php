<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("db_connect.php");

// Require login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch orders
$sql = "SELECT 
            o.id AS order_id,
            fi.name AS food_item,
            oi.quantity,
            oi.price,
            o.status,
            o.created_at
        FROM orders o
        JOIN order_items oi ON oi.order_id = o.id
        JOIN food_items fi ON fi.id = oi.food_id
        WHERE o.user_id = $user_id
        ORDER BY o.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Orders</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f9;
    margin: 0;
    padding: 20px;
}

.container {
    max-width: 900px;
    margin: auto;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

h2 {
    color: #333;
    font-size: 28px;
    text-align: center;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th {
    background: #ff4d4d;
    color: white;
    padding: 12px;
}

td {
    padding: 15px;
    border-bottom: 1px solid #eee;
    text-align: center;
}

/* Status colors */
.status {
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: bold;
    color: white;
}
.pending { background: #f0ad4e; }
.preparing { background: #0275d8; }
.out { background: #5bc0de; }
.delivered { background: #5cb85c; }
.canceled { background: #d9534f; }

/* Cancel button */
.cancel-btn {
    background: #d9534f;
    padding: 6px 12px;
    border-radius: 5px;
    color: white;
    font-weight: bold;
    text-decoration: none;
}
.cancel-btn:hover {
    background: #b52b27;
}
</style>
</head>

<body>

<div class="container">
<div class="card">

<h2>🍽️ Your Order History</h2>

<table>
<tr>
    <th>Order ID</th>
    <th>Food Item</th>
    <th>Qty</th>
    <th>Total</th>
    <th>Status</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) :

$status = $row['status'];
$badge = "";
$icon = "";

if ($status == "Pending") { $badge = "pending"; $icon = "⏳"; }
else if ($status == "Preparing") { $badge = "preparing"; $icon = "👨‍🍳"; }
else if ($status == "Out for Delivery") { $badge = "out"; $icon = "🛵"; }
else if ($status == "Delivered") { $badge = "delivered"; $icon = "✔️"; }
else if ($status == "Canceled") { $badge = "canceled"; $icon = "❌"; }

?>

<tr>
    <td><?= $row['order_id'] ?></td>
    <td><?= $row['food_item'] ?></td>
    <td><?= $row['quantity'] ?></td>
    <td>₹<?= $row['price'] ?></td>

    <td>
        <span class="status <?= $badge ?>">
            <?= $icon ?> <?= $status ?>
        </span>
    </td>

    <td><?= $row['created_at'] ?></td>

    <td>
        <?php if ($status == "Pending" || $status == "Preparing"): ?>
            <a class="cancel-btn" 
               href="cancel_order.php?id=<?= $row['order_id'] ?>"
               onclick="return confirm('Cancel this order?');">
               Cancel
            </a>
        <?php else: ?>
            —
        <?php endif; ?>
    </td>

</tr>

<?php endwhile; ?>

</table>

</div></div>

</body>
</html>
