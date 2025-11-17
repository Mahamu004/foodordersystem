<?php
session_start();
include("../db_connect.php");

// Fetch users
$sql = "SELECT * FROM users";
$res = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Users</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f7f9fc;
        margin: 0;
        padding: 30px;
    }

    .container {
        max-width: 800px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
        font-size: 32px;
        letter-spacing: 1px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #ff4d4d;
        color: white;
        padding: 12px;
        font-size: 17px;
        text-align: center;
    }

    td {
        padding: 12px;
        font-size: 16px;
        text-align: center;
        border-bottom: 1px solid #eee;
    }

    tr:hover {
        background: #fff5f5;
    }

</style>
</head>

<body>

<div class="container">
    <h2>👥 Registered Users</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($res)) : ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
        </tr>
        <?php endwhile; ?>

    </table>
</div>

</body>
</html>
