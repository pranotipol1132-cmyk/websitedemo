<?php
// session_start();
include('config/constants.php');

$user_id = $_SESSION['user_id'] ?? null;

if(!$user_id){
    header("Location: userlogin.php");
    exit();
}

$food_id = $_GET['food_id'];

// get food details
$sql = "SELECT * FROM tbl_food WHERE id=$food_id";
$res = mysqli_query($conn, $sql);

if(mysqli_num_rows($res) == 1){
    $row = mysqli_fetch_assoc($res);

    $title = $row['title'];
    $price = $row['price'];
    $image = $row['image_name'];

    // check already exists
    $check = mysqli_query($conn, "SELECT * FROM tbl_cart WHERE user_id='$user_id' AND food_id='$food_id'");

    if(mysqli_num_rows($check) > 0){

        mysqli_query($conn, "UPDATE tbl_cart SET qty = qty + 1 WHERE user_id='$user_id' AND food_id='$food_id'");

    } else {

        $sql2 = "INSERT INTO tbl_cart SET
        user_id='$user_id',
        food_id='$food_id',
        title='$title',
        price='$price',
        image='$image',
        qty=1
        ";

        mysqli_query($conn, $sql2);
    }

}

header("Location: cart.php");
exit();
?>