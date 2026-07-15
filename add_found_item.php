<?php

session_start();

include 'config.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit']))
{

    $user_id = $_SESSION['user_id'];

    $item_name = $_POST['item_name'];

    $catagory = $_POST['catagory'];

    $description = $_POST['description'];

    $location = $_POST['location'];

    $date_found = $_POST['date_found'];

    $status = "Found";

    /* ---------- IMAGE UPLOAD ---------- */

    $image = "No Image";

    if(isset($_FILES['image']) && $_FILES['image']['name'] != "")
    {

        $image = time()."_".$_FILES['image']['name'];

        $target = "images/".$image;

        move_uploaded_file($_FILES['image']['tmp_name'],$target);

    }

    /* ---------- INSERT ---------- */

    $sql = "INSERT INTO found_item
    (user_id,item_name,catagory,description,location,date_found,image,status)

    VALUES

    (
    '$user_id',
    '$item_name',
    '$catagory',
    '$description',
    '$location',
    '$date_found',
    '$image',
    '$status'
    )";

    if(mysqli_query($conn,$sql))
    {

        echo "

        <script>

        alert('Found Item Report Submitted Successfully!');

        window.location='dashboard.php';

        </script>

        ";

    }
    else
    {

        echo mysqli_error($conn);

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Report Found Item | FindBack</title>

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
font-size:36px;
margin-bottom:8px;
}

.topbar p{
color:#94a3b8;
font-size:16px;
}

/* Form */

.form-card{
background:#1e293b;
padding:40px;
border-radius:20px;
box-shadow:0 15px 35px rgba(0,0,0,.25);
}

.grid{
display:grid;
grid-template-columns:repeat(2,1fr);
gap:25px;
}

.input-box{
display:flex;
flex-direction:column;
}

.input-box.full{
grid-column:1/3;
}

.input-box label{
margin-bottom:10px;
font-weight:600;
color:#cbd5e1;
}

.input-box input,
.input-box select,
.input-box textarea{
width:100%;
padding:15px;
border:none;
outline:none;
border-radius:12px;
background:#0f172a;
color:white;
font-size:15px;
border:1px solid #334155;
transition:.3s;
}

.input-box input:focus,
.input-box select:focus,
.input-box textarea:focus{
border-color:#2563eb;
box-shadow:0 0 0 4px rgba(37,99,235,.20);
}

textarea{
resize:none;
}

input[type=file]{
padding:12px;
}

.submit-btn{
margin-top:35px;
width:100%;
padding:18px;
border:none;
border-radius:14px;
background:linear-gradient(135deg,#2563eb,#4f46e5);
color:white;
font-size:17px;
font-weight:600;
cursor:pointer;
transition:.3s;
}

.submit-btn:hover{
transform:translateY(-3px);
box-shadow:0 15px 30px rgba(37,99,235,.35);
}

.submit-btn i{
margin-right:8px;
}

/* Responsive */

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

.grid{
grid-template-columns:1fr;
}

.input-box.full{
grid-column:1;
}

}

@media(max-width:600px){

.main{
padding:20px;
}

.form-card{
padding:25px;
}

.topbar h1{
font-size:28px;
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

<a href="add_found_item.php" class="active">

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

<h1>Report Found Item</h1>

<p>Help someone recover their belongings by reporting the found item.</p>

</div>

<div class="form-card">

<form method="POST" enctype="multipart/form-data">

<div class="grid">

<div class="input-box">

<label>Item Name</label>

<input type="text" name="item_name" required>

</div>

<div class="input-box">

<label>Category</label>

<select name="catagory">

<option>Electronics</option>

<option>Documents</option>

<option>Accessories</option>

<option>Books</option>

<option>Others</option>

</select>

</div>

<div class="input-box full">

<label>Description</label>

<textarea name="description" rows="5" required></textarea>

</div>

<div class="input-box">

<label>Location Found</label>

<input type="text" name="location" required>

</div>

<div class="input-box">

<label>Date Found</label>

<input type="date" name="date_found" required>

</div>

<div class="input-box full">

<label>Upload Image</label>

<input type="file" name="image" accept="image/*">

</div>

</div>

<button class="submit-btn" name="submit">

<i class="fa-solid fa-paper-plane"></i>

Submit Report

</button>

</form>

</div>

</div>

</body>

</html>