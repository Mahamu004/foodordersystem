<?php
session_start();
include("db_connect.php");

if (!isset($_GET['id'])) {
    die("Message not found!");
}
$message_id = $_GET['id'];

// Fetch message details
$msg = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM contact_messages WHERE id = $message_id")
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Reply Message</title>
<style>
.box{
    width:50%;
    margin:auto;
    padding:20px;
    background:#fff;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
    margin-top:40px;
    font-family:Arial;
}
textarea,input{
    width:100%;
    padding:10px;
    margin-top:10px;
    border:1px solid #ccc;
    border-radius:5px;
}
button{
    background:#ff4d4d;
    border:none;
    padding:10px 20px;
    color:white;
    margin-top:15px;
    border-radius:5px;
    cursor:pointer;
}
</style>
</head>
<body>

<div class="box">
    <h2>Reply to Message</h2>
    <p><strong>From:</strong> <?= $msg['name'] ?> (<?= $msg['email'] ?>)</p>
    <p><strong>Message:</strong><br><?= $msg['message'] ?></p>

    <form method="POST" action="save_reply.php">
        <textarea name="reply" rows="5" placeholder="Write your reply..." required></textarea>
        <input type="hidden" name="message_id" value="<?= $message_id ?>">
        <button type="submit">Send Reply</button>
    </form>

</div>

</body>
</html>
