<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Flowers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Place Your Order</h2>

<nav class="nav">
    <ul>
        <li><a href="index.php" class="active">HOME</a></li>
        <li><a href="shop.php">SHOP</a></li>
        <li><a href="contact.php">ORDER</a></li>
    </ul>
</nav>


<form method="post" action="order_action.php">
    <input type="text" name="name" placeholder="Your Name" required><br><br>
    <input type="text" name="phone" placeholder="Phone Number" required><br><br>

    <label>Flower:</label>
    <select name="flower" required>
        <option value="Roses">Roses</option>
        <option value="Tulips">Tulips</option>
        <option value="Lilies">Lilies</option>
    </select><br><br>

    <input type="number" name="quantity" placeholder="Quantity" required><br><br>

    <textarea name="message" placeholder="Message"></textarea><br><br>

    <button type="submit">Place Order</button>
</form>

</body>
</html>
