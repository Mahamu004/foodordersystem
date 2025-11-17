<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Food Item</title>
    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 450px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #ff4d4d;
            margin-bottom: 25px;
            font-size: 30px;
        }

        input[type="text"], 
        input[type="number"], 
        input[type="file"] {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        .btn {
            background: #ff4d4d;
            color: white;
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            border: none;
            font-size: 16px;
            cursor: pointer;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #e63c3c;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #ff4d4d;
            font-weight: bold;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }

    </style>
</head>

<body>

<div class="container">
    <h2>Add Food Item</h2>

    <form action="add_food_action.php" method="POST" enctype="multipart/form-data">

        <input type="text" name="food_name" placeholder="Food Name" required>

        <input type="number" name="price" placeholder="Price" required>

        <input type="file" name="image" required>

        <button class="btn">Add Food</button>
    </form>

    <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

</body>
</html>
