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

/* ---------- Approve Claim ---------- */

if(isset($_GET['approve']))
{

$id=$_GET['approve'];

mysqli_query($conn,"UPDATE claims
SET claim_status='Approved'
WHERE claim_id='$id'");

header("Location: manage_claims.php");

exit();

}

/* ---------- Reject Claim ---------- */

if(isset($_GET['reject']))
{

$id=$_GET['reject'];

mysqli_query($conn,"UPDATE claims
SET claim_status='Rejected'
WHERE claim_id='$id'");

header("Location: manage_claims.php");

exit();

}

/* ---------- Get Claims ---------- */

$sql="SELECT claims.*,users.name
FROM claims
INNER JOIN users
ON claims.user_id=users.user_id
ORDER BY claim_id DESC";

$result=mysqli_query($conn,$sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Claims | FindBack</title>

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
margin-bottom:35px;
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
padding:25px;
border-radius:18px;
overflow-x:auto;
box-shadow:0 10px 25px rgba(0,0,0,.25);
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

.pending{
background:#f59e0b;
padding:6px 14px;
border-radius:30px;
font-size:13px;
font-weight:600;
}

.approved{
background:#16a34a;
padding:6px 14px;
border-radius:30px;
font-size:13px;
font-weight:600;
}

.rejected{
background:#dc2626;
padding:6px 14px;
border-radius:30px;
font-size:13px;
font-weight:600;
}

.btn{
padding:10px 16px;
border-radius:8px;
text-decoration:none;
color:white;
font-size:14px;
font-weight:600;
display:inline-block;
margin:3px;
}

.btn-approve{
background:#16a34a;
}

.btn-approve:hover{
background:#15803d;
}

.btn-reject{
background:#dc2626;
}

.btn-reject:hover{
background:#b91c1c;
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

<a href="admin_dashboard.php">

<i class="fa-solid fa-gauge-high"></i>

Dashboard

</a>

<a href="manage_claims.php" class="active">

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

<h1>Manage Claims</h1>

<p>Approve or reject ownership claims submitted by users.</p>

</div>

<div class="table-box">

<table>

<thead>

<tr>

<th>Claim ID</th>

<th>User</th>

<th>Item Type</th>

<th>Item ID</th>

<th>Message</th>

<th>Status</th>

<th>Date</th>

<th>Action</th>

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

<td><?php echo $row['name']; ?></td>

<td><?php echo ucfirst($row['item_type']); ?></td>

<td><?php echo $row['item_id']; ?></td>

<td><?php echo $row['message']; ?></td>

<td>

<?php

if($row['claim_status']=="Pending")
{

echo "<span class='pending'>Pending</span>";

}
elseif($row['claim_status']=="Approved")
{

echo "<span class='approved'>Approved</span>";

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

if($row['claim_status']=="Pending")
{

?>

<a class="btn btn-approve"

href="manage_claims.php?approve=<?php echo $row['claim_id']; ?>"

onclick="return confirm('Approve this claim?')">

<i class="fa-solid fa-check"></i>

Approve

</a>

<a class="btn btn-reject"

href="manage_claims.php?reject=<?php echo $row['claim_id']; ?>"

onclick="return confirm('Reject this claim?')">

<i class="fa-solid fa-xmark"></i>

Reject

</a>

<?php

}
elseif($row['claim_status']=="Approved")
{

?>

<span style="color:#22c55e;font-weight:bold;">

Approved

</span>

<?php

}
else
{

?>

<span style="color:#ef4444;font-weight:bold;">

Rejected

</span>

<?php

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

<td colspan="8" style="text-align:center;padding:40px;">

<i class="fa-solid fa-folder-open" style="font-size:50px;color:#60a5fa;"></i>

<br><br>

No Claims Found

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