<?php
session_start();

/* ===== DATABASE AUTO SETUP ===== */
$conn = new mysqli("localhost","root","");
if($conn->connect_error) die("DB Error: ".$conn->connect_error);

$conn->query("CREATE DATABASE IF NOT EXISTS pink_beauty");
$conn->select_db("pink_beauty");

$conn->query("CREATE TABLE IF NOT EXISTS products(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200),
    price INT,
    sale_price INT,
    category VARCHAR(50),
    image VARCHAR(255)
)");

$resCheck = $conn->query("SELECT COUNT(*) as cnt FROM products");
if($resCheck->fetch_assoc()['cnt']==0){
    $conn->query("INSERT INTO products (name, price, sale_price, category, image) VALUES
    ('Lipstick Red', 500, 450, 'makeup', 'assets/lipstick.jpg'),
    ('Foundation', 800, 700, 'makeup', 'assets/foundation.jpg'),
    ('Face Wash', 300, 250, 'skincare', 'assets/facewash.jpg'),
    ('Shampoo', 400, 350, 'haircare', 'assets/shampoo.jpg')
    ");
}

$result = $conn->query("SELECT * FROM products WHERE category='makeup' ORDER BY id DESC");

$wishCount = count($_SESSION['wishlist'] ?? []);
$cartCount = array_sum($_SESSION['cart'] ?? []);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Makeup | Pink Beauty</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
a{text-decoration:none;color:inherit}

/* ===== NAVBAR (Perfume Style) ===== */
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

/* ===== PAGE ===== */
.page{max-width:1300px;margin:50px auto;padding:0 20px}
.page-header{text-align:center;margin-bottom:40px}
.page-header h1{font-size:36px;color:#e91e63;margin-bottom:8px}
.page-header p{font-size:16px;color:#666}

.grid{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:25px;
}

.card{
border:1px solid #eee;
border-radius:8px;
overflow:hidden;
background:#fff;
transition:.3s;
position:relative;
height:420px;
display:flex;
flex-direction:column;
justify-content:space-between;
}

.card:hover{
transform:translateY(-6px);
box-shadow:0 10px 25px rgba(0,0,0,0.08)
}

.card img{
width:100%;
height:250px;
object-fit:cover;
}

.wish-btn{
position:absolute;
top:10px;
right:10px;
background:#fff;
border-radius:50%;
padding:8px;
box-shadow:0 2px 6px rgba(0,0,0,.15)
}

.product-info{
padding:15px;
text-align:center;
}

.product-info h3{
font-size:16px;
margin-bottom:8px;
min-height:40px;
}

.price{
font-size:18px;
color:#e91e63;
font-weight:bold
}

.old{
font-size:14px;
color:#999;
text-decoration:line-through
}

/* FOOTER */
.footer{background:#111;color:#fff;padding:40px 20px;margin-top:40px}
.footer-container{display:grid;grid-template-columns:repeat(4,1fr);gap:30px;max-width:1100px;margin:auto}
.footer-box h3{color:#e91e63;margin-bottom:10px;font-size:18px}
.footer-box a{display:block;color:#ccc;margin-bottom:6px;transition:.3s}
.footer-box a:hover{color:#e91e63}
.footer-contact p{color:#ccc;font-size:14px;margin-bottom:6px}
.footer-copy{text-align:center;margin-top:20px;color:#aaa;border-top:1px solid #333;padding-top:10px;font-size:14px}

@media(max-width:1200px){
.grid{grid-template-columns:repeat(3,1fr);}
}
@media(max-width:900px){
.grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:600px){
.grid{grid-template-columns:1fr;}
.card{height:auto}
.card img{height:220px}
.page-header h1{font-size:28px}
.page-header p{font-size:14px}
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

<div class="page">
<div class="page-header">
<h1>Makeup</h1>
<p>Makeup essentials for your daily glow 💄</p>
</div>

<div class="grid">
<?php if($result && $result->num_rows>0){ ?>
<?php while($p=$result->fetch_assoc()){ ?>
<div class="card">

<a href="wishlist-add.php?id=<?= $p['id'] ?>" class="wish-btn">
<i class="fa-regular fa-heart"></i>
</a>

<a href="product.php?id=<?= $p['id'] ?>">
<img src="<?= $p['image'] ?>" alt="<?= $p['name'] ?>">
</a>

<div class="product-info">
<h3><?= $p['name'] ?></h3>
<div class="price">₹<?= $p['sale_price'] ?></div>
<div class="old">₹<?= $p['price'] ?></div>
</div>

</div>
<?php } } else { ?>
<h2 style="text-align:center;width:100%">No Products Added Yet</h2>
<?php } ?>
</div>
</div>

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
<a href="#">Facebook</a>
<a href="#">Instagram</a>
<a href="#">Twitter</a>
</div>
</div>

<div class="footer-copy">
© <?=date("Y")?> Pink Beauty. All Rights Reserved.
</div>
</footer>

</body>
</html>