<?php
session_start();
include("db_connect.php");


$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $pass   = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "Email already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users(name, email, password) VALUES(?,?,?)");
        $stmt->bind_param("sss", $name, $email, $pass);
        $stmt->execute();

        $message = "Account created! You can now login.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register – FoodHub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="form-container">
    <h2>Create Account</h2>

    <p style="color:red;"><?= $message ?></p>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Create Password" required>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>
