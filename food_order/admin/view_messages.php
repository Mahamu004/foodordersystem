<?php
include("../db_connect.php");

// Correct SQL + run query
$sql = "SELECT * FROM contact_messages ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages – Admin</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            margin: 40px auto;
        }

        h1 {
            text-align: left;
            color: #333;
            font-size: 34px;
            margin-bottom: 20px;
        }

        .inbox-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            overflow: hidden;
        }

        th {
            background: #ff4d4d;
            color: white;
            padding: 13px;
            font-size: 17px;
            text-align: center;
        }

        td {
            background: #fff;
            padding: 12px;
            border-bottom: 1px solid #eee;
            font-size: 15px;
            text-align: center;
        }

        tr:hover td {
            background: #fff7f7;
        }

        .reply-btn {
            padding: 6px 12px;
            background: #008cff;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .reply-btn:hover {
            background: #0069c0;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>📥 Contact Messages</h1>

    <div class="inbox-card">

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
                <th>Reply</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['message']) ?></td>
                <td><?= $row['created_at'] ?></td>
                <td>
                    <a class="reply-btn" href="reply_message.php?id=<?= $row['id'] ?>">Reply</a>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>

    </div>
</div>

</body>
</html>
