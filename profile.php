<?php

session_start();
include 'config.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id=$_SESSION['user_id'];

$user=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE user_id='$user_id'"));

$lost=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM lost_item WHERE user_id='$user_id'"));
$found=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM found_item WHERE user_id='$user_id'"));
$claims=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM claims WHERE user_id='$user_id'"));

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile | FindBack</title>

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

background:#0f172a;
display:flex;
color:white;

}

.sidebar{

width:260px;
height:100vh;
background:#111827;
position:fixed;
left:0;
top:0;
padding:25px;
border-right:1px solid rgba(255,255,255,.08);

}

.logo{

text-align:center;
margin-bottom:40px;

}

.logo img{

width:70px;
height:70px;
object-fit:contain;

}

.logo h2{

margin-top:10px;
font-size:28px;

}

.menu a{

display:flex;
align-items:center;
gap:15px;
padding:15px;
margin-bottom:12px;
border-radius:12px;
text-decoration:none;
color:#cbd5e1;
transition:.3s;

}

.menu a:hover,
.menu .active{

background:#2563eb;
color:white;

}

.main{

margin-left:260px;
width:calc(100% - 260px);
padding:35px;

}

.topbar{

display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:40px;

}

.topbar h1{

font-size:34px;

}

.user{

background:#1e293b;
padding:12px 20px;
border-radius:12px;

}
/*==============================
PROFILE
==============================*/

.profile-container{

display:flex;

gap:35px;

align-items:flex-start;

}

.profile-card{

width:420px;

background:#1e293b;

padding:40px;

border-radius:25px;

text-align:center;

box-shadow:0 20px 40px rgba(0,0,0,.30);

}

.avatar{

width:120px;

height:120px;

border-radius:50%;

margin:auto;

background:linear-gradient(135deg,#2563eb,#4f46e5);

display:flex;

justify-content:center;

align-items:center;

font-size:55px;

margin-bottom:20px;

}

.profile-card h2{

font-size:32px;

margin-bottom:8px;

}

.role{

color:#93c5fd;

margin-bottom:30px;

}

.info{

text-align:left;

margin-top:25px;

}

.info-row{

padding:18px 0;

border-bottom:1px solid rgba(255,255,255,.08);

}

.info-row span{

font-weight:600;

color:#93c5fd;

display:block;

margin-bottom:6px;

}

.info-row p{

color:#e2e8f0;

}

.buttons{

margin-top:30px;

display:flex;

flex-direction:column;

gap:15px;

}

.btn{

text-decoration:none;

padding:15px;

border-radius:12px;

font-weight:600;

color:white;

transition:.3s;

}

.blue{

background:#2563eb;

}

.green{

background:#16a34a;

}

.btn:hover{

transform:translateY(-4px);

}

.stats-section{

flex:1;

display:grid;

grid-template-columns:repeat(3,1fr);

gap:25px;

}

.stat-box{

background:#1e293b;

padding:35px;

border-radius:20px;

text-align:center;

transition:.3s;

}

.stat-box:hover{

transform:translateY(-8px);

box-shadow:0 15px 30px rgba(37,99,235,.25);

}

.stat-box i{

font-size:40px;

color:#60a5fa;

margin-bottom:18px;

}

.stat-box h2{

font-size:38px;

margin-bottom:8px;

}

.stat-box p{

color:#cbd5e1;

}

@media(max-width:1100px){

.profile-container{

flex-direction:column;

}

.profile-card{

width:100%;

}

.stats-section{

grid-template-columns:1fr;

}

}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">

<img src="images/logo.png">

<h2>FindBack</h2>

</div>

<div class="menu">

<a href="dashboard.php">

<i class="fa-solid fa-house"></i>

Dashboard

</a>

<a href="add_lost_item.php">

<i class="fa-solid fa-circle-exclamation"></i>

Report Lost

</a>

<a href="add_found_item.php">

<i class="fa-solid fa-box-open"></i>

Report Found

</a>

<a href="view_lost_items.php">

<i class="fa-solid fa-list"></i>

Lost Items

</a>

<a href="view_found_items.php">

<i class="fa-solid fa-list-check"></i>

Found Items

</a>

<a href="my_claims.php">

<i class="fa-solid fa-handshake"></i>

My Claims

</a>

<a href="profile.php" class="active">

<i class="fa-solid fa-user"></i>

Profile

</a>

<a href="logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>

</div>

</div>

<div class="main">

<div class="topbar">

<h1>My Profile</h1>

<div class="user">

<?php echo $_SESSION['user_name']; ?>

</div>

</div>
<div class="topbar">

<h1>My Profile</h1>

<div class="user">

<?php echo $_SESSION['user_name']; ?>

</div>

</div>
<!-- ================= PROFILE CARD ================= -->

<div class="profile-container">

<div class="profile-card">

<div class="avatar">

<i class="fa-solid fa-user"></i>

</div>

<h2><?php echo $user['name']; ?></h2>

<p class="role"><?php echo ucfirst($user['role']); ?></p>

<div class="info">

<div class="info-row">

<span><i class="fa-solid fa-envelope"></i> Email</span>

<p><?php echo $user['email']; ?></p>

</div>

<div class="info-row">

<span><i class="fa-solid fa-phone"></i> Phone</span>

<p><?php echo $user['phone']; ?></p>

</div>

<div class="info-row">

<span><i class="fa-solid fa-user-tag"></i> Role</span>

<p><?php echo ucfirst($user['role']); ?></p>

</div>

</div>

<div class="buttons">

<a href="edit_profile.php" class="btn blue">

<i class="fa-solid fa-user-pen"></i>

Edit Profile

</a>

<a href="change_password.php" class="btn green">

<i class="fa-solid fa-key"></i>

Change Password

</a>

</div>

</div>



<div class="stats-section">

<div class="stat-box">

<i class="fa-solid fa-circle-exclamation"></i>

<h2><?php echo $lost['total']; ?></h2>

<p>Lost Items</p>

</div>

<div class="stat-box">

<i class="fa-solid fa-box-open"></i>

<h2><?php echo $found['total']; ?></h2>

<p>Found Items</p>

</div>

<div class="stat-box">

<i class="fa-solid fa-handshake"></i>

<h2><?php echo $claims['total']; ?></h2>

<p>Claims</p>

</div>

</div>

</div>
