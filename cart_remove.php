<?php
session_start();
include('config/constants.php');

$user_id = $_SESSION['user_id'] ?? null;

if(!$user_id){
    header("Location: userlogin.php");
    exit();
}

$id = $_GET['id'] ?? 0;

$sql = "DELETE FROM tbl_cart 
        WHERE id='$id' 
        AND user_id='$user_id'";

$res = mysqli_query($conn,$sql);

header("Location: cart.php");
exit();
?>