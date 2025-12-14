<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Login protection
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include("dbconnect.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name     = mysqli_real_escape_string($con, $_POST['name']);
    $phone    = mysqli_real_escape_string($con, $_POST['phone']);
    $flower   = mysqli_real_escape_string($con, $_POST['flower']);
    $season   = mysqli_real_escape_string($con, $_POST['season']);
    $quantity = (int) $_POST['quantity'];
    $msg      = mysqli_real_escape_string($con, $_POST['message']);

    $query = "INSERT INTO orders (name, phone, flower, season, quantity, message)
              VALUES ('$name','$phone','$flower','$season','$quantity','$msg')";

    if (mysqli_query($con, $query)) {
        $message = "✅ Order Placed Successfully 🌸";
    } else {
        $message = "❌ Error: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Flowers - Flower Shop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ORDER PAGE ONLY */
        .order-container {
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .order-container h2 {
            text-align: center;
            margin-bottom: 20px;
            letter-spacing: 2px;
        }

        .order-container input,
        .order-container select,
        .order-container textarea,
        .order-container button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .order-container button {
            background: black;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 20px;
        }

        .order-container button:hover {
            background: #333;
        }

        .msg {
            text-align: center;
            color: green;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="top-bar">
        <span class="currency">INR ▾</span>
        <h1 class="logo">FLOWER SHOP</h1>
        <div class="icons">
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <nav class="menu">
        <a href="index.php">HOME</a>
        <a href="shop.php">SHOP</a>
        <a href="order.php" class="active">ORDER</a>
    </nav>
</header>

<!-- ORDER FORM -->
<div class="order-container">
    <h2>PLACE YOUR ORDER</h2>

    <?php if($message): ?>
        <div class="msg"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="text" name="phone" placeholder="Phone Number" required>

        <select name="flower" required>
            <option value="">Select Flower</option>
            <option value="Roses">Roses</option>
            <option value="Lilies">Lilies</option>
            <option value="Tulips">Tulips</option>
        </select>

        <select name="season" required>
            <option value="">Select Season</option>
            <option value="Winter">Winter</option>
            <option value="Spring">Spring</option>
            <option value="Summer">Summer</option>
            <option value="Monsoon">Monsoon</option>
        </select>

        <input type="number" name="quantity" min="1" placeholder="Quantity" required>
        <textarea name="message" placeholder="Additional Message"></textarea>

        <button type="submit">PLACE ORDER</button>
    </form>
</div>

</body>
</html>
