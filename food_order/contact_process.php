<?php
session_start();
include("db_connect.php");

// Validate fields
if (!isset($_POST['name']) || !isset($_POST['email']) || !isset($_POST['message'])) {
    die("Invalid request");
}

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

// Insert into database
$sql = "INSERT INTO contact_messages (name, email, message)
        VALUES ('$name', '$email', '$message')";

if (mysqli_query($conn, $sql)) {
    header("Location: index.php?msg=sent#contact");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
