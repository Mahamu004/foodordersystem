<?php
session_start();
include("db_connect.php");

// Must login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM orders WHERE user_id=$user_id ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>
<style>
body { font-family: Arial; background:#f5f5f5; padding:20px; }
.container { width:70%; margin:auto; background:white; padding:20px; border-radius:10px; }
table { width:100%; border-collapse: collapse; margin-top:20px; }
th, td { padding:12px; border:1px solid #ddd; text-align:center; }
.status { padding:5px 10px; border-radius:5px; font-weight:bold; }
.pending { background:#ffeb99; }
.confirmed { background:#b3ffb3; }
.delivered { background:#99e6ff; }
</style>
</head>
<body>

<div class="container">
<h2>My Orders</h2>

<?php if (mysqli_num_rows($result) == 0): ?>
    <p>You have no orders yet.</p>
<?php else: ?>

<table>
    <tr>
        <th>Order ID</th>
        <th>Total Price</th>
        <th>Status</th>
        <th>Date</th>
        <th>Track</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td>#<?= $row['id'] ?></td>
        <td>₹<?= $row['total_price'] ?></td>
        <td>
            <span class="status <?= strtolower($row['status']) ?>">
                <?= ucfirst($row['status']) ?>
            </span>
        </td>
        <td><?= $row['created_at'] ?></td>
        <td><a href="track_order.php?id=<?= $row['id'] ?>">Track</a></td>
    </tr>
    <?php endwhile; ?>

</table>

<?php endif; ?>

</div>

</body>
</html>
