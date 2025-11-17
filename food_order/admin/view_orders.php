<?php
session_start();
include("../db_connect.php");

// Fetch Orders + Items + User
$sql = "SELECT 
            o.id AS order_id, 
            u.name AS username,
            fi.name AS food_item,
            oi.quantity,
            oi.price,
            o.total_price,
            o.status,
            o.created_at
        FROM orders o
        JOIN users u ON o.user_id = u.id
        JOIN order_items oi ON oi.order_id = o.id
        JOIN food_items fi ON oi.food_id = fi.id
        ORDER BY o.id DESC";

$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Orders</title>
<style>
table { width: 100%; border-collapse: collapse; margin-top:20px; }
th, td { border:1px solid #ccc; padding:10px; text-align:center; }
.btn { background:#ff4d4d; color:white; padding:6px 12px; border:none; cursor:pointer; border-radius:3px; }
select { padding:5px; }
.status-box {
    padding: 6px 14px;
    border-radius: 20px;
    color: white;
    font-weight: bold;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
}

/* Colors for each status */
.pending { background: #ff9800; }         /* orange */
.preparing { background: #03a9f4; }       /* blue  */
.out-for-delivery { background: #9c27b0; } /* purple */
.delivered { background: #4caf50; }       /* green */

</style>

</head>

<body>

<h2>All Orders</h2>

<table>
<tr>
    <th>Order ID</th>
    <th>User</th>
    <th>Food Item</th>
    <th>Qty</th>
    <th>Item Price</th>
    <th>Total</th>
    <th>Status</th>
    <th>Date</th>
    <th>Update</th>
</tr>

<?php while ($order = mysqli_fetch_assoc($res)) : ?>
<tr>
    <td><?= $order['order_id'] ?></td>
    <td><?= $order['username'] ?></td>
    <td><?= $order['food_item'] ?></td>
    <td><?= $order['quantity'] ?></td>
    <td><?= $order['price'] ?></td>
    <td><?= $order['total_price'] ?></td>
    <td><?= $order['status'] ?></td>
    <td><?= $order['created_at'] ?></td>

    <td>
    <form action="update_status.php" method="POST">
        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">

        <select name="status">
            <option value="Pending"         <?= $order['status']=="Pending" ? "selected" : "" ?>>Pending</option>
            <option value="Preparing"       <?= $order['status']=="Preparing" ? "selected" : "" ?>>Preparing</option>
            <option value="Out for Delivery" <?= $order['status']=="Out for Delivery" ? "selected" : "" ?>>Out for Delivery</option>
            <option value="Delivered"       <?= $order['status']=="Delivered" ? "selected" : "" ?>>Delivered</option>
        </select>

        <button class="btn">Update</button>
    </form>
</td>

</tr>
<?php endwhile; ?>
</table>

</body>
</html>
