<?php

session_start();
include 'config.php';

if(isset($_SESSION['user_id']))
{
    if(isset($_SESSION['role']) && $_SESSION['role']=="admin")
    {
        header("Location: admin_dashboard.php");
        exit();
    }
    else
    {
        header("Location: dashboard.php");
        exit();
    }
}

$error="";

if(isset($_POST['login']))
{

    $email=trim(mysqli_real_escape_string($conn,$_POST['email']));
    $password=trim($_POST['password']);

    if($email=="" || $password=="")
    {
        $error="Please fill in all fields.";
    }
    else
    {

        $sql="SELECT * FROM users WHERE email='$email'";

        $result=mysqli_query($conn,$sql);

        if(mysqli_num_rows($result)==1)
        {

            $user=mysqli_fetch_assoc($result);

            if(password_verify($password,$user['password']) || $password==$user['password'])
            {

               $_SESSION['user_id']=$user['user_id'];
$_SESSION['user_name']=$user['name'];
$_SESSION['role']=strtolower(trim($user['role']));


            }
            else
            {

                $error="Invalid Password!";

            }

        }
        else
        {

            $error="Email Not Found!";

        }

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>FindBack | Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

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

background:linear-gradient(135deg,#0f172a,#111827,#1e293b);

overflow:hidden;

}

.bg-circle1{

position:absolute;

width:450px;

height:450px;

background:#2563eb;

border-radius:50%;

filter:blur(150px);

top:-180px;

left:-150px;

opacity:.35;

}

.bg-circle2{

position:absolute;

width:400px;

height:400px;

background:#7c3aed;

border-radius:50%;

filter:blur(150px);

bottom:-170px;

right:-120px;

opacity:.30;

}

.container{

width:1180px;

height:650px;

background:rgba(255,255,255,.05);

border:1px solid rgba(255,255,255,.08);

backdrop-filter:blur(20px);

border-radius:30px;

overflow:hidden;

display:flex;

box-shadow:0 25px 60px rgba(0,0,0,.45);

position:relative;

z-index:2;

}

.left{

width:58%;

padding:70px;

display:flex;

flex-direction:column;

justify-content:center;

color:#fff;

background:linear-gradient(160deg,#111827,#1e293b);

}

.logo{

width:75px;

height:75px;

object-fit:contain;

margin-bottom:20px;

}

.brand{

font-size:56px;

font-weight:700;

letter-spacing:1px;

margin-bottom:10px;

}

.subtitle{

font-size:22px;

font-weight:500;

color:#93c5fd;

margin-bottom:25px;

}

.description{

font-size:17px;

line-height:32px;

color:#cbd5e1;

max-width:520px;

margin-bottom:40px;

}

.features{

display:grid;

grid-template-columns:repeat(2,1fr);

gap:20px;

max-width:560px;

}

.feature{

display:flex;

align-items:center;

gap:15px;

padding:15px;

background:rgba(255,255,255,.05);

border-radius:15px;

}

.feature i{

width:45px;

height:45px;

border-radius:50%;

display:flex;

justify-content:center;

align-items:center;

background:#2563eb;

font-size:18px;

}

.feature span{

font-size:15px;

color:#f8fafc;

}
.right{

width:42%;

display:flex;

justify-content:center;

align-items:center;

background:rgba(15,23,42,.65);

}

.login-card{

width:400px;

padding:45px;

background:#ffffff;

border-radius:25px;

box-shadow:0 20px 45px rgba(0,0,0,.25);

}

.login-logo{

display:flex;

justify-content:center;

margin-bottom:20px;

}

.login-logo img{

width:65px;

height:65px;

object-fit:contain;

}

.login-card h2{

text-align:center;

font-size:32px;

color:#0f172a;

margin-bottom:10px;

}

.login-card p{

text-align:center;

color:#64748b;

margin-bottom:30px;

font-size:15px;

}

.error{

background:#fee2e2;

color:#b91c1c;

padding:12px;

border-radius:10px;

margin-bottom:20px;

font-size:14px;

text-align:center;

}

.input-group{

position:relative;

margin-bottom:22px;

}

.input-group i{

position:absolute;

left:18px;

top:17px;

color:#64748b;

font-size:16px;

}

.input-group input{

width:100%;

padding:15px 18px 15px 50px;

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

.login-btn{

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

.login-btn:hover{

transform:translateY(-2px);

box-shadow:0 12px 20px rgba(37,99,235,.30);

}

.extra{

margin-top:25px;

text-align:center;

font-size:15px;

color:#64748b;

}

.extra a{

text-decoration:none;

color:#2563eb;

font-weight:600;

}

.extra a:hover{

text-decoration:underline;

}

.footer{

margin-top:30px;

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

.left{

width:100%;

padding:50px;

}

.right{

width:100%;

padding:40px;

}

.login-card{

width:100%;

max-width:430px;

}

.features{

grid-template-columns:1fr;

}

}

@media(max-width:600px){

.left{

padding:35px;

}

.brand{

font-size:42px;

}

.subtitle{

font-size:18px;

}

.description{

font-size:15px;

line-height:28px;

}

.login-card{

padding:30px;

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

Smart Lost & Found Management System

</div>

<div class="description">

Report lost belongings, upload found items, submit secure ownership claims, and reconnect people with their valuables through one intelligent platform.

</div>

<div class="features">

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

<span>Secure Claim System</span>

</div>

<div class="feature">

<i class="fa-solid fa-users"></i>

<span>Admin Verification</span>

</div>

</div>

</div>

<div class="right">

<div class="login-card">

<div class="login-logo">

<img src="images/logo.png">

</div>

<h2>Welcome Back</h2>

<p>Login to your FindBack account</p>

<?php

if($error!="")
{

echo "<div class='error'>$error</div>";

}

?>

<form method="POST">

<div class="input-group">

<i class="fa-solid fa-envelope"></i>

<input
type="email"
name="email"
placeholder="Email Address"
required>
<div class="input-group">

<i class="fa-solid fa-lock"></i>

<input
type="password"
name="password"
placeholder="Password"
required>

</div>

<button
type="submit"
name="login"
class="login-btn">

<i class="fa-solid fa-right-to-bracket"></i>

&nbsp;

Login

</button>

</form>

<div class="extra">

Don't have an account?

<a href="register.php">

Register Here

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