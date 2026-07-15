<?php

session_start();

include 'config.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if($_SESSION['role']!="admin")
{
    die("Access Denied!");
}

/* ---------- Dashboard Statistics ---------- */

$user_result = mysqli_query($conn,"SELECT COUNT(*) AS total FROM users");
$user_count = mysqli_fetch_assoc($user_result)['total'];

$lost_result = mysqli_query($conn,"SELECT COUNT(*) AS total FROM lost_item");
$lost_count = mysqli_fetch_assoc($lost_result)['total'];

$found_result = mysqli_query($conn,"SELECT COUNT(*) AS total FROM found_item");
$found_count = mysqli_fetch_assoc($found_result)['total'];

$claim_result = mysqli_query($conn,"SELECT COUNT(*) AS total FROM claims WHERE claim_status='Pending'");
$pending_claims = mysqli_fetch_assoc($claim_result)['total'];

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | FindBack</title>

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
color:#fff;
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
overflow-y:auto;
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
margin-bottom:10px;
border-radius:12px;
text-decoration:none;
color:#cbd5e1;
transition:.3s;
}

.menu a:hover,
.menu .active{
background:#2563eb;
color:#fff;
}

.main{
margin-left:260px;
width:calc(100% - 260px);
padding:40px;
}

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:35px;
}

.topbar h1{
font-size:36px;
}

.admin-badge{
background:#2563eb;
padding:12px 20px;
border-radius:12px;
font-weight:600;
}

.cards{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:25px;
margin-bottom:40px;
}

.card{
background:#1e293b;
padding:30px;
border-radius:18px;
transition:.3s;
box-shadow:0 10px 25px rgba(0,0,0,.25);
}

.card:hover{
transform:translateY(-6px);
}

.card i{
font-size:35px;
margin-bottom:18px;
color:#60a5fa;
}

.card h2{
font-size:40px;
margin-bottom:8px;
}

.card p{
color:#cbd5e1;
}

.quick{
background:#1e293b;
padding:30px;
border-radius:18px;
}

.quick h2{
margin-bottom:25px;
}

.actions{
display:grid;
grid-template-columns:repeat(2,1fr);
gap:20px;
}

.actions a{
display:flex;
justify-content:center;
align-items:center;
gap:10px;
padding:18px;
border-radius:12px;
background:#2563eb;
text-decoration:none;
color:#fff;
font-weight:600;
transition:.3s;
}

.actions a:hover{
background:#1d4ed8;
}

.logout{
background:#dc2626!important;
}

.logout:hover{
background:#b91c1c!important;
}

@media(max-width:1000px){

.cards{
grid-template-columns:repeat(2,1fr);
}

.actions{
grid-template-columns:1fr;
}

}

@media(max-width:768px){

.sidebar{
position:relative;
width:100%;
height:auto;
}

.main{
margin-left:0;
width:100%;
}

.cards{
grid-template-columns:1fr;
}

.topbar{
flex-direction:column;
align-items:flex-start;
gap:15px;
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

<a href="admin_dashboard.php" class="active">

<i class="fa-solid fa-gauge-high"></i>

Dashboard

</a>

<a href="manage_claims.php">

<i class="fa-solid fa-handshake"></i>

Manage Claims

</a>

<a href="view_lost_items.php">

<i class="fa-solid fa-circle-exclamation"></i>

Lost Items

</a>

<a href="view_found_items.php">

<i class="fa-solid fa-box-open"></i>

Found Items

</a>

<a href="logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>

</div>

</div>

<div class="main">

<div class="topbar">

<h1>

Welcome Admin,
<?php echo $_SESSION['user_name']; ?>

</h1>

<div class="admin-badge">

<i class="fa-solid fa-user-shield"></i>

Administrator

</div>

</div>

<div class="cards">

<div class="card">

<i class="fa-solid fa-users"></i>

<h2><?php echo $user_count; ?></h2>

<p>Total Users</p>

</div>

<div class="card">

<i class="fa-solid fa-circle-exclamation"></i>

<h2><?php echo $lost_count; ?></h2>

<p>Lost Items</p>

</div>

<div class="card">

<i class="fa-solid fa-box-open"></i>

<h2><?php echo $found_count; ?></h2>

<p>Found Items</p>

</div>

<div class="card">

<i class="fa-solid fa-handshake"></i>

<h2><?php echo $pending_claims; ?></h2>

<p>Pending Claims</p>

</div>

</div>

<div class="quick">

<h2>

Quick Actions

</h2>

<div class="actions">

<a href="manage_claims.php">

<i class="fa-solid fa-handshake"></i>

Manage Claims

</a>

<a href="view_lost_items.php">

<i class="fa-solid fa-circle-exclamation"></i>

View Lost Items

</a>

<a href="view_found_items.php">

<i class="fa-solid fa-box-open"></i>

View Found Items

</a>

<a href="logout.php" class="logout">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>

</div>

</div>

<br><br>

<div class="quick">

<h2>

System Overview

</h2>

<br>

<table width="100%" cellpadding="12" style="border-collapse:collapse;color:white;">

<tr style="border-bottom:1px solid #334155;">

<td width="220">

<b>Total Registered Users</b>

</td>

<td>

<?php echo $user_count; ?>

</td>

</tr>

<tr style="border-bottom:1px solid #334155;">

<td>

<b>Total Lost Reports</b>

</td>

<td>

<?php echo $lost_count; ?>

</td>

</tr>

<tr style="border-bottom:1px solid #334155;">

<td>

<b>Total Found Reports</b>

</td>

<td>

<?php echo $found_count; ?>

</td>

</tr>

<tr>

<td>

<b>Pending Claims</b>

</td>

<td>

<?php echo $pending_claims; ?>

</td>

</tr>

</table>

</div>

</div>

</body>

</html>