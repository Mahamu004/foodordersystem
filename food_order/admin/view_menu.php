<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include("../db_connect.php");
$result = mysqli_query($conn, "SELECT * FROM food_items ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menu Items</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            margin: 0;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: #333;
            font-size: 35px;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: #ff4d4d;
            color: white;
            padding: 14px;
            font-size: 17px;
            text-align: center;
        }

        td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #eee;
            font-size: 15px;
        }

        tr:hover td {
            background: #fff5f5;
        }

        img {
            width: 70px;
            height: 70px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #ddd;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            color: white;
            margin: 0 5px;
        }

        .edit-btn {
            background: #007bff;
        }
        .edit-btn:hover {
            background: #0056b3;
        }

        .delete-btn {
            background: #dc3545;
        }
        .delete-btn:hover {
            background: #a71d2a;
        }

        .top-bar {
            text-align: right;
            margin-bottom: 20px;
        }

        .add-btn {
            background: #28a745;
            padding: 10px 18px;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
        }

        .add-btn:hover {
            background: #1c7c33;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top-bar">
        <a href="add_food.php" class="add-btn">+ Add New Item</a>
    </div>

    <h1>🍽️ Menu Items</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Image</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td>₹<?= $row['price'] ?></td>
            <td><img src="../uploads/<?= $row['image'] ?>"></td>

            <td>
                <a href="edit_food.php?id=<?= $row['id'] ?>" class="btn edit-btn">Edit</a>
                <a href="delete_food.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('Are you sure you want to delete this item?');"
                   class="btn delete-btn">
                   Delete
                </a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>
