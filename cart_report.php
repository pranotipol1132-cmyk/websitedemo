<?php
include('config/constants.php');

// Check login
$user_id = $_SESSION['user_id'] ?? 0;

if (!$user_id) {
    header("Location:userlogin.php");
    exit();
}

// Prepare query
$sql = "SELECT title, price, qty, image
        FROM tbl_cart
        WHERE user_id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare Failed: " . mysqli_error($conn));
}

// Bind parameter
mysqli_stmt_bind_param($stmt, "i", $user_id);

// Execute
if (!mysqli_stmt_execute($stmt)) {
    die("Execute Failed: " . mysqli_stmt_error($stmt));
}

// Get result
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart Report</title>

    <style>
        body{
            font-family: Arial, sans-serif;
        }

        h2{
            text-align:center;
            margin-top:20px;
        }

        table{
            width:80%;
            margin:auto;
            border-collapse:collapse;
        }

        th, td{
            border:1px solid #000;
            padding:10px;
            text-align:center;
        }

        th{
            background:#ff6b35;
            color:white;
        }

        img{
            width:80px;
            height:80px;
            object-fit:cover;
        }

        .print-btn{
            background:#28a745;
            color:white;
            border:none;
            padding:10px 20px;
            cursor:pointer;
            border-radius:5px;
        }

        .print-btn:hover{
            background:#218838;
        }

        @media print{
            .print-btn{
                display:none;
            }
        }
    </style>
</head>

<body>

<h2>Cart Report</h2>

<table>
    <tr>
        <th>Image</th>
        <th>Food Name</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Subtotal</th>
    </tr>

<?php
if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        $subtotal = $row['price'] * $row['qty'];
        $total += $subtotal;
?>
        <tr>
            <td>
                <img src="images/food/<?php echo $row['image']; ?>" alt="">
            </td>

            <td><?php echo $row['title']; ?></td>

            <td>₹<?php echo number_format($row['price'], 2); ?></td>

            <td><?php echo $row['qty']; ?></td>

            <td>₹<?php echo number_format($subtotal, 2); ?></td>
        </tr>
<?php
    }
} else {
?>
    <tr>
        <td colspan="5">No items found in cart.</td>
    </tr>
<?php
}
?>

    <tr>
        <td colspan="4"><strong>Grand Total</strong></td>
        <td><strong>₹<?php echo number_format($total, 2); ?></strong></td>
    </tr>

</table>

<br>

<center>
    <button class="print-btn" onclick="window.print()">
        Print Report
    </button>
</center>

</body>
</html>