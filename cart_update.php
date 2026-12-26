<?php
session_start();
include('config/constants.php');

$user_id = $_SESSION['user_id'] ?? null;

if(!$user_id){
    header("Location: userlogin.php");
    exit();
}

$id = $_GET['id'] ?? 0;
$action = $_GET['action'] ?? '';

$sql = "SELECT * FROM tbl_cart 
        WHERE id='$id' 
        AND user_id='$user_id'";

$res = mysqli_query($conn,$sql);

if(mysqli_num_rows($res) > 0)
{
    $row = mysqli_fetch_assoc($res);
    $qty = $row['qty'];

    if($action == 'plus')
    {
        $qty++;
    }
    elseif($action == 'minus')
    {
        $qty--;

        if($qty <= 0)
        {
            mysqli_query($conn,
                "DELETE FROM tbl_cart 
                 WHERE id='$id' 
                 AND user_id='$user_id'");
                 
            header("Location: cart.php");
            exit();
        }
    }

    mysqli_query($conn,
        "UPDATE tbl_cart 
         SET qty='$qty' 
         WHERE id='$id' 
         AND user_id='$user_id'");
}

header("Location: cart.php");
exit();
?>