<?php
session_start();
include("../db_connect.php");

// Check if values exist
if (!isset($_POST['message_id']) || !isset($_POST['reply'])) {
    die("Invalid request");
}

$message_id = intval($_POST['message_id']);   // SAFETY
$reply = mysqli_real_escape_string($conn, $_POST['reply']);

$sql = "INSERT INTO replies (message_id, admin_reply) 
        VALUES ($message_id, '$reply')";

if (!mysqli_query($conn, $sql)) {
    die("Error: " . mysqli_error($conn));
}

header("Location: view_messages.php?reply=sent");
exit();
?>
