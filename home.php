<?php
session_start();

/* ===== DATABASE ===== */
$conn = new mysqli("localhost","root","");
if($conn->connect_error) die("DB Error");

$conn->query("CREATE DATABASE IF NOT EXISTS pink_beauty");
$conn->select_db("pink_beauty");

/* ===== PRODUCTS TABLE ===== */
$conn->query("CREATE TABLE IF NOT EXISTS products(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(200),
price INT,
sale_price INT,
category VARCHAR(50),
image VARCHAR(255),
description TEXT
)");

/* ===== SAMPLE DATA ===== */
$c = $conn->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c'];
if($c==0){
$conn->query("INSERT INTO products
(name,price,sale_price,category,image,description) VALUES
('Lipstick Red',500,450,'home','assets/lipstick.jpg','Long lasting matte lipstick'),
('Face Wash',300,250,'home','assets/facewash.jpg','Gentle daily face wash'),
('Perfume Rose',1200,1000,'home','assets/perfume.jpg','Fresh rose perfume'),
('Shampoo',400,350,'home','assets/shampoo.jpg','Repair shampoo'),
('Body Lotion',350,300,'home','assets/lotion.jpg','Moisturizing lotion')
");
}

/* ===== SESSION SAFE ===== */
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if(!isset($_SESSION['wishlist'])) $_SESSION['wishlist'] = [];

/* ===== ADD TO CART ===== */
if(isset($_POST['add_cart'])){
    $pid=(int)$_POST['pid'];
    $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + 1;
    header("Location: home.php");
    exit;
}

$wishCount = count($_SESSION['wishlist']);
$cartCount = array_sum($_SESSION['cart']);

$products = $conn->query("SELECT * FROM products WHERE category='home'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pink Beauty Store</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
a{text-decoration:none;color:inherit}

/* ===== NAVBAR ===== */
.navbar{
display:flex;justify-content:space-between;align-items:center;
padding:15px 20px;border-bottom:1px solid #eee;background:#fff;
flex-wrap:wrap;
}
.logo{font-size:22px;font-weight:bold;color:#e91e63}
.nav-links{list-style:none;display:flex;gap:15px;flex-wrap:wrap}
.nav-icons{display:flex;gap:15px;font-size:20px;align-items:center;flex-wrap:wrap}
.nav-links a:hover{color:#e91e63}

.heart-badge{position:relative}
.badge{
position:absolute;top:-8px;right:-10px;
background:#e91e63;color:#fff;
font-size:11px;padding:2px 6px;border-radius:50%;
}
/* ===== NAVBAR ===== */
.navbar{display:flex;justify-content:space-between;align-items:center;padding:15px 20px;border-bottom:1px solid #eee;background:#fff;flex-wrap:wrap;position:relative;}
.nav-left{display:flex;align-items:center;gap:15px;}
.logo{font-size:22px;font-weight:bold;color:#e91e63;}
.menu-btn{font-size:22px;cursor:pointer;display:none;}
.nav-links{list-style:none;display:flex;gap:25px;flex-wrap:wrap;}
.nav-links a:hover{color:#e91e63;}
.search-form{display:flex;border:1px solid #ddd;border-radius:25px;overflow:hidden;margin-right:10px;}
.search-form input{border:0;padding:6px 12px;width:180px;outline:none;}
.search-form button{border:0;background:#e91e63;color:#fff;padding:6px 12px;cursor:pointer;}
.nav-icons{display:flex;gap:15px;font-size:20px;align-items:center;flex-wrap:wrap;}
.heart-badge{position:relative;}
.badge{position:absolute;top:-8px;right:-10px;background:#e91e63;color:#fff;font-size:11px;padding:2px 6px;border-radius:50%;}
.username{font-size:14px;}
.myorders-btn{background:#e91e63;color:#fff;padding:6px 12px;border-radius:6px;font-size:14px;margin-left:10px;}

@media(max-width:900px){
.menu-btn{display:block;}
.nav-links{position:absolute;top:100%;left:0;width:100%;background:#fff;flex-direction:column;padding:20px;display:none;border-top:1px solid #eee;}
.nav-links.active{display:flex;}
}


/* ===== BANNER ===== */
.banner-slider{
width:100%;
overflow:hidden;
}
.banner-slide img{
width:100%;
height:60vh;
object-fit:cover;
border-radius:8px;
}

/* ===== CATEGORIES ===== */
.home-categories{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
gap:15px;
padding:40px 20px;
}
.category-box{position:relative;border-radius:8px;overflow:hidden;}
.category-box img{width:100%;height:200px;object-fit:cover;border-radius:8px;}
.overlay{
position:absolute;inset:0;background:rgba(0,0,0,.45);
display:flex;justify-content:center;align-items:center;
color:#fff;font-size:18px;font-weight:bold;
text-align:center;
}

/* ===== PRODUCTS ===== */
.product-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
padding:20px;
}
.product-card{
border:1px solid #eee;border-radius:8px;
padding:10px;text-align:center;background:#fff;
transition:0.3s;
}
.product-card:hover{
box-shadow:0 4px 15px rgba(0,0,0,0.1);
}
.product-card img{
width:100%;height:220px;object-fit:cover;
border-radius:6px;
}
.desc{font-size:13px;color:#666;margin-top:6px;}
.add-cart-btn{
background:#e91e63;color:#fff;border:none;
padding:8px;width:100%;border-radius:6px;
margin-top:8px;cursor:pointer;
transition:0.3s;
}
.add-cart-btn:hover{background:#c2185b}

/* ===== FOOTER ===== */
.footer{
background:#111;color:#fff;
padding:40px 20px;margin-top:40px;
}
.footer-container{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:30px;
max-width:1100px;
margin:auto;
}
.footer-box h3{
color:#e91e63;margin-bottom:10px;font-size:18px;
}
.footer-box a{
display:block;color:#ccc;margin-bottom:6px;
transition:0.3s;
}
.footer-box a:hover{color:#e91e63}
.footer-contact p{
color:#ccc;font-size:14px;margin-bottom:6px;
}
.footer-copy{
text-align:center;margin-top:20px;color:#aaa;
border-top:1px solid #333;padding-top:10px;
font-size:14px;
}

/* ===== RESPONSIVE ===== */
@media(max-width:768px){
.navbar{flex-direction:column;align-items:flex-start;gap:10px;}
.nav-links{gap:10px;}
.nav-icons{gap:10px;}
.banner-slide img{height:45vh;}
.home-categories{gap:12px;padding:30px 10px;}
.product-grid{gap:15px;padding:15px;}
.product-card img{height:180px;}
}
@media(max-width:480px){
.nav-links{flex-direction:column;gap:8px;}
.nav-icons{flex-wrap:wrap;}
.banner-slide img{height:35vh;}
.home-categories{grid-template-columns:repeat(auto-fit,minmax(140px,1fr));padding:20px 10px;}
.product-grid{grid-template-columns:repeat(auto-fit,minmax(160px,1fr));padding:10px;gap:12px;}
.product-card img{height:150px;}
.desc{font-size:12px;}
.add-cart-btn{padding:6px;font-size:14px;}
.overlay{font-size:16px;}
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
<span class="username">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
<a href="my_orders.php" class="myorders-btn">My Orders</a>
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

<!-- Rest of your page same as before (banner, categories, products, footer) -->

<script>
$('.banner-slider').slick({dots:true,autoplay:true,arrows:false,autoplaySpeed:2500});

function toggleMenu(){
document.getElementById("navLinks").classList.toggle("active");
document.getElementById("menuIcon").classList.toggle("fa-bars");
document.getElementById("menuIcon").classList.toggle("fa-xmark");
}
</script>

<!-- ===== BANNER ===== -->
<div class="banner-slider">
<div class="banner-slide"><img src="assets/banner1.jpg" alt="Banner 1"></div>
<div class="banner-slide"><img src="assets/banner2.jpg" alt="Banner 2"></div>
<div class="banner-slide"><img src="assets/banner3.jpg" alt="Banner 3"></div>
</div>

<!-- ===== CATEGORIES ===== -->
<section class="home-categories">
<a href="haircare.php" class="category-box"><img src="assets/cat1-hair.jpg" alt="Hair Care"><div class="overlay">Hair Care</div></a>
<a href="skincare.php" class="category-box"><img src="assets/cat-skin.jpg" alt="Skin Care"><div class="overlay">Skin Care</div></a>
<a href="makeup.php" class="category-box"><img src="assets/cat-makeup.jpg" alt="Makeup"><div class="overlay">Makeup</div></a>
<a href="perfume.php" class="category-box"><img src="assets/cat-perfume.jpg" alt="Perfume"><div class="overlay">Perfume</div></a>
</section>

<!-- ===== PRODUCTS ===== -->
<div class="product-grid">
<?php while($p=$products->fetch_assoc()): ?>
<div class="product-card">
<a href="product.php?id=<?=$p['id']?>">
<img src="<?=$p['image']?>" alt="<?=$p['name']?>">
<h4><?=$p['name']?></h4>
<p>₹<?=$p['sale_price'] ?: $p['price']?></p>
<div class="desc"><?=$p['description']?></div>
</a>

<form method="post">
<input type="hidden" name="pid" value="<?=$p['id']?>">
<button name="add_cart" class="add-cart-btn">Add To Cart</button>
</form>
</div>
<?php endwhile; ?>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer">
<div class="footer-container">

<div class="footer-box">
<h3>Company</h3>
<a href="about.php">About Us</a>
<a href="careers.php">Careers</a>
<a href="contact.php">Contact</a>
<a href="store-locator.php">Store Locator</a>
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
$('.banner-slider').slick({
dots:true,
autoplay:true,
arrows:false,
autoplaySpeed:2500
});
</script>

</body>
</html>