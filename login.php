<?php
// Start session ONLY if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("dbconnect.php");

$error = "";

// Handle login
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) === 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid password ❌";
        }

    } else {
        $error = "Email not registered ❌";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login | Flower Shop</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #ffffff;
        }

        /* Header */
        header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            text-align: center;
            font-size: 22px;
            letter-spacing: 4px;
        }

        /* Navigation */
        nav {
            text-align: center;
            padding: 15px 0;
        }

        nav a {
            margin: 0 20px;
            text-decoration: none;
            color: #000;
            font-size: 13px;
            letter-spacing: 1px;
        }

        /* Login box */
        .login-box {
            max-width: 420px;
            margin: 80px auto;
            text-align: center;
        }

        .login-box h2 {
            letter-spacing: 3px;
            margin-bottom: 10px;
        }

        .login-box p {
            color: #777;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .error {
            color: red;
            margin-top: 10px;
            font-size: 14px;
        }

        .forgot {
            text-align: right;
            margin-top: 8px;
            font-size: 13px;
        }

        .forgot a {
            text-decoration: none;
            color: #666;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            background: #f1c6df;
            border: none;
            font-size: 14px;
            letter-spacing: 2px;
            cursor: pointer;
        }

        button:hover {
            background: #e6a9cc;
        }

        .register {
            margin-top: 25px;
            font-size: 14px;
        }

        .register a {
            text-decoration: none;
            color: #000;
            font-weight: bold;
        }
    </style>
</head>

<body>

<header>THE FLOWER SHOP</header>

<nav>
    <a href="index.php">HOME</a>
    <a href="shop.php">SHOP</a>
    <a href="order.php">ORDER</a>
</nav>

<div class="login-box">
    <h2>LOGIN</h2>
    <p>Please enter your e-mail and password</p>

    <?php if ($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <div class="forgot">
            <a href="#">Forgot password?</a>
        </div>

        <button type="submit">LOGIN</button>
    </form>

    <div class="register">
        Don’t have an account? <a href="register.php">Create one</a>
    </div>
</div>

</body>
</html>
