<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Website - Home</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
    <header>
        <h1>Welcome to Our Luxurious Hotel</h1>
    </header>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="menu.php">Menu</a>
        <a href="order.php">Order</a>
        <a href="gallery.php">Gallery</a>
        <a href="contact.php">Contact Us</a>
        <?php if(isset($_SESSION['user'])): ?>
            <a href="view_orders.php">View Orders</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
    <main>
        <h2>Home Page</h2>
        <p>Welcome to our hotel. We offer the best dining experience with our delicious menu items. Explore our gallery and place your orders online.</p>
        <div class="gallery">
            <img src="/pics/hotel.jpg" alt="Hotel View">
        </div>
    </main>
    <footer>
        <p>&copy; 2030 Our Hotel. All rights reserved.</p>
    </footer>
</body>
</html>