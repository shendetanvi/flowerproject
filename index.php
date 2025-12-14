<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>The Flower Shop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Slider Styles */
        .slider {
            position: relative;
            max-width: 1000px;
            margin: 20px auto;
            overflow: hidden;
        }
        .slides {
            display: none;
        }
        .slides img {
            width: 100%;
            height: auto;
        }
        .slides.active {
            display: block;
        }
        .slider-text {
            position: absolute;
            top: 30%;
            left: 50%;
            transform: translate(-50%, -30%);
            text-align: center;
            color: #fff;
        }
        .hero-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #ff4081;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }
        /* Feature Section */
        .features {
            display: flex;
            justify-content: space-around;
            padding: 50px 20px;
            text-align: center;
        }
        .feature-box h3 {
            margin: 10px 0;
        }
        .feature-box p {
            color: #555;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            padding: 10px 20px;
            background: #f0f0f0;
        }
        .header {
            margin-bottom: 20px;
        }
        .menu {
            display: flex;
            justify-content: center;
            background: #333;
        }
        .menu a {
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
        }
        .menu a.active {
            background: #ff4081;
        }
    </style>
</head>
<body>

<!-- TOP BAR -->
<div class="top-bar">
    <span>INR ▾</span>
    <span class="top-right">
        <?php if(isset($_SESSION['user_name'])): ?>
            Welcome, <?php echo $_SESSION['user_name']; ?> |
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a> | <a href="register.php">Register</a>
        <?php endif; ?>
    </span>
</div>

<header class="header">
    <div class="top-bar">
        <span class="currency">INR ▾</span>
        <h1 class="logo">FLOWER SHOP</h1>
        <div class="icons">
            <a href="login.php">👤</a>
            <a href="#">🔍</a>
            <a href="order.php">🛒</a>
        </div>
    </div>

    <nav class="menu">
        <a href="index.php" class="active">HOME</a>
        <a href="shop.php">SHOP</a>
        <a href="order.php">ORDER</a>
    </nav>
</header>

<!-- HERO SLIDER -->
<section class="slider">
    <div class="slides fade">
        <img src="images/slide1.jpg" alt="Slide 1">
    </div>
    <div class="slides fade">
        <img src="images/slide2.jpg" alt="Slide 2">
    </div>
    <div class="slides fade">
        <img src="images/slide3.jpg" alt="Slide 3">
    </div>
    <div class="slides fade">
        <img src="images/tulip.jpg" alt="Tulip">
    </div>

    <div class="slider-text">
        <h2>Luxury Flowers Delivered Fresh</h2>
        <p>Handcrafted bouquets for every occasion</p>
        <a href="shop.php" class="hero-btn">SHOP COLLECTION</a>
    </div>
</section>

<!-- FEATURE SECTION -->
<section class="features">
    <div class="feature-box">
        🌹
        <h3>Fresh Flowers</h3>
        <p>Picked daily for best quality</p>
    </div>
    <div class="feature-box">
        🚚
        <h3>Fast Delivery</h3>
        <p>Same day delivery available</p>
    </div>
    <div class="feature-box">
        💝
        <h3>Perfect Gifts</h3>
        <p>For every occasion</p>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <p style="text-align:center; padding:20px; background:#f0f0f0;">&copy; “Where Every Flower Tells a Story.” 🌸.</p>
</footer>

<!-- SLIDER SCRIPT -->
<script>
let slideIndex = 0;

function showSlides() {
    const slides = document.getElementsByClassName("slides"); // get slides dynamically
    for (let i = 0; i < slides.length; i++) {
        slides[i].classList.remove("active");
    }
    slideIndex++;
    if (slideIndex > slides.length) { slideIndex = 1; }
    slides[slideIndex - 1].classList.add("active");
    setTimeout(showSlides, 4000); // change every 4 seconds
}

// Start slider after page loads
window.onload = showSlides;
</script>

</body>
</html>
