<?php
session_start();
include "db_connect.php";

// Fetch menu items
$items = [];
$sql = "SELECT id, name, description, price, image FROM food_items";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

// Cart count
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $c) {
        $cart_count += $c['qty'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>FoodHub - Online Food Ordering</title>

<style>

/* ------------------ NAVBAR ------------------ */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #ff4d4d;
    padding: 15px 40px;
    color: white;
    position: sticky;
    top: 0;
    z-index: 999;
}
.nav-links a {
    color: white;
    margin-left: 20px;
    font-weight: bold;
}

/* Cart bubble */
.cart-link {
    position: relative;
}
.cart-bubble {
    background: #fff;
    color: #ff4d4d;
    padding: 3px 8px;
    font-size: 12px;
    border-radius: 50%;
    font-weight: bold;
}


/* Login / Logout buttons (better contrast on red navbar) */
.login-btn, .logout-btn {
    background: #ffffff22;      /* transparent white */
    color: white !important;    /* text stays white */
    padding: 7px 14px;
    border-radius: 6px;
    font-weight: bold;
    border: 1px solid #fff;
}

.login-btn:hover, .logout-btn:hover {
    background: #ffffff44;
    color: #fff;
}


/* Username */
.user-text {
    color: #fff;
    margin-left: 15px;
    font-weight: bold;
}

/* ------------------ HERO ------------------ */
.hero {
    background: url('images/banner.jpg') center/cover no-repeat;
    height: 70vh;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    color: white;
    text-align: center;
}

/* ------------------ MENU SECTION ------------------ */
.menu { padding: 50px; text-align: center; }
.menu-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}
.item {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.item img {
    width: 100%;
    height: 200px;
    border-radius: 10px;
    object-fit: cover;
}
.btn {
    padding: 10px 20px;
    background: #ff4d4d;
    color: white;
    border-radius: 5px;
}

/* ------------------ CONTACT US ------------------ */
.contact {
    padding: 50px;
    background: #fff5f5;
}
.contact-box {
    width: 60%;
    margin: 30px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}
.contact-box input, .contact-box textarea {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
}

/* ------------------ FOOTER ------------------ */
footer {
    background: #333;
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: 50px;
}
</style>

</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2>FoodHub</h2>

    <div class="nav-links">
        <a href="#home">Home</a>
        <a href="#menu">Menu</a>
        <a href="#contact">Contact</a>

        <a href="cart.php" class="cart-link">
            Cart <span class="cart-bubble"><?= $cart_count ?></span>
        </a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="track_orders.php">My Orders</a>
            <span class="user-text">Hi, <?= $_SESSION['user_name'] ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        <?php else: ?>
            <a href="login.php" class="login-btn">Login</a>
        <?php endif; ?>
    </div>
</div>

<!-- HERO SECTION -->
<div class="hero" id="home">
    <h1>Delicious Food Ordered Fast</h1>
    <p>Choose your favourite meal and get it delivered quickly.</p>
    <button class="btn" onclick="location.href='#menu'">Order Now</button>
</div>

<!-- MENU SECTION -->
<div class="menu" id="menu">
    <h2>Our Popular Dishes</h2>

    <div class="menu-container">
        <?php foreach ($items as $food): ?>
            <div class="item">
                <img src="uploads/<?= $food['image'] ?>">
                <h3><?= $food['name'] ?></h3>
                <p><?= $food['description'] ?></p>
                <p><b>₹<?= number_format($food['price']) ?></b></p>

                <a class="btn" href="add_to_cart.php?id=<?= $food['id'] ?>">Add to Cart</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'sent'): ?>
    <p style="color: green; text-align:center; font-weight:bold;">
        ✔️ Message sent successfully!
    </p>
<?php endif; ?>

<!-- CONTACT US -->
<!-- CONTACT SECTION -->
<div class="contact" id="contact">
    <h2>Contact Us</h2>

    <div class="contact-box">
        <form action="contact_process.php" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <textarea name="message" rows="5" placeholder="Message..." required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </div>
</div>



<!-- FOOTER -->
<footer>
    © 2025 FoodHub | Online Food Ordering Website
</footer>

</body>
</html>
