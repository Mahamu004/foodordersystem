<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders – FoodHub</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .order-box{
            width: 70%;
            margin: 30px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }
        table{
            width:100%;
            border-collapse:collapse;
        }
        th,td{
            padding:12px;
            border-bottom:1px solid #ddd;
        }
        th{
            background:#ff4d4d;
            color:white;
        }
    </style>
</head>
<body>

<h2 style="text-align:center">My Orders</h2>

<div class="order-box">

<table>
<tr>
    <th>Order ID</th>
    <th>Items</th>
    <th>Total Price</th>
    <th>Payment</th>
    <th>Date</th>
</tr>

<?php while ($row = $orders->fetch_assoc()): ?>
<tr>
    <td>#<?= $row['id'] ?></td>
    <td><?= $row['items'] ?></td>
    <td>₹<?= $row['total_amount'] ?></td>
    <td><?= $row['payment_method'] ?></td>
    <td><?= $row['order_date'] ?></td>
</tr>
<?php endwhile; ?>

</table>

</div>

</body>
</html>
