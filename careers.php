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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Careers | Pink Beauty</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
a{text-decoration:none;color:inherit}

/* ===== NAVBAR (SAME AS ABOUT PAGE) ===== */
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

.nav-left{display:flex;align-items:center;gap:15px;}

.logo{font-size:22px;font-weight:bold;color:#e91e63;}

.menu-btn{font-size:22px;cursor:pointer;display:none;}

.nav-links{
list-style:none;
display:flex;
gap:25px;
flex-wrap:wrap;
}

.nav-links a:hover{color:#e91e63;}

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

.heart-badge{position:relative;}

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

.nav-links.active{display:flex;}
}

/* ===== CAREERS CONTENT SAME ===== */
.careers-page{
max-width:1100px;
margin:60px auto;
padding:30px;
background:#fff;
box-shadow:0 0 15px rgba(0,0,0,0.08);
border-radius:6px;
}

.careers-page h1{
text-align:center;
color:#e91e63;
margin-bottom:25px;
}

.job-card{
border:1px solid #eee;
border-radius:6px;
padding:18px;
margin-bottom:20px;
background:#fafafa;
}

.job-card h3{margin-bottom:8px;}
.job-card p{font-size:14px;margin-bottom:10px;color:#555;}

.apply-btn{
background:#e91e63;
color:#fff;
padding:10px 16px;
border:none;
border-radius:6px;
cursor:pointer;
}

/* FOOTER SAME */
.footer{background:#111;color:#fff;padding:40px 20px;margin-top:40px}
.footer-container{display:grid;grid-template-columns:repeat(4,1fr);gap:30px;max-width:1100px;margin:auto}
.footer-box h3{color:#e91e63;margin-bottom:10px}
.footer-box a{display:block;color:#ccc;margin-bottom:6px}
.footer-box a:hover{color:#e91e63}
.footer-contact p{color:#ccc;font-size:14px;margin-bottom:6px}
.footer-copy{text-align:center;margin-top:20px;color:#aaa;border-top:1px solid #333;padding-top:10px}

@media(max-width:600px){
.footer-container{grid-template-columns:1fr}
}
</style>
</head>

<body>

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

<!-- CAREERS CONTENT -->
<div class="careers-page">

<h1>Join Our Team</h1>

<div class="job-card">
<h3>Beauty Advisor</h3>
<p>Location: New Delhi | Experience: 1-2 years | Full-time</p>
<p>Assist customers and recommend beauty products.</p>
<button class="apply-btn">Apply Now</button>
</div>

<div class="job-card">
<h3>Content Creator</h3>
<p>Location: Mumbai | Experience: 2+ years</p>
<p>Create social media & product content.</p>
<button class="apply-btn">Apply Now</button>
</div>

<div class="job-card">
<h3>Store Manager</h3>
<p>Location: Bangalore | Experience: 3+ years</p>
<p>Manage store operations & staff.</p>
<button class="apply-btn">Apply Now</button>
</div>

</div>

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
<a href="#">Facebook</a>
<a href="#">Instagram</a>
<a href="#">Twitter</a>
</div>
</div>

<div class="footer-copy">
© <?= date("Y") ?> Pink Beauty. All Rights Reserved.
</div>
</footer>

</body>
</html>