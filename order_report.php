<?php
include('config/constants.php');
?>

<!DOCTYPE html>

<html>
<head>
    <title>Order Date Wise Report</title>

<style>
    body{
        font-family: Arial, Helvetica, sans-serif;
        margin:20px;
    }

    h1{
        text-align:center;
    }

    table{
        width:100%;
        border-collapse:collapse;
        margin-top:20px;
    }

    table, th, td{
        border:1px solid black;
    }

    th, td{
        padding:10px;
        text-align:center;
    }

    .btn{
        padding:10px 15px;
        background:green;
        color:white;
        border:none;
        cursor:pointer;
    }

    .form-box{
        margin-top:20px;
    }
</style>

</head>

<body>

<h1>Order Date Wise Report</h1>

<div class="form-box">

<form method="POST">

<label><b>From Date :</b></label>
<input type="date" name="from_date" required>

&nbsp;&nbsp;

<label><b>To Date :</b></label>
<input type="date" name="to_date" required>

&nbsp;&nbsp;

<input type="submit" name="submit" value="Generate Report" class="btn">

</form>

</div>

<?php

if(isset($_POST['submit']))
{
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];

    $sql = "SELECT * FROM tbl_order
            WHERE DATE(order_date)
            BETWEEN '$from_date' AND '$to_date'
            ORDER BY order_date DESC";

    $res = mysqli_query($conn,$sql);

    $count = mysqli_num_rows($res);

    echo "<br>";
    echo "<h3>Report From : $from_date To $to_date</h3>";
    echo "<h3>Total Orders : $count</h3>";

?>

<table>

<tr>
    <th>ID</th>
    <th>Food</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Order Date</th>
    <th>Customer Name</th>
    <th>Contact</th>
    <th>Payment Method</th>
    <th>Payment Status</th>
</tr>

<?php

$grand_total = 0;

while($row=mysqli_fetch_assoc($res))
{
?>

<tr>

<td><?php echo $row['order_id']; ?></td>

<td><?php echo $row['food']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td>₹<?php echo $row['total']; ?></td>

<td><?php echo $row['order_date']; ?></td>

<td><?php echo $row['customer_name']; ?></td>

<td><?php echo $row['customer_contact']; ?></td>

<td><?php echo $row['payment_method']; ?></td>

<td><?php echo $row['payment_status']; ?></td>

</tr>

<?php

$grand_total += $row['total'];

}
?>

<tr>

<td colspan="4">
    <strong>Grand Total</strong>
</td>

<td colspan="6">
    <strong>₹<?php echo $grand_total; ?></strong>
</td>


</tr>

</table>

<br>

<button onclick="window.print()" class="btn">
    Print Report
</button>

<?php
}
?>

</body>
</html>
