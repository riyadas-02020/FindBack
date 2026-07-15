<?php

include 'config.php';

$users=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM users"));

$lost=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM lost_item"));

$found=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM found_item"));

$claims=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM claims WHERE claim_status='Approved'"));

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>FindBack | Smart Lost & Found System</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

html{
scroll-behavior:smooth;
}

body{

background:#0f172a;

color:white;

overflow-x:hidden;

}

section{

padding:90px 9%;

}

/* Background */

.blur1{

position:fixed;

width:500px;

height:500px;

background:#2563eb;

border-radius:50%;

filter:blur(180px);

top:-200px;

left:-180px;

opacity:.28;

z-index:-1;

}

.blur2{

position:fixed;

width:420px;

height:420px;

background:#7c3aed;

border-radius:50%;

filter:blur(180px);

bottom:-170px;

right:-120px;

opacity:.25;

z-index:-1;

}

/* Navbar */

nav{

position:fixed;

top:0;

left:0;

width:100%;

padding:18px 9%;

display:flex;

justify-content:space-between;

align-items:center;

background:rgba(15,23,42,.82);

backdrop-filter:blur(18px);

border-bottom:1px solid rgba(255,255,255,.08);

z-index:999;

}

.logo{

display:flex;

align-items:center;

gap:12px;

}

.logo img{

width:55px;

height:55px;

object-fit:contain;

}

.logo h2{

font-size:30px;

}

nav ul{

display:flex;

gap:35px;

list-style:none;

align-items:center;

}

nav ul a{

color:white;

text-decoration:none;

transition:.3s;

font-weight:500;

}

nav ul a:hover{

color:#60a5fa;

}

.login{

padding:12px 28px;

background:#2563eb;

border-radius:12px;

}

.register{

padding:12px 28px;

border:1px solid rgba(255,255,255,.2);

border-radius:12px;

}

/* Hero */

.hero{

display:flex;

justify-content:space-between;

align-items:center;

min-height:100vh;

gap:70px;

padding-top:130px;

}

.left{

width:55%;

}

.badge{

display:inline-block;

padding:10px 20px;

border-radius:40px;

background:rgba(37,99,235,.15);

border:1px solid rgba(96,165,250,.25);

color:#93c5fd;

margin-bottom:25px;

}

.left h1{

font-size:68px;

line-height:82px;

margin-bottom:25px;

}

.left h1 span{

color:#60a5fa;

}

.left p{

font-size:18px;

line-height:34px;

color:#cbd5e1;

margin-bottom:40px;

max-width:650px;

}

.buttons{

display:flex;

gap:20px;

}

.primary{

padding:17px 36px;

background:linear-gradient(90deg,#2563eb,#4f46e5);

border-radius:14px;

text-decoration:none;

color:white;

font-weight:600;

transition:.3s;

}

.primary:hover{

transform:translateY(-5px);

}

.secondary{

padding:17px 36px;

border-radius:14px;

border:1px solid rgba(255,255,255,.15);

text-decoration:none;

color:white;

}

.right{

width:45%;

display:flex;

justify-content:center;

}

.hero-card{

width:460px;

background:rgba(255,255,255,.05);

border-radius:28px;

padding:45px;

backdrop-filter:blur(20px);

border:1px solid rgba(255,255,255,.08);

}

.hero-card img{

width:90px;

display:block;

margin:auto;

margin-bottom:20px;

}

.hero-card h2{

text-align:center;

font-size:32px;

margin-bottom:15px;

}

.hero-card p{

text-align:center;

color:#cbd5e1;

line-height:30px;

margin-bottom:35px;

}

.info{

display:flex;

gap:18px;

align-items:center;

background:rgba(255,255,255,.05);

padding:18px;

border-radius:15px;

margin-bottom:18px;

}

.info i{

width:50px;

height:50px;

display:flex;

justify-content:center;

align-items:center;

background:#2563eb;

border-radius:50%;

}

.info h4{

margin-bottom:4px;

}

.info span{

font-size:14px;

color:#cbd5e1;

}
/*==========================
FEATURES
==========================*/

#features{

padding:100px 9%;

}

.title{

text-align:center;

margin-bottom:70px;

}

.title h2{

font-size:46px;

font-weight:700;

margin-bottom:15px;

}

.title p{

max-width:700px;

margin:auto;

color:#cbd5e1;

font-size:17px;

line-height:30px;

}

.feature-container{

display:grid;

grid-template-columns:repeat(4,1fr);

gap:30px;

}

.feature-card{

background:#1e293b;

padding:40px 30px;

border-radius:20px;

border:1px solid rgba(255,255,255,.05);

transition:.35s;

cursor:pointer;

}

.feature-card:hover{

transform:translateY(-10px);

box-shadow:0 20px 35px rgba(37,99,235,.25);

}

.icon{

width:75px;

height:75px;

border-radius:18px;

background:linear-gradient(135deg,#2563eb,#4f46e5);

display:flex;

justify-content:center;

align-items:center;

font-size:30px;

margin-bottom:25px;

}

.feature-card h3{

font-size:24px;

margin-bottom:15px;

}

.feature-card p{

color:#cbd5e1;

line-height:28px;

font-size:15px;

}
/*==========================
STATISTICS
==========================*/

#statistics{

padding:100px 9%;

}

.stats-container{

display:grid;

grid-template-columns:repeat(4,1fr);

gap:30px;

margin-top:50px;

}

.stat-card{

background:#1e293b;

padding:45px 30px;

border-radius:20px;

text-align:center;

border:1px solid rgba(255,255,255,.05);

transition:.35s;

cursor:pointer;

}

.stat-card:hover{

transform:translateY(-10px);

box-shadow:0 20px 40px rgba(37,99,235,.25);

}

.stat-icon{

width:80px;

height:80px;

margin:auto;

margin-bottom:25px;

border-radius:50%;

display:flex;

justify-content:center;

align-items:center;

background:linear-gradient(135deg,#2563eb,#4f46e5);

font-size:30px;

}

.stat-card h1{

font-size:48px;

font-weight:700;

margin-bottom:10px;

color:white;

}

.stat-card span{

font-size:17px;

color:#cbd5e1;

}
/*==========================
HOW IT WORKS
==========================*/

#how{

padding:100px 9%;

}

.steps{

display:grid;

grid-template-columns:repeat(4,1fr);

gap:30px;

margin-top:50px;

}

.step{

background:#1e293b;

padding:40px 30px;

border-radius:20px;

text-align:center;

transition:.35s;

border:1px solid rgba(255,255,255,.05);

}

.step:hover{

transform:translateY(-10px);

box-shadow:0 20px 35px rgba(37,99,235,.25);

}

.number{

width:75px;

height:75px;

background:linear-gradient(135deg,#2563eb,#4f46e5);

border-radius:50%;

display:flex;

justify-content:center;

align-items:center;

font-size:30px;

font-weight:bold;

margin:auto;

margin-bottom:25px;

}

.step h3{

font-size:24px;

margin-bottom:15px;

}

.step p{

color:#cbd5e1;

line-height:28px;

}

/*==========================
CTA
==========================*/

.cta{

padding:120px 9%;

text-align:center;

}

.cta h2{

font-size:52px;

margin-bottom:20px;

}

.cta p{

max-width:700px;

margin:auto;

line-height:32px;

color:#cbd5e1;

margin-bottom:40px;

font-size:18px;

}

.cta a{

display:inline-block;

padding:18px 45px;

background:linear-gradient(135deg,#2563eb,#4f46e5);

border-radius:15px;

text-decoration:none;

color:white;

font-weight:600;

font-size:17px;

transition:.35s;

}

.cta a:hover{

transform:translateY(-5px);

box-shadow:0 20px 35px rgba(37,99,235,.30);

}

/*==========================
FOOTER
==========================*/

footer{

background:#111827;

padding:60px 20px;

text-align:center;

border-top:1px solid rgba(255,255,255,.08);

}

.footer-logo{

display:flex;

justify-content:center;

align-items:center;

gap:15px;

margin-bottom:20px;

}

.footer-logo img{

width:60px;

height:60px;

object-fit:contain;

}

.footer-logo h2{

font-size:32px;

}

footer p{

color:#94a3b8;

margin:10px 0;

}

/*==========================
RESPONSIVE
==========================*/

@media(max-width:1100px){

.hero{

flex-direction:column;

text-align:center;

}

.left,.right{

width:100%;

}

.feature-container{

grid-template-columns:repeat(2,1fr);

}

.stats-container{

grid-template-columns:repeat(2,1fr);

}

.steps{

grid-template-columns:repeat(2,1fr);

}

}

@media(max-width:700px){

nav{

flex-direction:column;

gap:20px;

}

nav ul{

flex-wrap:wrap;

justify-content:center;

}

.left h1{

font-size:46px;

line-height:60px;

}

.feature-container{

grid-template-columns:1fr;

}

.stats-container{

grid-template-columns:1fr;

}

.steps{

grid-template-columns:1fr;

}

.hero-card{

width:100%;

}

.cta h2{

font-size:38px;

}

}

</style>

</head>

<body>

<div class="blur1"></div>

<div class="blur2"></div>

<nav>

<div class="logo">

<img src="images/logo.png">

<h2>FindBack</h2>

</div>

<ul>

<li><a href="#">Home</a></li>

<li><a href="#features">Features</a></li>

<li><a href="#statistics">Statistics</a></li>

<li><a href="login.php" class="login">Login</a></li>

<li><a href="register.php" class="register">Register</a></li>

</ul>

</nav>

<section class="hero">

<div class="left">

<div class="badge">

<i class="fa-solid fa-location-dot"></i>

Smart Lost & Found Platform

</div>

<h1>

Find What Matters

<span>Most.</span>

</h1>

<p>

FindBack helps students and organizations report lost belongings, upload found items, verify ownership securely, and reconnect people with their valuables through one intelligent platform.

</p>

<div class="buttons">

<a href="register.php" class="primary">

Get Started

</a>

<a href="login.php" class="secondary">

Browse Items

</a>

</div>

</div>

<div class="right">

<div class="hero-card">

<img src="images/logo.png">

<h2>Welcome to FindBack</h2>

<p>

Your trusted Lost & Found Management System.

</p>

<div class="info">

<i class="fa-solid fa-magnifying-glass"></i>

<div>

<h4>Search Lost Items</h4>

<span>Find your belongings quickly.</span>

</div>

</div>

<div class="info">

<i class="fa-solid fa-box-open"></i>

<div>

<h4>Report Found Items</h4>

<span>Help return items to their owners.</span>

</div>

</div>

<div class="info">

<i class="fa-solid fa-shield-halved"></i>

<div>

<h4>Secure Verification</h4>

<span>Safe and verified ownership claims.</span>

</div>

</div>

</div>

</div>

</section>
<!-- ================= FEATURES ================= -->

<section id="features">

<div class="title">

<h2>Why Choose FindBack?</h2>

<p>

A modern platform designed to help users report, search and recover lost belongings easily.

</p>

</div>

<div class="feature-container">

<div class="feature-card">

<div class="icon">

<i class="fa-solid fa-magnifying-glass-location"></i>

</div>

<h3>Smart Search</h3>

<p>

Find lost and found items quickly using powerful search.

</p>

</div>

<div class="feature-card">

<div class="icon">

<i class="fa-solid fa-camera"></i>

</div>

<h3>Image Upload</h3>

<p>

Upload images to improve item identification.

</p>

</div>

<div class="feature-card">

<div class="icon">

<i class="fa-solid fa-user-check"></i>

</div>

<h3>Secure Claim</h3>

<p>

Only verified owners can successfully claim an item.

</p>

</div>

<div class="feature-card">

<div class="icon">

<i class="fa-solid fa-shield-halved"></i>

</div>

<h3>Admin Verification</h3>

<p>

Every claim is reviewed by the administrator.

</p>

</div>

</div>

</section>
<!-- ================= STATISTICS ================= -->

<section id="statistics">

<div class="title">

<h2>Live Platform Statistics</h2>

<p>

Real-time information from the FindBack database.

</p>

</div>

<div class="stats-container">

<div class="stat-card">

<div class="stat-icon">

<i class="fa-solid fa-users"></i>

</div>

<h1><?php echo $users['total']; ?></h1>

<span>Total Users</span>

</div>

<div class="stat-card">

<div class="stat-icon">

<i class="fa-solid fa-circle-exclamation"></i>

</div>

<h1><?php echo $lost['total']; ?></h1>

<span>Lost Items</span>

</div>

<div class="stat-card">

<div class="stat-icon">

<i class="fa-solid fa-box-open"></i>

</div>

<h1><?php echo $found['total']; ?></h1>

<span>Found Items</span>

</div>

<div class="stat-card">

<div class="stat-icon">

<i class="fa-solid fa-handshake"></i>

</div>

<h1><?php echo $claims['total']; ?></h1>

<span>Recovered Items</span>

</div>

</div>

</section>
<!-- ================= HOW IT WORKS ================= -->

<section id="how">

<div class="title">

<h2>How FindBack Works</h2>

<p>

Recover your belongings in four easy steps.

</p>

</div>

<div class="steps">

<div class="step">

<div class="number">1</div>

<h3>Report Item</h3>

<p>

Report your lost or found item with complete details.

</p>

</div>

<div class="step">

<div class="number">2</div>

<h3>Search Items</h3>

<p>

Browse the database and find matching items.

</p>

</div>

<div class="step">

<div class="number">3</div>

<h3>Submit Claim</h3>

<p>

Claim the item by providing ownership information.

</p>

</div>

<div class="step">

<div class="number">4</div>

<h3>Get Your Item</h3>

<p>

After admin verification, receive your belongings safely.

</p>

</div>

</div>

</section>



<!-- ================= CALL TO ACTION ================= -->

<section class="cta">

<h2>

Ready to Find Your Lost Item?

</h2>

<p>

Join FindBack today and experience a smarter Lost & Found Management System.

</p>

<a href="register.php">

Create Free Account

</a>

</section>



<!-- ================= FOOTER ================= -->

<footer>

<div class="footer-logo">

<img src="images/logo.png">

<h2>FindBack</h2>

</div>

<p>

Smart Lost & Found Management System

</p>

<p>

© <?php echo date("Y"); ?> FindBack. All Rights Reserved.

</p>

</footer>

</body>

</html>