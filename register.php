<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("dbconnect.php");

$message = "";

// Handle registration
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullname = mysqli_real_escape_string($con, $_POST['fullname']);
    $email    = mysqli_real_escape_string($con, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($con, "SELECT id FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $message = "Email already registered";
    } else {

        $query = "INSERT INTO users (fullname, email, password)
                  VALUES ('$fullname', '$email', '$password')";

        if (mysqli_query($con, $query)) {
            $message = "Registration successful! Please login.";
        } else {
            $message = "Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | Flower Shop</title>

<style>
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background:#fff;
}

.header{
    text-align:center;
    padding:25px 0;
    font-size:20px;
    letter-spacing:4px;
}

.container{
    max-width:400px;
    margin:60px auto;
    text-align:center;
}

h2{
    letter-spacing:3px;
    margin-bottom:10px;
}

.subtitle{
    color:#666;
    font-size:14px;
    margin-bottom:30px;
}

input{
    width:100%;
    padding:14px;
    margin-bottom:15px;
    border:1px solid #ccc;
    font-size:14px;
}

button{
    width:100%;
    padding:14px;
    background:#f3c6df;
    border:none;
    font-size:14px;
    letter-spacing:2px;
    cursor:pointer;
}

button:hover{
    background:#e9aecd;
}

.msg{
    margin-bottom:15px;
    color:#c0392b;
}

.success{
    color:#27ae60;
}

.login-link{
    margin-top:20px;
    font-size:14px;
}

.login-link a{
    text-decoration:none;
    color:#000;
}
</style>

</head>
<body>

<div class="header">THE FLOWER SHOP</div>

<div class="container">
    <h2>REGISTER</h2>
    <div class="subtitle">Create your account</div>

    <?php if($message): ?>
        <div class="msg <?php echo (strpos($message,'successful')!==false)?'success':''; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">REGISTER</button>
    </form>

    <div class="login-link">
        Already have an account? <a href="login.php">Login</a>
    </div>
</div>

</body>
</html>
