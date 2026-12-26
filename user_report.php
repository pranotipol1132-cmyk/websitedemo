
<?php
include('config/constants.php');

$search="";

if(isset($_GET['search']))
{
    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $sql = "SELECT * FROM users
            WHERE name LIKE '%$search%'
            OR email LIKE '%$search%'
            ORDER BY id";
}
else
{
    $sql = "SELECT * FROM users ORDER BY id";
}

$res = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>User Parameterized Report</title>
<style>
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    border:1px solid black;
    padding:8px;
    text-align:center;
}
</style>
</head>
<body>

<h2>User Parameterized Report</h2>

<form method="GET">
    Search User :
    <input type="text" name="search"
           value="<?php echo $search; ?>">
    <input type="submit" value="Search">
</form>

<br>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Created Date</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($res))
{
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
</tr>
<?php
}
?>

</table>

</body>
</html>
