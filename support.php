<?php
session_start();

/* ===== DB CONNECT ===== */
$conn = new mysqli("localhost","root","","pink_beauty");
if($conn->connect_error) die("DB Error");

/* ===== SESSION SAFE ===== */
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if(!isset($_SESSION['wishlist'])) $_SESSION['wishlist'] = [];

$wishCount = count($_SESSION['wishlist']);
$cartCount = array_sum($_SESSION['cart']);

$successMsg = "";
if($_SERVER["REQUEST_METHOD"]=="POST"){
$successMsg = "Support request submitted successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Support | Pink Beauty</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
a{text-decoration:none;color:inherit}

/* ===== NAVBAR ===== */
/* ===== NAVBAR (Makeup Style Same) ===== */
.navbar{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 20px;
border-bottom:1px solid #eee;
background:#fff;
flex-wrap:wrap;
position:relative;
}

.nav-left{
display:flex;
align-items:center;
gap:15px;
}

.logo{
font-size:22px;
font-weight:bold;
color:#e91e63;
}

.menu-btn{
font-size:22px;
cursor:pointer;
display:none;
}

.nav-links{
list-style:none;
display:flex;
gap:25px;
flex-wrap:wrap;
}

.nav-links a:hover{
color:#e91e63;
}

.search-form{
display:flex;
border:1px solid #ddd;
border-radius:25px;
overflow:hidden;
margin-right:10px;
}

.search-form input{
border:0;
padding:6px 12px;
width:180px;
outline:none;
}

.search-form button{
border:0;
background:#e91e63;
color:#fff;
padding:6px 12px;
cursor:pointer;
}

.nav-icons{
display:flex;
gap:15px;
font-size:20px;
align-items:center;
flex-wrap:wrap;
}

.heart-badge{position:relative}

.badge{
position:absolute;
top:-8px;
right:-10px;
background:#e91e63;
color:#fff;
font-size:11px;
padding:2px 6px;
border-radius:50%;
}

/* MOBILE */
@media(max-width:900px){
.menu-btn{display:block;}

.nav-links{
position:absolute;
top:100%;
left:0;
width:100%;
background:#fff;
flex-direction:column;
padding:20px;
display:none;
border-top:1px solid #eee;
}

.nav-links.active{
display:flex;
}
}

/* ===== SUPPORT PAGE ===== */
.support-wrap{max-width:1000px;margin:60px auto;padding:30px}
.support-title{text-align:center;color:#e91e63;margin-bottom:30px}

.support-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:30px
}

.support-card{
background:#fff;
padding:25px;
border-radius:8px;
box-shadow:0 0 12px rgba(0,0,0,0.08)
}

.support-card h3{margin-bottom:15px;color:#333}

.support-card input,
.support-card textarea{
width:100%;
padding:12px;
margin-bottom:12px;
border:1px solid #ccc;
border-radius:5px
}

.support-card button{
background:#e91e63;
color:#fff;
border:none;
padding:12px;
border-radius:6px;
cursor:pointer;
width:100%
}

.faq-item{margin-bottom:15px}
.faq-item strong{color:#333}
.faq-item p{font-size:14px;color:#555;margin-top:5px}

.success{
color:green;
font-weight:bold;
text-align:center;
margin-top:10px
}

/* ===== FOOTER ===== */
.footer{background:#111;color:#fff;padding:40px 20px;margin-top:40px}
.footer-container{display:grid;grid-template-columns:repeat(4,1fr);gap:30px;max-width:1100px;margin:auto}

.footer-box h3{color:#e91e63;margin-bottom:10px}
.footer-box a{display:block;color:#ccc;margin-bottom:6px}
.footer-box a:hover{color:#e91e63}

.footer-contact p{color:#ccc;font-size:14px;margin-bottom:6px}

.footer-copy{text-align:center;margin-top:20px;color:#aaa;border-top:1px solid #333;padding-top:10px}

/* ===== RESPONSIVE ===== */
@media(max-width:768px){
.menu-btn{display:block}
.nav-links{
position:absolute;
top:70px;
left:0;
width:100%;
background:#fff;
flex-direction:column;
padding:20px;
display:none
}
.nav-links.active{display:flex}
.support-grid{grid-template-columns:1fr}
.footer-container{grid-template-columns:1fr}
}
</style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<!-- NAVBAR -->
<nav class="navbar">

<div class="nav-left">
<div class="menu-btn" onclick="toggleMenu()">
<i class="fa-solid fa-bars" id="menuIcon"></i>
</div>
<a href="home.php" class="logo">Pink Beauty Store</a>
</div>

<ul class="nav-links" id="navLinks">
<li><a href="home.php">New In</a></li>
<li><a href="skincare.php">Skin Care</a></li>
<li><a href="haircare.php">Hair Care</a></li>
<li><a href="perfume.php">Perfume</a></li>
<li><a href="makeup.php">Makeup</a></li>
</ul>

<div class="nav-icons">

<form action="search.php" method="get" class="search-form">
<input type="text" name="q" placeholder="Search..." required>
<button type="submit"><i class="fa fa-search"></i></button>
</form>

<?php if(isset($_SESSION['user_name'])): ?>
<span style="font-size:14px;">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
<a href="my_orders.php" style="font-size:14px;background:#e91e63;color:#fff;padding:6px 14px;border-radius:6px;">My Orders</a>
<a href="logout.php" style="font-size:14px;color:#e91e63;">Logout</a>
<?php else: ?>
<a href="login.php"><i class="fa fa-user"></i></a>
<?php endif; ?>

<a href="wishlist.php" class="heart-badge">
<i class="fa-regular fa-heart"></i>
<?php if($wishCount>0){ ?><span class="badge"><?= $wishCount ?></span><?php } ?>
</a>

<a href="cart.php" class="heart-badge">
<i class="fa fa-shopping-cart"></i>
<?php if($cartCount>0){ ?><span class="badge"><?= $cartCount ?></span><?php } ?>
</a>

</div>
</nav>

<script>
function toggleMenu(){
document.getElementById("navLinks").classList.toggle("active");
document.getElementById("menuIcon").classList.toggle("fa-bars");
document.getElementById("menuIcon").classList.toggle("fa-xmark");
}
</script>

<!-- ===== SUPPORT CONTENT ===== -->
<div class="support-wrap">

<h1 class="support-title">Customer Support</h1>

<div class="support-grid">

<!-- FORM -->
<div class="support-card">
<h3>Submit Support Ticket</h3>

<form method="POST">
<input type="text" name="name" placeholder="Your Name" required>
<input type="email" name="email" placeholder="Email" required>
<textarea name="issue" rows="5" placeholder="Describe your issue" required></textarea>
<button type="submit">Submit Request</button>
</form>

<?php if($successMsg){ ?>
<div class="success"><?= $successMsg ?></div>
<?php } ?>

</div>

<!-- FAQ -->
<div class="support-card">
<h3>Quick Help</h3>

<div class="faq-item">
<strong>Where is my order?</strong>
<p>You can track orders inside your account → orders section.</p>
</div>

<div class="faq-item">
<strong>How to return a product?</strong>
<p>Visit returns page and submit return request.</p>
</div>

<div class="faq-item">
<strong>Payment failed?</strong>
<p>Please retry or use another payment method.</p>
</div>

<div class="faq-item">
<strong>Need urgent help?</strong>
<p>Email us at support@pinkbeauty.com</p>
</div>

</div>

</div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer">

<div class="footer-container">

<div class="footer-box">
<h3>Company</h3>
<a href="about.php">About Us</a>
<a href="careers.php">Careers</a>
<a href="contact.php">Contact</a>
</div>

<div class="footer-box">
<h3>Help</h3>
<a href="faq.php">FAQ</a>
<a href="shipping.php">Shipping</a>
<a href="returns.php">Returns</a>
<a href="support.php">Support</a>
</div>

<div class="footer-box footer-contact">
<h3>Contact Info</h3>
<p>Delhi, India</p>
<p>+91 98765 43210</p>
<p>support@pinkbeauty.com</p>
</div>

<div class="footer-box">
<h3>Follow Us</h3>
<a href="https://facebook.com" target="_blank">Facebook</a>
<a href="https://instagram.com" target="_blank">Instagram</a>
<a href="https://twitter.com" target="_blank">Twitter</a>
</div>

</div>

<div class="footer-copy">
© <?= date("Y") ?> Pink Beauty. All Rights Reserved.
</div>

</footer>

<script>
function toggleMenu(){
document.getElementById("navLinks").classList.toggle("active");
document.getElementById("menuIcon").classList.toggle("fa-bars");
document.getElementById("menuIcon").classList.toggle("fa-xmark");
}
</script>

</body>
</html>
