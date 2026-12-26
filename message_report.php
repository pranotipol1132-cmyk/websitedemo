<?php
include('config/constants.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Message Report</title>

    <style>

        body{
            font-family: Arial, sans-serif;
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
            border:1px solid #000;
        }

        th, td{
            padding:10px;
            text-align:center;
        }

        .btn{
            background:green;
            color:white;
            padding:10px 15px;
            border:none;
            cursor:pointer;
        }

        .form-box{
            margin-top:20px;
        }

    </style>

</head>

<body>

<h1>Contact Message Report</h1>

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

    $from_date = mysqli_real_escape_string($conn,$_POST['from_date']);
    $to_date   = mysqli_real_escape_string($conn,$_POST['to_date']);

    $sql = "SELECT * FROM contact_messages
            WHERE DATE(created_at)
            BETWEEN '$from_date' AND '$to_date'
            ORDER BY created_at DESC";

    $res = mysqli_query($conn,$sql);

    $count = mysqli_num_rows($res);

    ?>

    <br>

    <h3>
        Report From : <?php echo $from_date; ?>
        To <?php echo $to_date; ?>
    </h3>

    <h3>
        Total Messages : <?php echo $count; ?>
    </h3>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Created Date</th>
        </tr>

        <?php

        if($count>0)
        {
            while($row=mysqli_fetch_assoc($res))
            {
                ?>

                <tr>

                    <td><?php echo $row['id']; ?></td>

                    <td><?php echo $row['name']; ?></td>

                    <td><?php echo $row['email']; ?></td>

                    <td><?php echo $row['subject']; ?></td>

                    <td><?php echo $row['message']; ?></td>

                    <td><?php echo $row['created_at']; ?></td>

                </tr>

                <?php
            }
        }
        else
        {
            ?>

            <tr>
                <td colspan="6">
                    No Messages Found
                </td>
            </tr>

            <?php
        }

        ?>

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