<?php

session_start();

include 'config.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if($_SESSION['role']=="admin")
{
    header("Location: admin_dashboard.php");
    exit();
}

$user_id=$_SESSION['user_id'];

$user=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE user_id='$user_id'"));

$lost=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM lost_item WHERE user_id='$user_id'"));

$found=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM found_item WHERE user_id='$user_id'"));

$claims=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM claims WHERE user_id='$user_id'"));

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Dashboard | FindBack</title>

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

/* Sidebar */

.sidebar{

width:260px;

height:100vh;

position:fixed;

left:0;

top:0;

background:#111827;

border-right:1px solid rgba(255,255,255,.08);

padding:25px;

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

border-radius:14px;

text-decoration:none;

color:#cbd5e1;

transition:.3s;

}

.menu a:hover{

background:#2563eb;

color:white;

}

.menu .active{

background:#2563eb;

color:white;

}

/* Main */

.main{

margin-left:260px;

width:calc(100% - 260px);

padding:35px;

}

/* Topbar */

.topbar{

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:40px;

}

.topbar h1{

font-size:34px;

}

.user-box{

display:flex;

align-items:center;

gap:15px;

background:#1e293b;

padding:12px 20px;

border-radius:15px;

}

.user-box i{

font-size:22px;

color:#60a5fa;

}
/*==============================
CARDS
==============================*/

.cards{

display:grid;

grid-template-columns:repeat(4,1fr);

gap:25px;

margin-bottom:40px;

}

.card{

background:#1e293b;

padding:30px;

border-radius:20px;

transition:.3s;

border:1px solid rgba(255,255,255,.05);

}

.card:hover{

transform:translateY(-8px);

box-shadow:0 20px 40px rgba(37,99,235,.25);

}

.card .icon{

width:65px;

height:65px;

border-radius:15px;

display:flex;

justify-content:center;

align-items:center;

font-size:28px;

margin-bottom:20px;

color:white;

}

.blue{

background:#2563eb;

}

.green{

background:#16a34a;

}

.orange{

background:#ea580c;

}

.purple{

background:#7c3aed;

}

.card h2{

font-size:38px;

margin-bottom:8px;

}

.card p{

color:#cbd5e1;

font-size:16px;

}

/*==============================
QUICK ACTIONS
==============================*/

.quick-actions{

margin-top:40px;

background:#1e293b;

padding:30px;

border-radius:20px;

}

.quick-actions h2{

margin-bottom:25px;

font-size:28px;

}

.action-grid{

display:grid;

grid-template-columns:repeat(3,1fr);

gap:20px;

}

.action-grid a{

background:#0f172a;

padding:30px;

border-radius:18px;

text-decoration:none;

color:white;

text-align:center;

transition:.3s;

border:1px solid rgba(255,255,255,.05);

}

.action-grid a:hover{

background:#2563eb;

transform:translateY(-6px);

}

.action-grid i{

font-size:34px;

margin-bottom:15px;

display:block;

}

.action-grid span{

font-size:16px;

font-weight:500;

}
/*==============================
BOTTOM SECTION
==============================*/

.bottom-section{

display:grid;

grid-template-columns:2fr 1fr;

gap:30px;

margin-top:40px;

}

.profile-card{

background:#1e293b;

padding:30px;

border-radius:20px;

}

.profile-card h2{

margin-bottom:25px;

font-size:28px;

}

.profile-card table{

width:100%;

border-collapse:collapse;

}

.profile-card td{

padding:16px;

border-bottom:1px solid rgba(255,255,255,.08);

}

.profile-card td:first-child{

color:#93c5fd;

width:180px;

}

.activity-card{

background:#1e293b;

padding:30px;

border-radius:20px;

}

.activity-card h2{

margin-bottom:25px;

}

.activity{

display:flex;

align-items:center;

gap:18px;

padding:18px 0;

border-bottom:1px solid rgba(255,255,255,.08);

}

.activity:last-child{

border:none;

}

.activity i{

width:55px;

height:55px;

background:#2563eb;

border-radius:50%;

display:flex;

justify-content:center;

align-items:center;

font-size:20px;

}

.activity h4{

margin-bottom:5px;

font-size:17px;

}

.activity p{

color:#cbd5e1;

font-size:14px;

}

/*==============================
RESPONSIVE
==============================*/

@media(max-width:1200px){

.cards{

grid-template-columns:repeat(2,1fr);

}

.action-grid{

grid-template-columns:repeat(2,1fr);

}

.bottom-section{

grid-template-columns:1fr;

}

}

@media(max-width:768px){

.sidebar{

width:100%;

height:auto;

position:relative;

}

.main{

margin-left:0;

width:100%;

}

.cards{

grid-template-columns:1fr;

}

.action-grid{

grid-template-columns:1fr;

}

.topbar{

flex-direction:column;

align-items:flex-start;

gap:20px;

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

<a href="dashboard.php" class="active">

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

<a href="profile.php">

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

<div>

<h1>

Welcome Back,

<?php echo $_SESSION['user_name']; ?> 👋

</h1>

<p style="color:#94a3b8; margin-top:8px;">

Manage your lost and found activities from one place.

</p>

</div>

<div class="user-box">

<i class="fa-solid fa-user-circle"></i>

<strong><?php echo $_SESSION['user_name']; ?></strong>

</div>

</div>
<!-- ================= DASHBOARD CARDS ================= -->

<div class="cards">

<div class="card">

<div class="icon blue">

<i class="fa-solid fa-circle-exclamation"></i>

</div>

<h2><?php echo $lost['total']; ?></h2>

<p>Lost Items</p>

</div>

<div class="card">

<div class="icon green">

<i class="fa-solid fa-box-open"></i>

</div>

<h2><?php echo $found['total']; ?></h2>

<p>Found Items</p>

</div>

<div class="card">

<div class="icon orange">

<i class="fa-solid fa-handshake"></i>

</div>

<h2><?php echo $claims['total']; ?></h2>

<p>My Claims</p>

</div>

<div class="card">

<div class="icon purple">

<i class="fa-solid fa-user"></i>

</div>

<h2><?php echo ucfirst($_SESSION['role']); ?></h2>

<p>Account Type</p>

</div>

</div>



<!-- ================= QUICK ACTIONS ================= -->

<div class="quick-actions">

<h2>Quick Actions</h2>

<div class="action-grid">

<a href="add_lost_item.php">

<i class="fa-solid fa-circle-exclamation"></i>

<span>Report Lost Item</span>

</a>

<a href="add_found_item.php">

<i class="fa-solid fa-box-open"></i>

<span>Report Found Item</span>

</a>

<a href="view_lost_items.php">

<i class="fa-solid fa-magnifying-glass"></i>

<span>View Lost Items</span>

</a>

<a href="view_found_items.php">

<i class="fa-solid fa-list-check"></i>

<span>View Found Items</span>

</a>

<a href="my_claims.php">

<i class="fa-solid fa-handshake"></i>

<span>My Claims</span>

</a>

<a href="profile.php">

<i class="fa-solid fa-user"></i>

<span>My Profile</span>

</a>

</div>

</div>
<!-- ================= LOWER SECTION ================= -->

<div class="bottom-section">

<div class="profile-card">

<h2>Account Information</h2>

<table>

<tr>

<td><strong>Name</strong></td>

<td><?php echo $user['name']; ?></td>

</tr>

<tr>

<td><strong>Email</strong></td>

<td><?php echo $user['email']; ?></td>

</tr>

<tr>

<td><strong>Phone</strong></td>

<td><?php echo $user['phone']; ?></td>

</tr>

<tr>

<td><strong>Role</strong></td>

<td><?php echo ucfirst($_SESSION['role']); ?></td>

</tr>

</table>

</div>



<div class="activity-card">

<h2>Recent Activity</h2>

<div class="activity">

<i class="fa-solid fa-circle-exclamation"></i>

<div>

<h4>Lost Items Reported</h4>

<p><?php echo $lost['total']; ?> item(s)</p>

</div>

</div>

<div class="activity">

<i class="fa-solid fa-box-open"></i>

<div>

<h4>Found Items Reported</h4>

<p><?php echo $found['total']; ?> item(s)</p>

</div>

</div>

<div class="activity">

<i class="fa-solid fa-handshake"></i>

<div>

<h4>Total Claims</h4>

<p><?php echo $claims['total']; ?> claim(s)</p>

</div>

</div>

</div>

</div>

</div>

</body>

</html>