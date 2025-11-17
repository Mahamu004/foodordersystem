<?php
// orders.php
require 'db_connect.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$uid = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param('i', $uid);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!doctype html><html><head><meta charset="utf-8"><title>My Orders</title></head><body>
<h1>My Orders</h1>
<?php if ($orders->num_rows === 0): ?>
  <p>No orders yet. <a href="index.php">Order now</a></p>
<?php else: ?>
  <?php while($o = $orders->fetch_assoc()): ?>
    <div style="border:1px solid #ccc;padding:12px;margin-bottom:12px;">
      <h3>Order #<?php echo $o['id']; ?> — ₹<?php echo number_format($o['total'],2); ?></h3>
      <p><strong>Date:</strong> <?php echo $o['created_at']; ?></p>
      <p><strong>Payment:</strong> <?php echo htmlspecialchars($o['payment_method']); ?> (<?php echo htmlspecialchars($o['payment_status']); ?>)</p>
      <p><strong>Delivery:</strong> <?php echo nl2br(htmlspecialchars($o['address'])); ?></p>

      <strong>Items:</strong>
      <ul>
        <?php
        $stmt2 = $conn->prepare("SELECT oi.*, fi.name FROM order_items oi JOIN food_items fi ON oi.food_id = fi.id WHERE oi.order_id = ?");
        $stmt2->bind_param('i', $o['id']);
        $stmt2->execute();
        $res2 = $stmt2->get_result();
        while($it = $res2->fetch_assoc()){
            echo '<li>'.htmlspecialchars($it['name']).' × '.$it['quantity'].' — ₹'.number_format($it['price'],2).'</li>';
        }
        $stmt2->close();
        ?>
      </ul>
    </div>
  <?php endwhile; ?>
<?php endif; ?>
</body></html>
