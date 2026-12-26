<?php
include('config/constants.php');

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $sql = "INSERT INTO users(name,email,password)
            VALUES('$name','$email','$password')";

    $res = mysqli_query($conn,$sql);

    if($res)
    {
        $_SESSION['user'] = $name;
        header("location:".SITEURL);
    }
    else
    {
        echo "<script>alert('Signup Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Create Account</title>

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

background:
linear-gradient(rgba(0,0,0,.25),rgba(0,0,0,.25)),
url('https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?auto=format&fit=crop&w=1600&q=80');

background-size:cover;
background-position:center;
}

.container{
width:1000px;
background:white;
border-radius:25px;
overflow:hidden;
display:flex;
box-shadow:0 20px 40px rgba(0,0,0,.3);
}

.left{
width:50%;
background:#fff7f0;
display:flex;
justify-content:center;
align-items:center;
padding:40px;
}

.left img{
width:90%;
}

.right{
width:50%;
padding:60px;
}

.right h1{
font-size:35px;
margin-bottom:10px;
}

.right p{
color:#666;
margin-bottom:30px;
}

.form-group{
margin-bottom:18px;
position:relative;
}

.form-group input{
width:100%;
padding:14px;
border:none;
background:#f2f2f2;
border-radius:10px;
font-size:15px;
outline:none;
padding-right:45px;
}

/* 👁️ ICON */
.toggle{
position:absolute;
right:15px;
top:50%;
transform:translateY(-50%);
cursor:pointer;
color:#555;
}

.btn{
width:100%;
padding:15px;
border:none;
border-radius:10px;
background:#ff6b35;
color:white;
font-size:16px;
font-weight:600;
cursor:pointer;
}

.btn:hover{
background:#e85a2a;
}

.login-link{
margin-top:20px;
text-align:center;
}

.login-link a{
text-decoration:none;
font-weight:600;
color:#ff6b35;
}

@media(max-width:900px){
.container{flex-direction:column;width:95%;}
.left,.right{width:100%;padding:30px;}
}

</style>
</head>

<body>

<div class="container">

<div class="left">
<img src="https://cdn-icons-png.flaticon.com/512/1830/1830839.png">
</div>

<div class="right">

<h1>Create Account</h1>
<p>Fill your information below to register your account.</p>

<form method="POST">

<div class="form-group">
<input type="text" name="name" placeholder="Enter Name" required>
</div>

<div class="form-group">
<input type="email" name="email" placeholder="Enter Email" required>
</div>

<div class="form-group">
<input type="password" id="signupPass" name="password" placeholder="Create Password" required>
<span class="toggle" onclick="togglePass()">
<i class="fa-solid fa-eye"></i>
</span>
</div>

<input type="submit" name="submit" value="Create Account" class="btn">

</form>

<div class="login-link">
Already have account?
<a href="userlogin.php">Login</a>
</div>

</div>

</div>

<script>
function togglePass(){
let x = document.getElementById("signupPass");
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