<?php
// session_start();
include('config/constants.php');
include('partials_front/menu.php');

// ✅ LOGIN CHECK
$user_id = $_SESSION['user_id'] ?? null;

// if(!$user_id){
//     header("Location: userlogin.php");
//     exit();
// }
// $cart = $_SESSION['cart'][$user_id] ?? [];
$is_cart_order = false;
$food = null;
$sql_cart = "SELECT * FROM tbl_cart WHERE user_id='$user_id'";
$res_cart = mysqli_query($conn,$sql_cart);
if(isset($_GET['food_id']) && !empty($_GET['food_id'])){

    $food_id = intval($_GET['food_id']);

    $sql = "SELECT * FROM tbl_food WHERE id=$food_id";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res) == 1){
        $food = mysqli_fetch_assoc($res);
    } else {
        header("Location: ".SITEURL);
        exit();
    }

}
else
{
    $is_cart_order = true;

    if(mysqli_num_rows($res_cart) <= 0)
    {
        echo "<h2 style='text-align:center;color:red;'>Cart is Empty!</h2>";
        exit();
    }
}

?>

<!-- ORDER FORM START -->
<section class="food-search">
<div class="container">

<h2 class="text-center text-white">Fill this form to confirm your order</h2>

<form action="" method="POST" class="order">
<fieldset>
<legend>Selected Food</legend>

<?php if(!$is_cart_order){ ?>

    <div class="food-menu-img">
        <?php if($food['image_name'] != ""){ ?>
            <img src="<?php echo SITEURL; ?>images/food/<?php echo $food['image_name']; ?>"
            class="img-responsive img-curve">
        <?php } ?>
    </div>

    <div class="food-menu-desc">
        <h3><?php echo $food['title']; ?></h3>

        <input type="hidden" name="food" value="<?php echo $food['title']; ?>">
        <input type="hidden" name="price" value="<?php echo $food['price']; ?>">

        <p class="food-price">Rs <?php echo $food['price']; ?></p>

        <div class="order-label">Quantity</div>
        <input type="number" name="qty" value="1" min="1" required class="input-responsive">
    </div>

<?php } else { ?>

    <?php
    $grand_total = 0;

   while($item = mysqli_fetch_assoc($res_cart)){
        $item_total = $item['price'] * $item['qty'];
        $grand_total += $item_total;
    ?>

        <div style="border-bottom:1px solid #ddd;padding:10px;">
            <h4><?php echo $item['title']; ?></h4>
            <p>Price: Rs <?php echo $item['price']; ?></p>
            <p>Qty: <?php echo $item['qty']; ?></p>
            <p>Total: Rs <?php echo $item_total; ?></p>
        </div>

   <?php } ?>

<h3 style="color:green;">
    Grand Total: Rs <?php echo $grand_total; ?>
</h3>

<?php
$_SESSION['grand_total'] = $grand_total;
?>

<?php } ?>

</fieldset>

<fieldset>
<legend>Delivery Details</legend>

<input type="text" name="full_name" placeholder="Full Name" required class="input-responsive">

<input type="tel" name="contact" placeholder="Phone" required class="input-responsive">

<input type="email" name="email" placeholder="Email" required class="input-responsive">

<textarea name="address" placeholder="Address" required class="input-responsive"></textarea>

<input type="submit" name="submit" value="Confirm Order" class="btn btn-primary">

</fieldset>

</form>
<?php
// ---------------- ORDER INSERT ----------------
if(isset($_POST['submit']))
{
    $grand_total = 0;

$sql_cart = "SELECT * FROM tbl_cart WHERE user_id='$user_id'";
$res_cart_total = mysqli_query($conn,$sql_cart);

while($cart_item = mysqli_fetch_assoc($res_cart_total))
{
    $grand_total += ($cart_item['price'] * $cart_item['qty']);
}

$_SESSION['grand_total'] = $grand_total;
    $order_date = date("Y-m-d H:i:s");
    $status = "ordered";

    $customer_name = mysqli_real_escape_string($conn,$_POST['full_name']);
    $customer_contact = mysqli_real_escape_string($conn,$_POST['contact']);
    $customer_email = mysqli_real_escape_string($conn,$_POST['email']);
    $customer_address = mysqli_real_escape_string($conn,$_POST['address']);

    $success = true;
    $grand_total = 0;
    $last_order_id = 0;

    // User cha cart data ghe
    $sql_cart = "SELECT * FROM tbl_cart WHERE user_id='$user_id'";
    $res_cart = mysqli_query($conn,$sql_cart);

    if(mysqli_num_rows($res_cart) > 0)
    {
        while($item = mysqli_fetch_assoc($res_cart))
        {
            $food = $item['title'];
            $price = $item['price'];
            $qty = $item['qty'];
            $total = $price * $qty;
            $grand_total += $total;

            $sql2 = "INSERT INTO tbl_order SET
                food='$food',
                price='$price',
                quantity='$qty',
                total='$total',
                order_date='$order_date',
                status='$status',
                customer_name='$customer_name',
                customer_contact='$customer_contact',
                customer_email='$customer_email',
                customer_address='$customer_address'
            ";

            $res2 = mysqli_query($conn,$sql2);

            if(!$res2)
            {
                $success = false;
            }

            $last_order_id = mysqli_insert_id($conn);
        }
     $_SESSION['grand_total'] = $grand_total;
      if($success)
{
    $_SESSION['bill_order_date'] = $order_date;

    mysqli_query($conn,"DELETE FROM tbl_cart WHERE user_id='$user_id'");

    header("Location: payment.php?order_id=".$last_order_id);
    exit();
}
        else
        {
            echo "<h2 style='color:red;text-align:center;'>Order Failed!</h2>";
        }
    }
    else
    {
        echo "<h2 style='color:red;text-align:center;'>Cart is Empty!</h2>";
    }
}
?>
?>

</div>
</section>

<?php include('partials_front/footer.php'); ?>