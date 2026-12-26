<?php
// session_start();
include('config/constants.php');

$user_id = $_SESSION['user_id'] ?? null;

if(!$user_id){
    header("Location: userlogin.php");
    exit();
}

$sql = "SELECT * FROM tbl_cart WHERE user_id='$user_id'";
$res = mysqli_query($conn,$sql);

$total = 0;
?>

<style>
body{
    background:#f4f6f9;
    font-family:Arial, sans-serif;
}

.cart-title{
    text-align:center;
    margin:30px 0;
    color:#ff6b35;
    font-size:36px;
    font-weight:bold;
}

.cart-box{
    width:80%;
    margin:20px auto;
    background:#fff;
    border-radius:15px;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
    transition:.3s;
}

.cart-box:hover{
    transform:translateY(-5px);
}

.cart-box img{
    width:120px;
    height:90px;
    object-fit:cover;
    border-radius:10px;
}

.food-info h3{
    margin-bottom:10px;
    color:#333;
}

.food-info p{
    margin:5px 0;
    color:#666;
}

.qty-btn{
    display:inline-block;
    width:30px;
    height:30px;
    line-height:30px;
    text-align:center;
    color:white;
    border-radius:50%;
    text-decoration:none;
    font-weight:bold;
}

.plus{
    background:#28a745;
}

.minus{
    background:#dc3545;
}

.remove{
    background:#ff4757;
    color:white;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
}

.remove:hover{
    background:#e84118;
}

.cart-total{
    width:80%;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

.cart-total h3{
    color:#ff6b35;
    font-size:28px;
}

.cart-buttons{
    display:flex;
    justify-content:center;
    gap:20px;
    margin:30px 0;
}

.checkout-btn{
    background:#ff9800;
    color:white;
    padding:15px 30px;
    border-radius:50px;
    text-decoration:none;
    font-size:18px;
    font-weight:bold;
    transition:.3s;
}

.checkout-btn:hover{
    background:#e68900;
    transform:translateY(-3px);
}

.order-btn{
    background:#28a745;
    color:white;
    padding:15px 30px;
    border-radius:50px;
    text-decoration:none;
    font-size:18px;
    font-weight:bold;
    transition:.3s;
}

.order-btn:hover{
    background:#218838;
    transform:translateY(-3px);
}

.empty-cart{
    width:60%;
    margin:50px auto;
    background:white;
    padding:40px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

.empty-cart h2{
    color:#ff6b35;
    margin-bottom:10px;
}

.empty-cart p{
    color:#666;
    margin-bottom:20px;
}

@media(max-width:768px){
    .cart-box{
        flex-direction:column;
        text-align:center;
    }

    .cart-buttons{
        flex-direction:column;
        align-items:center;
    }
}
</style>

<h2 class="cart-title">🛒 Your Cart</h2>


<?php
if(mysqli_num_rows($res) > 0)
{
    while($item = mysqli_fetch_assoc($res))
    {
        $item_total = $item['price'] * $item['qty'];
        $total += $item_total;
?>


<div class="cart-box">
    

    <div style="display:flex;gap:15px;">
        <img src="<?php echo SITEURL; ?>images/food/<?php echo $item['image']; ?>" width="80">

        <div>
            <h3><?php echo $item['title']; ?></h3>
            <p>Price: Rs <?php echo $item['price']; ?></p>

            <p>
                Qty:
                <a class="qty-btn minus"
   href="cart_update.php?id=<?php echo $item['id']; ?>&action=minus">-</a>

<?php echo $item['qty']; ?>

<a class="qty-btn plus"
   href="cart_update.php?id=<?php echo $item['id']; ?>&action=plus">+</a>
            </p>

            <p><b>Total: Rs <?php echo $item_total; ?></b></p>
        </div>
    </div>

    <div>
        <a class="remove" href="cart_remove.php?id=<?php echo $item['id']; ?>">
        🗑 Remove
        </a>
    </div>

</div>

<?php } ?>
<?php } else { ?>

<div style="text-align:center;margin-top:50px;">
    <h2>🛒 Cart is Empty</h2>
    <p>Add delicious food items to your cart.</p>

    <a href="foods.php" class="checkout-btn">
        🍔 Start Shopping
    </a>
</div>

<?php } ?>

<div class="cart-total">
    <h3>Grand Total: Rs <?php echo $total; ?></h3>
</div>
<div class="cart-buttons">

    <a href="index.php" class="checkout-btn">
        🍔 Checkout
    </a>

    <a href="order.php" class="order-btn">
        🛒 Order Now
    </a>
    <a href="cart_report.php" class="order-btn">
    📄 View Cart Report
</a>

</div>
