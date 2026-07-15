<?php

session_start();
include 'config.php';

$error="";
$success="";

if(isset($_POST['register']))
{

$name=trim(mysqli_real_escape_string($conn,$_POST['name']));
$email=trim(mysqli_real_escape_string($conn,$_POST['email']));
$phone=trim(mysqli_real_escape_string($conn,$_POST['phone']));
$password=trim($_POST['password']);
$confirm_password=trim($_POST['confirm_password']);

if($name=="" || $email=="" || $phone=="" || $password=="" || $confirm_password=="")
{

$error="Please fill in all fields.";

}

elseif($password!=$confirm_password)
{

$error="Passwords do not match.";

}

else
{

$check="SELECT * FROM users WHERE email='$email'";

$result=mysqli_query($conn,$check);

if(mysqli_num_rows($result)>0)
{

$error="Email already exists.";

}

else
{

$hashed_password=password_hash($password,PASSWORD_DEFAULT);

$sql="INSERT INTO users(name,email,phone,password,role)

VALUES

(
'$name',
'$email',
'$phone',
'$hashed_password',
'User'
)";

if(mysqli_query($conn,$sql))
{

echo "<script>

alert('Registration Successful!');

window.location='login.php';

</script>";

exit();

}

else
{

$error="Registration Failed!";

}

}

}

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register | FindBack</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{

margin:0;

padding:0;

box-sizing:border-box;

font-family:'Poppins',sans-serif;

}

body{

background:linear-gradient(135deg,#0f172a,#1e3a8a,#312e81);

min-height:100vh;

display:flex;

justify-content:center;

align-items:center;

overflow:hidden;

position:relative;

}

.bg-circle1{

position:absolute;

width:420px;

height:420px;

background:#2563eb;

border-radius:50%;

top:-150px;

left:-120px;

opacity:.15;

filter:blur(10px);

}

.bg-circle2{

position:absolute;

width:320px;

height:320px;

background:#4f46e5;

border-radius:50%;

bottom:-100px;

right:-100px;

opacity:.18;

filter:blur(10px);

}

.container{

width:1180px;

height:720px;

background:#111827;

border-radius:30px;

overflow:hidden;

display:flex;

box-shadow:0 30px 60px rgba(0,0,0,.45);

border:1px solid rgba(255,255,255,.08);

position:relative;

z-index:1;

}

.left{

width:58%;

padding:60px 70px;

color:white;

display:flex;

flex-direction:column;

justify-content:center;

}

.logo{

width:75px;

height:75px;

object-fit:contain;

margin-bottom:20px;

}

.brand{

font-size:64px;

font-weight:700;

margin-bottom:10px;

}

.subtitle{

font-size:20px;

color:#93c5fd;

margin-bottom:25px;

font-weight:500;

}

.description{

font-size:17px;

line-height:38px;

color:#d1d5db;

max-width:550px;

margin-bottom:45px;

}

.features{

display:grid;

grid-template-columns:repeat(2,1fr);

gap:20px;

}

.feature{

background:#1f2937;

padding:18px 20px;

border-radius:18px;

display:flex;

align-items:center;

gap:15px;

transition:.3s;

}

.feature:hover{

transform:translateY(-5px);

background:#273449;

}

.feature i{

width:48px;

height:48px;

border-radius:50%;

background:#2563eb;

display:flex;

align-items:center;

justify-content:center;

font-size:20px;

}

.feature span{

font-size:18px;

font-weight:500;

}

.right{

width:42%;

display:flex;

justify-content:center;

align-items:center;

background:rgba(15,23,42,.65);

}

.register-card{

width:420px;

padding:40px;

background:white;

border-radius:25px;

box-shadow:0 20px 40px rgba(0,0,0,.25);

}

.login-logo{

display:flex;

justify-content:center;

margin-bottom:15px;

}

.login-logo img{

width:65px;

height:65px;

object-fit:contain;

}

.register-card h2{

text-align:center;

font-size:32px;

color:#111827;

margin-bottom:8px;

}

.register-card p{

text-align:center;

color:#6b7280;

margin-bottom:25px;

font-size:15px;

}

.error{

background:#fee2e2;

color:#b91c1c;

padding:12px;

border-radius:10px;

margin-bottom:20px;

text-align:center;

}

.input-group{

position:relative;

margin-bottom:18px;

}

.input-group i{

position:absolute;

left:16px;

top:17px;

color:#64748b;

}

.input-group input{

width:100%;

padding:15px 15px 15px 45px;

border:1px solid #d1d5db;

border-radius:12px;

outline:none;

font-size:15px;

transition:.3s;

}

.input-group input:focus{

border-color:#2563eb;

box-shadow:0 0 0 4px rgba(37,99,235,.15);

}

.register-btn{

width:100%;

padding:15px;

border:none;

border-radius:12px;

background:linear-gradient(90deg,#2563eb,#4f46e5);

color:white;

font-size:16px;

font-weight:600;

cursor:pointer;

transition:.3s;

}

.register-btn:hover{

transform:translateY(-2px);

box-shadow:0 10px 20px rgba(37,99,235,.3);

}

.extra{

margin-top:22px;

text-align:center;

color:#6b7280;

}

.extra a{

text-decoration:none;

color:#2563eb;

font-weight:600;

}

.footer{

margin-top:25px;

text-align:center;

font-size:13px;

color:#94a3b8;

}

@media(max-width:1100px){

.container{

width:95%;

height:auto;

flex-direction:column;

}

.left,.right{

width:100%;

}

.right{

padding:40px;

}

.features{

grid-template-columns:1fr;

}

}

</style>

</head>

<body>

<div class="bg-circle1"></div>

<div class="bg-circle2"></div>

<div class="container">

<div class="left">

<img src="images/logo.png" class="logo">

<h1 class="brand">FindBack</h1>

<div class="subtitle">

Create Your Account

</div>

<div class="description">

Join FindBack and securely report lost belongings, upload found items, submit verified ownership claims, and help reunite people with their valuables.

</div>

<div class="features">

<div class="feature">

<i class="fa-solid fa-user-plus"></i>

<span>Create Account</span>

</div>

<div class="feature">

<i class="fa-solid fa-magnifying-glass-location"></i>

<span>Search Lost Items</span>

</div>

<div class="feature">

<i class="fa-solid fa-box-open"></i>

<span>Report Found Items</span>

</div>

<div class="feature">

<i class="fa-solid fa-shield-halved"></i>

<span>Secure Verification</span>

</div>

</div>

</div>

<div class="right">

<div class="register-card">

<div class="login-logo">

<img src="images/logo.png">

</div>

<h2>Create Account</h2>

<p>Register to continue with FindBack</p>

<?php

if($error!="")
{

echo "<div class='error'>$error</div>";

}

?>
<form method="POST">

<div class="input-group">

<i class="fa-solid fa-user"></i>

<input
type="text"
name="name"
placeholder="Full Name"
required>

</div>

<div class="input-group">

<i class="fa-solid fa-envelope"></i>

<input
type="email"
name="email"
placeholder="Email Address"
required>

</div>

<div class="input-group">

<i class="fa-solid fa-phone"></i>

<input
type="text"
name="phone"
placeholder="Phone Number"
required>

</div>

<div class="input-group">

<i class="fa-solid fa-lock"></i>

<input
type="password"
name="password"
placeholder="Password"
required>

</div>

<div class="input-group">

<i class="fa-solid fa-lock"></i>

<input
type="password"
name="confirm_password"
placeholder="Confirm Password"
required>

</div>

<button
type="submit"
name="register"
class="register-btn">

<i class="fa-solid fa-user-plus"></i>

&nbsp;

Create Account

</button>

</form>

<div class="extra">

Already have an account?

<a href="login.php">

Login Here

</a>

</div>

<div class="footer">

&copy; <?php echo date("Y"); ?> FindBack. All Rights Reserved.

</div>

</div>

</div>

</div>

</body>

</html>