<?php

session_start();

include 'config.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id=$_SESSION['user_id'];

$sql="SELECT * FROM claims
WHERE user_id='$user_id'
ORDER BY claim_id DESC";

$result=mysqli_query($conn,$sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Claims | FindBack</title>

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
color:#fff;
display:flex;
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
margin-bottom:30px;
}

.topbar h1{
font-size:36px;
margin-bottom:8px;
}

.topbar p{
color:#94a3b8;
}

.table-box{
background:#1e293b;
border-radius:18px;
padding:25px;
overflow-x:auto;
box-shadow:0 10px 30px rgba(0,0,0,.25);
}

table{
width:100%;
border-collapse:collapse;
}

table th{
background:#2563eb;
padding:16px;
font-size:15px;
}

table td{
padding:16px;
border-bottom:1px solid rgba(255,255,255,.08);
vertical-align:top;
}

table tr:hover{
background:#273449;
}

.approved{
background:#16a34a;
padding:6px 14px;
border-radius:30px;
font-size:13px;
font-weight:600;
}

.pending{
background:#f59e0b;
padding:6px 14px;
border-radius:30px;
font-size:13px;
font-weight:600;
color:#fff;
}

.rejected{
background:#dc2626;
padding:6px 14px;
border-radius:30px;
font-size:13px;
font-weight:600;
}

strong{
color:#60a5fa;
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

table{
font-size:14px;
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

<a href="my_claims.php" class="active">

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

<h1>My Claims</h1>

<p>Track all your submitted ownership claims.</p>

</div>
<div class="table-box">

<table>

<thead>

<tr>

<th>Claim ID</th>

<th>Item Type</th>

<th>Item ID</th>

<th>Message</th>

<th>Status</th>

<th>Date</th>

<th>Owner Contact</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0)
{

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td>#<?php echo $row['claim_id']; ?></td>

<td><?php echo ucfirst($row['item_type']); ?></td>

<td><?php echo $row['item_id']; ?></td>

<td><?php echo $row['message']; ?></td>

<td>

<?php

if($row['claim_status']=="Approved")
{

echo "<span class='approved'>Approved</span>";

}
elseif($row['claim_status']=="Pending")
{

echo "<span class='pending'>Pending</span>";

}
else
{

echo "<span class='rejected'>Rejected</span>";

}

?>

</td>

<td><?php echo $row['created_at']; ?></td>

<td>

<?php

if($row['claim_status']=="Approved")
{

if(strtolower($row['item_type'])=="lost")
{

$item=mysqli_query($conn,"SELECT * FROM lost_item WHERE lost_id='".$row['item_id']."'");

$itemData=mysqli_fetch_assoc($item);

}
else
{

$item=mysqli_query($conn,"SELECT * FROM found_item WHERE found_id='".$row['item_id']."'");

$itemData=mysqli_fetch_assoc($item);

}

if($itemData)
{

$owner=mysqli_query($conn,"SELECT * FROM users WHERE user_id='".$itemData['user_id']."'");

$ownerData=mysqli_fetch_assoc($owner);

if($ownerData)
{

?>

<strong>

<?php echo $ownerData['name']; ?>

</strong>

<br>

<?php echo $ownerData['email']; ?>

<br>

<?php echo $ownerData['phone']; ?>

<?php

}
else
{

echo "Owner not found.";

}

}
else
{

echo "Item not found.";

}

}
elseif($row['claim_status']=="Pending")
{

echo "<span style='color:#fbbf24;'>Waiting for Admin Approval</span>";

}
else
{

echo "<span style='color:#ef4444;'>Claim Rejected</span>";

}

?>

</td>

</tr>

<?php

}

}
else
{

?>

<tr>

<td colspan="7" style="text-align:center;padding:40px;">

<i class="fa-solid fa-folder-open" style="font-size:45px;color:#60a5fa;"></i>

<br><br>

No Claims Found.

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</body>

</html>