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
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Store Locator | Pink Beauty</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
a{text-decoration:none;color:inherit}

/* ===== NAVBAR ===== */
.navbar{display:flex;justify-content:space-between;align-items:center;padding:15px 20px;border-bottom:1px solid #eee;background:#fff}
.nav-left{display:flex;align-items:center;gap:15px}
.logo{font-size:22px;font-weight:bold;color:#e91e63}
.menu-btn{font-size:22px;cursor:pointer;display:none}

.nav-links{list-style:none;display:flex;gap:25px}
.nav-links a:hover{color:#e91e63}

.nav-icons{display:flex;gap:15px;font-size:20px;align-items:center}
.heart-badge{position:relative}
.badge{position:absolute;top:-8px;right:-10px;background:#e91e63;color:#fff;font-size:11px;padding:2px 6px;border-radius:50%}
.username{font-size:14px}

/* ===== STORE PAGE ===== */
.store-wrap{max-width:1100px;margin:60px auto;padding:20px}
.store-title{text-align:center;color:#e91e63;margin-bottom:30px}

.store-grid{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:25px
}

.store-card{
background:#fff;
border-radius:8px;
padding:20px;
box-shadow:0 0 12px rgba(0,0,0,0.08)
}

.store-card h3{color:#333;margin-bottom:8px}
.store-card p{color:#555;font-size:14px;margin-bottom:6px}

.map-btn{
display:inline-block;
margin-top:10px;
background:#e91e63;
color:#fff;
padding:8px 12px;
border-radius:6px;
font-size:13px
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
.store-grid{grid-template-columns:1fr}
.footer-container{grid-template-columns:1fr}
}
</style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar">

<div class="nav-left">
<div class="menu-btn" onclick="toggleMenu()">
<i class="fa-solid fa-bars" id="menuIcon"></i>
</div>
<a href="home.php" class="logo">Pink Beauty Store</a>
</div>

<!-- About / Contact / Careers hidden -->
<ul class="nav-links" id="navLinks">
<li><a href="home.php">New In</a></li>
<li><a href="skincare.php">Skin Care</a></li>
<li><a href="haircare.php">Hair Care</a></li>
<li><a href="perfume.php">Perfume</a></li>
<li><a href="makeup.php">Makeup</a></li>
</ul>

<div class="nav-icons">

<?php if(isset($_SESSION['user_name'])): ?>
<span class="username">Hi, <?=htmlspecialchars($_SESSION['user_name'])?></span>
<a href="logout.php" style="color:#e91e63;font-size:14px;">Logout</a>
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

<!-- ===== STORE CONTENT ===== -->
<div class="store-wrap">

<h1 class="store-title">Find Our Stores</h1>

<div class="store-grid">

<div class="store-card">
<h3>New Delhi Store</h3>
<p>Connaught Place</p>
<p>Open: 10 AM – 9 PM</p>
<p>Phone: +91 98765 11111</p>
<a class="map-btn" target="_blank"
href="https://maps.google.com/?q=connaught+place+delhi">View Map</a>
</div>

<div class="store-card">
<h3>Mumbai Store</h3>
<p>Bandra West</p>
<p>Open: 11 AM – 10 PM</p>
<p>Phone: +91 98765 22222</p>
<a class="map-btn" target="_blank"
href="https://maps.google.com/?q=bandra+mumbai">View Map</a>
</div>

<div class="store-card">
<h3>Bangalore Store</h3>
<p>MG Road</p>
<p>Open: 10 AM – 9 PM</p>
<p>Phone: +91 98765 33333</p>
<a class="map-btn" target="_blank"
href="https://maps.google.com/?q=mg+road+bangalore">View Map</a>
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
