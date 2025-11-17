<?php
session_start();
include("../db_connect.php");

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) == 1) {
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<style>
    body {
        margin: 0;
        padding: 0;
        background: #f2f2f2;
        font-family: "Poppins", sans-serif;
        display: flex;
        height: 100vh;
        justify-content: center;
        align-items: center;
    }

    .login-box {
        width: 380px;
        background: #fff;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        text-align: center;
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    h2 {
        margin-bottom: 25px;
        font-size: 28px;
        color: #333;
        font-weight: 600;
    }

    .login-input {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        font-size: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        outline: none;
        transition: 0.3s;
    }

    .login-input:focus {
        border-color: #ff4d4d;
        box-shadow: 0 0 5px rgba(255, 77, 77, 0.4);
    }

    .login-btn {
        width: 100%;
        padding: 12px;
        background: #ff4d4d;
        border: none;
        color: white;
        font-size: 17px;
        font-weight: bold;
        border-radius: 6px;
        margin-top: 10px;
        cursor: pointer;
        transition: 0.3s;
    }

    .login-btn:hover {
        background: #e63e3e;
    }

    .error-msg {
        background: #ffe5e5;
        padding: 10px;
        border-left: 5px solid red;
        color: #c70000;
        margin-bottom: 15px;
        border-radius: 5px;
        font-size: 14px;
    }
</style>

</head>
<body>

<div class="login-box">
    <h2>Admin Login</h2>

    <?php if(isset($error)): ?>
        <div class="error-msg"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input class="login-input" type="text" name="username" placeholder="Enter Username" required>
        <input class="login-input" type="password" name="password" placeholder="Enter Password" required>
        <button class="login-btn" name="login">Login</button>
    </form>
</div>

</body>
</html>
