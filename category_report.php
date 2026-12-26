<?php
include('config/constants.php');

$category = null;
$res2 = null;

if(isset($_GET['search']))
{
    $category_id = mysqli_real_escape_string($conn, $_GET['category_id']);
    $category_name = mysqli_real_escape_string($conn, $_GET['category_name']);

    $sql = "SELECT * FROM tbl_category WHERE 1=1";

    if(!empty($category_id))
    {
        $sql .= " AND id='$category_id'";
    }

    if(!empty($category_name))
    {
        $sql .= " AND title LIKE '%$category_name%'";
    }

    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res)>0)
    {
        $category = mysqli_fetch_assoc($res);

        $id = $category['id'];

        $sql2 = "SELECT * FROM tbl_food WHERE category_id='$id'";
        $res2 = mysqli_query($conn,$sql2);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Category Report</title>

    <style>

        body{
            font-family:Arial;
            margin:20px;
        }

        h2{
            text-align:center;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table,th,td{
            border:1px solid #000;
        }

        th{
            background:#f2f2f2;
        }

        th,td{
            padding:10px;
            text-align:center;
        }

        .btn{
            background:green;
            color:white;
            border:none;
            padding:10px 20px;
            cursor:pointer;
        }

        .search-box{
            border:1px solid #ccc;
            padding:15px;
            margin-bottom:20px;
        }

        input[type=text]{
            padding:8px;
            width:250px;
        }

        @media print{
            .btn,
            .search-box{
                display:none;
            }
        }

    </style>
</head>
<body>

<button class="btn" onclick="window.print()">Print Report</button>

<h2>Category Report</h2>

<div class="search-box">

<form method="GET">

    <label><b>Category ID :</b></label>
    <input type="text" name="category_id">

    &nbsp;&nbsp;

    <label><b>Category Name :</b></label>
    <input type="text" name="category_name">

    &nbsp;&nbsp;

    <input type="submit" name="search" value="Search" class="btn">

</form>

</div>

<?php
if(isset($_GET['search']))
{
    if($category)
    {
?>

<table>
    <tr>
        <th>ID</th>
        <td><?php echo $category['id']; ?></td>
    </tr>

    <tr>
        <th>Category Name</th>
        <td><?php echo $category['title']; ?></td>
    </tr>

    <tr>
        <th>Image</th>
        <td><?php echo $category['image_name']; ?></td>
    </tr>

    <tr>
        <th>Featured</th>
        <td><?php echo $category['featured']; ?></td>
    </tr>

    <tr>
        <th>Active</th>
        <td><?php echo $category['active']; ?></td>
    </tr>
</table>

<br><br>

<h2>Foods Under This Category</h2>

<table>

<tr>
    <th>Sr No</th>
    <th>Food Name</th>
    <th>Description</th>
    <th>Price</th>
</tr>

<?php

$sn=1;

if(mysqli_num_rows($res2)>0)
{
    while($food=mysqli_fetch_assoc($res2))
    {
?>

<tr>
    <td><?php echo $sn++; ?></td>
    <td><?php echo $food['title']; ?></td>
    <td><?php echo $food['description']; ?></td>
    <td>Rs. <?php echo $food['price']; ?></td>
</tr>

<?php
    }
}
else
{
?>

<tr>
    <td colspan="4">No Foods Found</td>
</tr>

<?php
}
?>

</table>

<?php
    }
    else
    {
        echo "<h3 style='color:red;text-align:center;'>Category Not Found</h3>";
    }
}
?>

</body>
</html>