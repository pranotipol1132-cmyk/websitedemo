<?php
include('config/constants.php');

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE name='$name'";
    $res = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($res);

    if($count == 1)
    {
        $row = mysqli_fetch_assoc($res);

        $_SESSION['user'] = $row['name'];     // username
        $_SESSION['user_id'] = $row['id'];    // user id

        header("location:".SITEURL);
        exit();
    }
    else
    {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>User Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;

/* 🍔 FAST FOOD BACKGROUND */
background:
linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.65)),
url('https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=1600&q=80');

background-size:cover;
background-position:center;
}

/* MAIN CARD */
.container{
width:950px;
display:flex;
border-radius:25px;
overflow:hidden;
box-shadow:0 25px 60px rgba(0,0,0,0.5);
backdrop-filter: blur(12px);
background: rgba(255,255,255,0.08);
}

/* LEFT SIDE */
.left{
width:50%;
display:flex;
justify-content:center;
align-items:center;
padding:40px;
background: rgba(255,255,255,0.05);
}

.left img{
width:90%;
animation: float 3s ease-in-out infinite;
filter: drop-shadow(0 15px 25px rgba(0,0,0,0.4));
}

@keyframes float{
0%{transform:translateY(0);}
50%{transform:translateY(-10px);}
100%{transform:translateY(0);}
}

/* RIGHT SIDE */
.right{
width:50%;
padding:60px;
color:white;
}

.right h1{
font-size:38px;
margin-bottom:8px;
}

.right p{
color:#ddd;
margin-bottom:30px;
}

/* INPUT */
.form-group{
margin-bottom:18px;
position:relative;
}

.form-group input{
width:100%;
padding:15px;
border:none;
outline:none;
border-radius:12px;
background:rgba(255,255,255,0.15);
color:white;
padding-right:45px;
}

.form-group input::placeholder{
color:#eee;
}

/* EYE ICON */
.toggle{
position:absolute;
right:15px;
top:50%;
transform:translateY(-50%);
cursor:pointer;
color:white;
opacity:0.85;
}

.toggle:hover{
opacity:1;
}

/* BUTTON */
.btn{
width:100%;
padding:15px;
border:none;
border-radius:12px;
font-size:16px;
font-weight:600;
cursor:pointer;
color:white;
background:linear-gradient(45deg,#ff512f,#dd2476);
box-shadow:0 12px 25px rgba(221,36,118,0.4);
transition:.3s;
}

.btn:hover{
transform:translateY(-2px);
box-shadow:0 18px 35px rgba(221,36,118,0.6);
}

/* SIGNUP */
.signup{
margin-top:20px;
text-align:center;
font-size:14px;
}

.signup a{
color:#ffd166;
font-weight:600;
text-decoration:none;
}

@media(max-width:900px){
.container{
flex-direction:column;
width:95%;
}

.left,.right{
width:100%;
padding:30px;
}
}

</style>
</head>

<body>

<div class="container">

<div class="left">
<img src="https://cdn-icons-png.flaticon.com/512/5787/5787016.png">
</div>

<div class="right">

<h1>Welcome Back 🍔</h1>
<p>Login to order your favorite fast food</p>

<form method="POST">

<div class="form-group">
<input type="text" name="name" placeholder="Enter Username" required>
</div>

<div class="form-group">
<input type="password" id="loginPass" name="password" placeholder="Enter Password" required>
<span class="toggle" onclick="togglePass()">
<i class="fa-solid fa-eye"></i>
</span>
</div>

<input type="submit" name="submit" value="Login" class="btn">

</form>

<div class="signup">
Don't have account?
<a href="signup.php">Sign Up</a>
</div>

</div>

</div>

<script>
function togglePass(){
let x = document.getElementById("loginPass");
let icon = document.querySelector(".toggle i");

if(x.type === "password"){
x.type = "text";
icon.classList.remove("fa-eye");
icon.classList.add("fa-eye-slash");
}else{
x.type = "password";
icon.classList.remove("fa-eye-slash");
icon.classList.add("fa-eye");
}
}
</script>

</body>
</html>