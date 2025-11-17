
<?php
include("../db_connect.php");

if (isset($_POST['order_id']) && isset($_POST['status'])) {
    $id = $_POST['order_id'];
    $status = $_POST['status'];

    $sql = "UPDATE orders SET status='$status' WHERE id='$id'";
    mysqli_query($conn, $sql);

    header("Location: view_orders.php?msg=updated");
    exit();
}
?>
