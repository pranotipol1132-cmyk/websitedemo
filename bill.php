<?php

include('config/constants.php');

if(!isset($_GET['order_id']))
{
    die("Invalid Order ID");
}

$order_id = (int)$_GET['order_id'];

$sql = "SELECT * FROM tbl_order WHERE order_id = $order_id";
$res = mysqli_query($conn, $sql);

if(mysqli_num_rows($res) == 0)
{
    die("Order Not Found");
}

$row = mysqli_fetch_assoc($res);

$order_date = $_SESSION['bill_order_date'];

$sql_items = "SELECT * FROM tbl_order
              WHERE order_date='$order_date'";

$res_items = mysqli_query($conn,$sql_items);

$grand_total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>WOW FOOD - Bill Receipt</title>

    <style>

    body{
        margin:0;
        padding:20px;
        background:linear-gradient(135deg,#fff3e0,#ffe0b2);
        font-family:'Segoe UI',sans-serif;
    }

    .bill{
        width:750px;
        margin:auto;
        background:#fff;
        border-radius:20px;
        padding:30px;
        box-shadow:0 10px 30px rgba(0,0,0,0.15);
    }

    .logo{
        text-align:center;
    }

    .logo h1{
        color:#ff6b35;
        font-size:42px;
        margin-bottom:5px;
    }

    .logo p{
        color:#666;
        margin-top:0;
    }

    .section-title{
        background:#ff6b35;
        color:white;
        padding:10px 15px;
        border-radius:8px;
        margin-top:20px;
        font-size:18px;
        font-weight:bold;
    }

    .info{
        display:flex;
        justify-content:space-between;
        padding:10px 0;
        border-bottom:1px dashed #ddd;
        font-size:16px;
    }

    .info span:first-child{
        font-weight:bold;
        color:#333;
    }

    .total-box{
        background:#fff3e0;
        padding:20px;
        margin-top:20px;
        border-radius:10px;
        text-align:center;
        border:2px dashed #ff9800;
    }

    .total-box h2{
        margin:0;
        color:#ff6b35;
    }

    .paid{
        color:green;
        font-weight:bold;
    }

    .pending{
        color:red;
        font-weight:bold;
    }

    .print-btn{
        margin-top:25px;
        background:#28a745;
        color:white;
        border:none;
        padding:12px 30px;
        border-radius:50px;
        cursor:pointer;
        font-size:16px;
        transition:0.3s;
    }

    .print-btn:hover{
        background:#218838;
    }

    .footer{
        text-align:center;
        margin-top:20px;
        color:#777;
        font-size:14px;
    }

    @media print{

        body{
            background:white;
        }

        .bill{
            box-shadow:none;
            border:1px solid #000;
        }

        .print-btn{
            display:none;
        }

    }

    </style>

</head>

<body>

<div class="bill">

    <div class="logo">
        <h1>🍔 WOW FOOD</h1>
        <p>Fresh Food Delivered Fast</p>
    </div>

    <hr>

    <div class="section-title">
        Customer Details
    </div>

    <div class="info">
        <span>Order ID</span>
        <span>#<?php echo $row['order_id']; ?></span>
    </div>

    <div class="info">
        <span>Customer Name</span>
        <span><?php echo $row['customer_name']; ?></span>
    </div>

    <div class="info">
        <span>Contact</span>
        <span><?php echo $row['customer_contact']; ?></span>
    </div>

    <div class="info">
        <span>Email</span>
        <span><?php echo $row['customer_email']; ?></span>
    </div>

    <div class="info">
        <span>Address</span>
        <span><?php echo $row['customer_address']; ?></span>
    </div>

    <div class="section-title">
        Order Details
    </div>

   <?php while($item=mysqli_fetch_assoc($res_items)){ ?>

<div class="info">
    <span>Food Item</span>
    <span><?php echo $item['food']; ?></span>
</div>

<div class="info">
    <span>Price</span>
    <span>₹<?php echo $item['price']; ?></span>
</div>

<div class="info">
    <span>Quantity</span>
    <span><?php echo $item['quantity']; ?></span>
</div>

<?php
$grand_total += $item['total'];
}
?>

   <div class="total-box">
    <h2>Total Amount : ₹<?php echo $grand_total; ?></h2>
</div>

    <div class="section-title">
        Payment Information
    </div>

    <div class="info">
        <span>Payment Method</span>
        <span><?php echo $row['payment_method']; ?></span>
    </div>

    <div class="info">
        <span>Payment Status</span>
        <span class="<?php echo ($row['payment_status']=='Paid') ? 'paid' : 'pending'; ?>">
            <?php echo $row['payment_status']; ?>
        </span>
    </div>

    <div class="info">
        <span>Order Status</span>
        <span><?php echo $row['status']; ?></span>
    </div>

    <div class="info">
        <span>Order Date</span>
        <span><?php echo $row['order_date']; ?></span>
    </div>

    <center>
        <button class="print-btn" onclick="window.print()">
            🖨 Print Bill
        </button>
    </center>

    <div class="footer">
        Thank You For Ordering With WOW FOOD ❤️
    </div>

</div>

</body>
</html>