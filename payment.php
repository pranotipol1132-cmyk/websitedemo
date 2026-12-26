
<?php
include('partials_front/menu.php');

if(!isset($_GET['order_id']))
{
    header("location:".SITEURL);
    exit();
}

$order_id=$_GET['order_id'];

$order_date = $_SESSION['bill_order_date'];

$sql_total = "SELECT SUM(total) AS grand_total
              FROM tbl_order
              WHERE order_date='$order_date'";

$res_total = mysqli_query($conn,$sql_total);
$row_total = mysqli_fetch_assoc($res_total);



?>

<style>

body{
font-family:Arial;
background:white;
}

.payment-box{
width:600px;
margin:50px auto;
background:#55c0df;
padding:30px;
border-radius:10px;
color: black;
}

h2{
text-align:center;
}

input[type=radio]{
margin:10px;
}

button{
background:#ff6b81;
color:white;
border:none;
padding:12px 20px;
cursor:pointer;
}

#upi-box{
display:none;
margin-top:20px;
}

</style>

<div class="payment-box">

<h2>Payment</h2>

<h3>Multiple Food Order</h3>

<p>Total : ₹<?php echo $row_total['grand_total']; ?></p>

<form method="POST">

<label>
<input type="radio" name="payment_method" value="COD" required>
Cash On Delivery
</label>

<br>

<label>
<input type="radio" name="payment_method" value="UPI">
UPI Payment
</label>

<div id="upi-box">

<h3>Scan & Pay</h3>

<img src="images/qr.png" width="250">

<p>UPI ID : foodorder@paytm</p>

</div>

<br><br>

<button type="submit" name="pay">
Proceed
</button>

</form>

</div>

<script>

let radios=document.querySelectorAll('input[name="payment_method"]');

radios.forEach(r=>{

r.addEventListener('change',function(){

if(this.value=="UPI")
{
document.getElementById('upi-box').style.display='block';
}
else
{
document.getElementById('upi-box').style.display='none';
}

});

});

</script>

<?php include('partials_front/footer.php'); ?>

<?php

if(isset($_POST['pay']))
{
    $method = $_POST['payment_method'];

    if($method=="COD")
    {
        $status="Pending";
    }
    else
    {
        $status="Paid";
    }

    $sql2 = "UPDATE tbl_order SET
             payment_method='$method',
             payment_status='$status'
             WHERE order_date='$order_date'";

    mysqli_query($conn,$sql2);

    header("Location: bill.php?order_id=".$order_id);
    exit();
}
?>

