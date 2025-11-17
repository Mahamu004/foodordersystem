<?php
session_start();

// Optional: Prevent access without login
// if (!isset($_SESSION['admin'])) { header("Location: admin_login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard – FoodHub</title>

    <!-- Google Fonts & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .header {
            background: #ff4d4d;
            padding: 20px;
            color: white;
            text-align: center;
            font-size: 26px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: .3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.12);
        }

        .card i {
            font-size: 40px;
            color: #ff4d4d;
            margin-bottom: 15px;
        }

        .card-title {
            font-size: 22px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #ff4d4d;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: .3s;
            font-weight: 500;
        }

        .btn:hover {
            background: #e63e3e;
        }
    </style>
</head>

<body>

<div class="header">
    Admin Dashboard
</div>

<div class="container">

    <div class="card-grid">

        <!-- Add Food -->
        <div class="card">
            <i class="fa-solid fa-bowl-food"></i>
            <div class="card-title">Add Food Item</div>
            <a href="add_food.php" class="btn">Open</a>
        </div>

        <!-- View Menu (NEW CARD ADDED HERE!) -->
        <div class="card">
            <i class="fa-solid fa-list"></i>
            <div class="card-title">View Menu</div>
            <a href="view_menu.php" class="btn">Open</a>
        </div>

        <!-- View Users -->
        <div class="card">
            <i class="fa-solid fa-users"></i>
            <div class="card-title">View Users</div>
            <a href="view_users.php" class="btn">Open</a>
        </div>

        <!-- View Orders -->
        <div class="card">
            <i class="fa-solid fa-cart-shopping"></i>
            <div class="card-title">View Orders</div>
            <a href="view_orders.php" class="btn">Open</a>
        </div>

        <!-- View Messages -->
        <div class="card">
            <i class="fa-solid fa-envelope"></i>
            <div class="card-title">View Messages</div>
            <a href="view_messages.php" class="btn">Open</a>
        </div>

        <!-- Logout -->
        <div class="card">
            <i class="fa-solid fa-right-from-bracket"></i>
            <div class="card-title">Logout</div>
            <a href="logout.php" class="btn">Logout</a>
        </div>

    </div>

</div>

</body>
</html>

