<?php
$con = mysqli_connect("localhost", "root", "", "flower_shop");

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
