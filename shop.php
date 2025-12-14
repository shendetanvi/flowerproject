<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Shop Flowers</title>
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff6f8;
        }

        /* HEADER */
        header {
            background: white;
            padding: 15px 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo {
            text-align: center;
            font-size: 24px;
            letter-spacing: 3px;
            margin-bottom: 10px;
        }

        nav {
            display: flex;
            justify-content: center;
            gap: 40px;
        }

        nav a {
            text-decoration: none;
            color: black;
            font-weight: 600;
            letter-spacing: 1px;
        }

        nav a:hover {
            border-bottom: 2px solid black;
        }

        /* SHOP SECTION */
        .shop-container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
        }

        .shop-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .shop-items {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .item {
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            padding: 25px;
            text-align: center;
            transition: transform 0.3s;
        }

        .item:hover {
            transform: translateY(-5px);
        }

        .item h3 {
            margin: 10px 0;
        }

        .price {
            font-size: 18px;
            margin: 10px 0;
            color: #444;
        }

        .item a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 22px;
            background: black;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .item a:hover {
            background: #333;
        }
    </style>
</head>

<body>

<header>
    <div class="logo">FLOWER SHOP</div>
    <nav>
        <a href="index.php">HOME</a>
        <a href="shop.php">SHOP</a>
        <a href="order.php">ORDER</a>
        <a href="logout.php">LOGOUT</a>
    </nav>
</header>

<div class="shop-container">
    <h2 class="shop-title">SHOP FLOWERS</h2>

    <div class="shop-items">
        <div class="item">
            <h3>🌹 Roses</h3>
            <p class="price">₹100</p>
            <a href="order.php">Order Now</a>
        </div>

        <div class="item">
            <h3>🌷 Tulips</h3>
            <p class="price">₹90</p>
            <a href="order.php">Order Now</a>
        </div>

        <div class="item">
            <h3>🌸 Lilies</h3>
            <p class="price">₹80</p>
            <a href="order.php">Order Now</a>
        </div>
    </div>
</div>

</body>
</html>
