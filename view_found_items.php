<?php

ini_set('display_errors',1);
error_reporting(E_ALL);

session_start();

include 'config.php';

if(!isset($_SESSION['user_id']))
{
    die("Session missing. Login again.");
}

$sql = "SELECT * FROM found_item";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Found Items | FindBack</title>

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

/* Main */

.main{
margin-left:260px;
width:calc(100% - 260px);
padding:40px;
}

.topbar{
margin-bottom:35px;
}

.topbar h1{
font-size:38px;
margin-bottom:8px;
}

.topbar p{
color:#94a3b8;
}

/* Cards */

.cards{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(340px,1fr));
gap:30px;
}

.card{
background:#1e293b;
border-radius:20px;
overflow:hidden;
transition:.3s;
box-shadow:0 10px 25px rgba(0,0,0,.25);
}

.card:hover{
transform:translateY(-8px);
box-shadow:0 20px 40px rgba(37,99,235,.25);
}

.card img{
width:100%;
height:230px;
object-fit:cover;
}

.content{
padding:25px;
}

.content h2{
margin-bottom:12px;
font-size:25px;
}

.badge{
display:inline-block;
background:#2563eb;
padding:6px 15px;
border-radius:50px;
font-size:13px;
margin-bottom:18px;
}

.content p{
color:#cbd5e1;
line-height:1.6;
margin-bottom:10px;
}

.details{
margin-top:18px;
padding-top:18px;
border-top:1px solid rgba(255,255,255,.08);
}

.details p{
margin-bottom:10px;
font-size:15px;
}

.details i{
color:#60a5fa;
width:25px;
}

.buttons{
margin-top:25px;
display:flex;
gap:12px;
flex-wrap:wrap;
}

.buttons a{
flex:1;
padding:12px;
text-align:center;
border-radius:10px;
text-decoration:none;
font-weight:600;
transition:.3s;
color:white;
}

.edit{
background:#2563eb;
}

.edit:hover{
background:#1d4ed8;
}

.delete{
background:#dc2626;
}

.delete:hover{
background:#b91c1c;
}

.claim{
background:#16a34a;
}

.claim:hover{
background:#15803d;
}

h2{
margin-bottom:15px;
}

@media(max-width:900px){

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

}

@media(max-width:600px){

.main{
padding:20px;
}

.topbar h1{
font-size:30px;
}

.card img{
height:200px;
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

<a href="view_found_items.php" class="active">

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

<h1>Found Items</h1>

<p>Browse all reported found items.</p>

</div>

<div class="cards">

<?php

if(mysqli_num_rows($result)>0)
{

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="card">

<?php

if($row['image']!="" && $row['image']!="No Image")
{

?>

<img src="images/<?php echo $row['image']; ?>">

<?php

}
else
{

?>

<img src="images/no-image.png">

<?php

}

?>

<div class="content">

<h2><?php echo $row['item_name']; ?></h2>

<span class="badge">

<?php echo $row['catagory']; ?>

</span>

<p>

<?php echo $row['description']; ?>

</p>

<div class="details">

<p>

<i class="fa-solid fa-location-dot"></i>

<?php echo $row['location']; ?>

</p>

<p>

<i class="fa-solid fa-calendar"></i>

<?php echo $row['date_found']; ?>

</p>

<p>

Status :

<strong>

<?php echo $row['status']; ?>

</strong>

</p>

</div>

<div class="buttons">

<?php

if($row['user_id']==$_SESSION['user_id'])
{

?>

<a class="edit"

href="edit_found_item.php?id=<?php echo $row['found_id']; ?>">

Edit

</a>

<a class="delete"

href="delete_found_item.php?id=<?php echo $row['found_id']; ?>"

onclick="return confirm('Delete this report?')">

Delete

</a>

<?php

}
else
{

if($row['status']=="Found")
{

?>

<a class="claim"

href="claim_item.php?id=<?php echo $row['found_id']; ?>&type=Found">

Claim Item

</a>

<?php

}
elseif($row['status']=="Claimed")
{

?>

<span style="color:#facc15;font-weight:bold;display:block;padding:12px;text-align:center;">

Already Claimed

</span>

<?php

}
elseif($row['status']=="Returned")
{

?>

<span style="color:#22c55e;font-weight:bold;display:block;padding:12px;text-align:center;">

Returned

</span>

<?php

}

}

?>

</div>

</div>

</div>

<?php

}

}
else
{

?>

<h2>No Found Items Found.</h2>

<?php

}

?>

</div>

</div>

</body>

</html>