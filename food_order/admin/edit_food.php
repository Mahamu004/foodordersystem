<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: admin_login.php"); 
    exit(); 
}

include("../db_connect.php");

// Validate ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid ID.");
}

$id = intval($_GET['id']);

// Fetch food details
$sql = "SELECT * FROM food_items WHERE id = $id LIMIT 1";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Food item not found.");
}

$food = mysqli_fetch_assoc($result);

// Update process
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    // Image upload
    if (!empty($_FILES['image']['name'])) {
        $img = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $img);
    } else {
        $img = $food['image'];
    }

    $update_sql = "UPDATE food_items 
                   SET name='$name', price='$price', image='$img' 
                   WHERE id=$id";

    mysqli_query($conn, $update_sql);

    header("Location: admin_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Food</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 40px;
        }

        .container {
            width: 450px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        h2 {
            color: #333;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
            text-align: left;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        img {
            border-radius: 10px;
            margin-top: 10px;
            width: 160px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .btn {
            background: #ff4d4d;
            color: white;
            padding: 10px 20px;
            border: none;
            margin-top: 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            font-weight: bold;
        }

        .btn:hover {
            background: #d93636;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>🍕 Edit Food Item</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Food Name:</label>
        <input type="text" name="name" value="<?= $food['name'] ?>" required>

        <label>Price:</label>
        <input type="number" name="price" value="<?= $food['price'] ?>" required>

        <label>Current Image:</label>
        <img src="../uploads/<?= $food['image'] ?>">

        <label>New Image (optional):</label>
        <input type="file" name="image">

        <button class="btn" name="update">Update</button>
    </form>
</div>

</body>
</html>
