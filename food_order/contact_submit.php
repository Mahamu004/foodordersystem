<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $msg = $_POST['message'];

    // OPTION 1: Save to database
    include("db_connect.php");

    $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $msg);
    $stmt->execute();

    // Redirect back with success message
    header("Location: index.php?msg=sent#contact");
    exit();
}
?>
