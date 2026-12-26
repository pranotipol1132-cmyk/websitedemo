<?php
include('config/constants.php');

$from_date = '';
$to_date = '';

$where = "";

if(isset($_GET['search']))
{
    $from_date = mysqli_real_escape_string($conn, $_GET['from_date']);
    $to_date   = mysqli_real_escape_string($conn, $_GET['to_date']);

    if(!empty($from_date) && !empty($to_date))
    {
        $where = " WHERE DATE(order_date) BETWEEN '$from_date' AND '$to_date' ";
    }
}

$sql = "SELECT * FROM tbl_order $where ORDER BY order_id DESC";
$res = mysqli_query($conn, $sql);

$total_orders = 0;
$total_sales = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>WOW FOOD - Bill Report</title>

    <style>

    body{
        font-family: Arial, sans-serif;
        background:#f5f5f5;
        margin:0;
        padding:20px;
    }

    .container{
        width:95%;
        margin:auto;
        background:#fff;
        padding:20px;
        border-radius:10px;
        box-shadow:0 0 10px rgba(0,0,0,0.1);
    }

    h1{
        text-align:center;
        color:#ff6b35;
        margin-bottom:20px;
    }

    .filter-box{
        text-align:center;
        margin-bottom:20px;
    }

    input[type="date"]{
        padding:8px;
        margin:5px;
    }

    .btn{
        padding:10px 18px;
        border:none;
        border-radius:5px;
        cursor:pointer;
        color:white;
        font-size:14px;
    }

    .search-btn{
        background:#28a745;
    }

    .print-btn{
        background:#007bff;
    }

    table{
        width:100%;
        border-collapse:collapse;
        margin-top:20px;
    }

    table th{
        background:#ff6b35;
        color:white;
    }

    table th,
    table td{
        border:1px solid #ddd;
        padding:10px;
        text-align:center;
    }

    table tr:nth-child(even){
        background:#f9f9f9;
    }

    .summary{
        display:flex;
        justify-content:center;
        gap:20px;
        margin-top:25px;
    }

    .card{
        background:#fff3e0;
        border:2px solid #ff9800;
        padding:20px;
        width:250px;
        text-align:center;
        border-radius:10px;
    }

    .card h2{
        color:#ff6b35;
        margin:0;
    }

    @media print{

        .filter-box{
            display:none;
        }

        body{
            background:white;
        }

        .container{
            box-shadow:none;
        }

    }

    </style>

</head>

<body>

<div class="container">

    <h1>🍔 WOW FOOD BILL REPORT</h1>

    <div class="filter-box">

        <form method="GET">

            <label>From Date</label>
            <input type="date" name="from_date" value="<?php echo $from_date; ?>">

            <label>To Date</label>
            <input type="date" name="to_date" value="<?php echo $to_date; ?>">

            <button type="submit" name="search" class="btn search-btn">
                Search
            </button>

            <button type="button" onclick="window.print()" class="btn print-btn">
                Print Report
            </button>

        </form>

    </div>

    <table>

        <tr>
            <th>Order ID</th>
            <th>Customer Name</th>
            <th>Food Item</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Payment Method</th>
            <th>Payment Status</th>
            <th>Order Status</th>
            <th>Order Date</th>
        </tr>

        <?php

        if(mysqli_num_rows($res) > 0)
        {
            while($row = mysqli_fetch_assoc($res))
            {
                $total_orders++;
                $total_sales += $row['total'];
        ?>

        <tr>

            <td><?php echo $row['order_id']; ?></td>

            <td><?php echo $row['customer_name']; ?></td>

            <td><?php echo $row['food']; ?></td>

            <td>₹<?php echo $row['price']; ?></td>

            <td><?php echo $row['quantity']; ?></td>

            <td>₹<?php echo $row['total']; ?></td>

            <td><?php echo $row['payment_method']; ?></td>

            <td><?php echo $row['payment_status']; ?></td>

            <td><?php echo $row['status']; ?></td>

            <td><?php echo $row['order_date']; ?></td>

        </tr>

        <?php
            }
        }
        else
        {
        ?>

        <tr>
            <td colspan="10">No Orders Found</td>
        </tr>

        <?php
        }
        ?>

    </table>

    <div class="summary">

        <div class="card">
            <h2><?php echo $total_orders; ?></h2>
            <p>Total Orders</p>
        </div>

        <div class="card">
            <h2>₹<?php echo number_format($total_sales,2); ?></h2>
            <p>Total Sales</p>
        </div>

    </div>

</div>

</body>
</html>