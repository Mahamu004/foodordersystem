<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "food_order_clean";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("DB CONNECTION FAILED: " . mysqli_connect_error());
}
?>
