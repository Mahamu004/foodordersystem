<?php
session_start();
include("../db_connect.php");

// Fetch all messages
$sql = "SELECT * FROM contact_messages ORDER BY id DESC";
$res = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages</title>
    <style>
        body { font-family: Arial; background:#f7f7f7; padding:20px; }
        h2 { text-align:center; margin-bottom:20px; }

        table {
            width: 100%;
            background:white;
            border-collapse: collapse;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #ff4d4d;
            color: white;
        }

        tr:hover {
            background: #f9f9f9;
        }
    </style>
</head>
<body>

<h2>📩 Contact Messages</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
        <th>Date</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($res)): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
        <td><?= $row['created_at'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
