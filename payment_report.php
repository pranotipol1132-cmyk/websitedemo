<?php
include('config/constants.php');

// Payment Status Filter
$payment_status = $_GET['payment_status'] ?? 'All';

// SQL Query
if($payment_status == "Paid")
{
    $sql = "SELECT * FROM tbl_order
            WHERE payment_status='Paid'
            ORDER BY order_date DESC";
}
elseif($payment_status == "Pending")
{
    $sql = "SELECT * FROM tbl_order
            WHERE payment_status='Pending'
            ORDER BY order_date DESC";
}
else
{
    $sql = "SELECT * FROM tbl_order
            ORDER BY order_date DESC";
}

$res = mysqli_query($conn, $sql);

// Total Collection
$total_paid_sql = "SELECT SUM(total) AS total_collection
                   FROM tbl_order
                   WHERE payment_status='Paid'";

$total_paid_res = mysqli_query($conn, $total_paid_sql);
$total_paid_row = mysqli_fetch_assoc($total_paid_res);

$total_collection = $total_paid_row['total_collection'] ?? 0;
?>

<!DOCTYPE html>

<html>
<head>
    <title>Payment Report</title>

<style>
    body{
        font-family: Arial, sans-serif;
        margin:20px;
    }

    h2{
        text-align:center;
    }

    .filters{
        margin-bottom:20px;
    }

    .filters a{
        text-decoration:none;
        padding:10px 15px;
        background:#007bff;
        color:white;
        border-radius:5px;
        margin-right:5px;
    }

    .filters a:hover{
        background:#0056b3;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    table th,
    table td{
        border:1px solid #ddd;
        padding:10px;
        text-align:center;
    }

    table th{
        background:#343a40;
        color:white;
    }

    .paid{
        color:green;
        font-weight:bold;
    }

    .pending{
        color:red;
        font-weight:bold;
    }

    .total-box{
        background:#28a745;
        color:white;
        padding:15px;
        width:250px;
        margin-bottom:20px;
        border-radius:8px;
        font-size:20px;
        font-weight:bold;
    }
</style>


</head>

<body>

<h2>Payment Report</h2>

<div class="total-box">
    Total Collection: ₹<?php echo $total_collection; ?>
</div>

<div class="filters">
    <a href="payment_report.php?payment_status=All">All Orders</a>
    <a href="payment_report.php?payment_status=Paid">Paid</a>
    <a href="payment_report.php?payment_status=Pending">Pending</a>
</div>

<table>
<tr>
    <th>Order ID</th>
    <th>Customer Name</th>
    <th>Food</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Payment Method</th>
    <th>Payment Status</th>
    <th>Order Date</th>
</tr>

<?php

if(mysqli_num_rows($res) > 0)
{
    while($row = mysqli_fetch_assoc($res))
    {
?>

<tr>
    <td><?php echo $row['order_id']; ?></td>
    <td><?php echo $row['customer_name']; ?></td>
    <td><?php echo $row['food']; ?></td>
    <td><?php echo $row['quantity']; ?></td>
    <td>₹<?php echo $row['total']; ?></td>
    <td><?php echo $row['payment_method']; ?></td>

<td>
    <?php
    if($row['payment_status'] == "Paid")
    {
        echo "<span class='paid'>Paid</span>";
    }
    else
    {
        echo "<span class='pending'>Pending</span>";
    }
    ?>
</td>

<td><?php echo $row['order_date']; ?></td>

</tr>

<?php
    }
}
else
{
?>

<tr>
    <td colspan="8">No Orders Found</td>
</tr>
<?php
}
?>

</table>

</body>
</html>