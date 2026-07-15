<?php

session_start();

include 'config.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id=$_SESSION['user_id'];

$sql="SELECT * FROM users WHERE user_id='$user_id'";

$result=mysqli_query($conn,$sql);

$user=mysqli_fetch_assoc($result);

$message="";

if(isset($_POST['update']))
{

$name=trim($_POST['name']);

$email=trim($_POST['email']);

$phone=trim($_POST['phone']);

$check=mysqli_query($conn,"
SELECT *
FROM users
WHERE email='$email'
AND user_id!='$user_id'
");

if(mysqli_num_rows($check)>0)
{

$message="<div class='error'>Email already exists!</div>";

}
else
{

$update="UPDATE users SET

name='$name',

email='$email',

phone='$phone'

WHERE user_id='$user_id'";

if(mysqli_query($conn,$update))
{

$_SESSION['user_name']=$name;

$message="<div class='success'>Profile Updated Successfully!</div>";

$user['name']=$name;

$user['email']=$email;

$user['phone']=$phone;

}
else
{

$message="<div class='error'>Something went wrong.</div>";

}

}

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Profile | FindBack</title>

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
display:flex;
justify-content:center;
align-items:center;
padding:40px;
min-height:100vh;
}

.card{
width:100%;
max-width:650px;
background:#1e293b;
padding:40px;
border-radius:20px;
box-shadow:0 15px 35px rgba(0,0,0,.30);
}

.card h1{
font-size:34px;
margin-bottom:10px;
}

.card p{
color:#94a3b8;
margin-bottom:30px;
}

.input-group{
margin-bottom:22px;
}

.input-group label{
display:block;
margin-bottom:8px;
font-weight:600;
}

.input-group input{
width:100%;
padding:15px;
border:none;
outline:none;
border-radius:12px;
background:#334155;
color:white;
font-size:15px;
}

.input-group input:focus{
box-shadow:0 0 0 3px rgba(37,99,235,.35);
}

.btn{
width:100%;
padding:16px;
border:none;
border-radius:12px;
background:#2563eb;
color:white;
font-size:16px;
font-weight:600;
cursor:pointer;
transition:.3s;
}

.btn:hover{
background:#1d4ed8;
}

.back-btn{
display:inline-block;
margin-top:18px;
text-decoration:none;
color:#60a5fa;
font-weight:600;
}

.success{
background:#16a34a;
padding:15px;
border-radius:10px;
margin-bottom:20px;
text-align:center;
}

.error{
background:#dc2626;
padding:15px;
border-radius:10px;
margin-bottom:20px;
text-align:center;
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
padding:20px;
}

.card{
padding:30px;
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

<a href="profile.php" class="active">

<i class="fa-solid fa-user"></i>

Profile

</a>

<a href="edit_profile.php">

<i class="fa-solid fa-user-pen"></i>

Edit Profile

</a>

<a href="change_password.php">

<i class="fa-solid fa-key"></i>

Change Password

</a>

<a href="logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>

</div>

</div>

<div class="main">

<div class="card">

<h1>

Edit Profile

</h1>

<p>

Update your personal information below.

</p>

<?php

echo $message;

?>

<form method="POST">

<div class="input-group">

<label>

Full Name

</label>

<input

type="text"

name="name"

value="<?php echo htmlspecialchars($user['name']); ?>"

required>

</div>

<div class="input-group">

<label>

Email Address

</label>

<input

type="email"

name="email"

value="<?php echo htmlspecialchars($user['email']); ?>"

required>

</div>

<div class="input-group">

<label>

Phone Number

</label>

<input

type="text"

name="phone"

value="<?php echo htmlspecialchars($user['phone']); ?>"

required>

</div>

<button

type="submit"

name="update"

class="btn">

<i class="fa-solid fa-floppy-disk"></i>

&nbsp;

Update Profile

</button>

</form>

<a href="profile.php" class="back-btn">

<i class="fa-solid fa-arrow-left"></i>

Back to Profile

</a>

</div>

</div>

</body>

</html>