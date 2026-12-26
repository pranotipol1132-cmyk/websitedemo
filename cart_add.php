<?php
session_start();
include('config/constants.php');

$user_id = $_SESSION['user'];
$food_id = $_GET['food_id'];

$sql = "SELECT * FROM tbl_food WHERE id=$food_id";
$res = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($res);

$title = $row['title'];
$price = $row['price'];
$image = $row['image_name'];

$sql2 = "INSERT INTO tbl_cart SET
user_id=$user_id,
food_id=$food_id,
title='$title',
price=$price,
image='$image',
qty=1
";

mysqli_query($conn, $sql2);

header("Location: cart.php");
exit();
?>
