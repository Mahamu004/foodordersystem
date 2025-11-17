<?php
session_start();
include("db_connect.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    // Prepared statement
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $message = "❌ Invalid email or password.";
    } else {
        $row = $result->fetch_assoc();

        if (password_verify($pass, $row['password'])) {

            // Store login info
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];

            header("Location: index.php");
            exit();
        } else {
            $message = "❌ Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login – FoodHub</title>

    <style>
        body {
            font-family: Arial;
            background: #f7f7f7;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .form-container {
            width:350px;
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 4px 15px rgba(0,0,0,0.2);
        }
        input {
            width:100%;
            padding:10px;
            margin-top:15px;
            border:1px solid #ccc;
            border-radius:5px;
        }
        button {
            width:100%;
            padding:12px;
            background:#ff4d4d;
            color:white;
            border:none;
            margin-top:20px;
            cursor:pointer;
            border-radius:5px;
            font-size:16px;
        }
        button:hover { background:#e63939; }
        a { color:#ff4d4d; }
    </style>

</head>
<body>

<div class="form-container">
    <h2>Login</h2>

    <?php if ($message != ""): ?>
        <p style="color:red;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p style="margin-top:15px;">
        Don’t have an account? <a href="register.php">Register</a>
    </p>
</div>

</body>
</html>
