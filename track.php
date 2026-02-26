<?php
session_start();

$conn = new mysqli("localhost","root","","pink_beauty");
if($conn->connect_error) die("DB Error");

$id = (int)$_GET['id'];

$result = $conn->query("SELECT * FROM orders WHERE id=$id");
if(!$result || $result->num_rows == 0){
    die("Order not found");
}

$order = $result->fetch_assoc();

$status = $order['tracking_status'] ?? $order['order_status'] ?? "Processing";

$deliveryBoy = "Amisha";
$contact = "9510169758";

$created = strtotime($order['created_at']);
$estimatedDate = date("d M Y", strtotime("+3 days", $created));

$steps = [
    "Processing" => 1,
    "Shipped" => 2,
    "Out for Delivery" => 3,
    "Delivered" => 4,
    "Cancelled" => 0
];

$currentStep = $steps[$status] ?? 1;

$wishCount = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;
$cartCount = array_sum($_SESSION['cart'] ?? []);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Track Order | Pink Beauty</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
a{text-decoration:none;color:inherit}

/* NAVBAR */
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

/* PAGE */
body{background:#f4f6f9;}
.container{
max-width:800px;
margin:50px auto;
background:#fff;
padding:30px;
border-radius:12px;
box-shadow:0 6px 18px rgba(0,0,0,0.08);
}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
.back-btn{background:#333;color:#fff;padding:8px 14px;border-radius:6px;text-decoration:none;font-size:14px}
h2{margin:0}
.status{font-size:18px;margin-bottom:20px}
.progress-bar{display:flex;justify-content:space-between;margin:30px 0;position:relative}
.progress-bar::before{content:"";position:absolute;top:18px;left:0;width:100%;height:4px;background:#ddd;z-index:0}
.step{text-align:center;width:25%;position:relative;z-index:1}
.circle{width:35px;height:35px;line-height:35px;border-radius:50%;background:#ddd;margin:auto;color:#fff}
.active .circle{background:#e91e63;animation:pulse 1.2s infinite}
@keyframes pulse{0%{transform:scale(1);}50%{transform:scale(1.1);}100%{transform:scale(1);}}
.label{margin-top:8px;font-size:13px}
.delivery-box{background:#fde4ef;padding:15px;border-radius:8px;margin-top:20px}
.map{margin-top:20px;height:200px;border-radius:10px;overflow:hidden}
.map iframe{width:100%;height:100%;border:0}
.cancel{margin-top:20px;display:inline-block;padding:10px 15px;background:#333;color:#fff;border-radius:6px;text-decoration:none}

/* FOOTER */
.footer{
background:#111;color:#fff;
padding:40px 20px;margin-top:40px;
}
.footer-container{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:30px;
max-width:1100px;
margin:auto;
}
.footer-box h3{
color:#e91e63;margin-bottom:10px;font-size:18px;
}
.footer-box a{
display:block;color:#ccc;margin-bottom:6px;
transition:.3s;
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
</style>
</head>
<body>

<!-- NAVBAR -->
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
<!-- PAGE CONTENT -->
<div class="container">

<div class="topbar">
<h2>Track Order #<?= $order['id'] ?></h2>
<a href="my_orders.php" class="back-btn">← Back</a>
</div>

<div class="status">
Current Status: <span class="badge"><?= $status ?></span>
</div>

<div>
Estimated Delivery: <strong><?= $estimatedDate ?></strong>
</div>

<div class="progress-bar">
<?php
$labels = ["Processing","Shipped","Out for Delivery","Delivered"];
$stepNum = 1;
foreach($labels as $label){
    $active = ($currentStep >= $stepNum) ? "active" : "";
?>
<div class="step <?= $active ?>">
    <div class="circle"><?= $stepNum ?></div>
    <div class="label"><?= $label ?></div>
</div>
<?php
$stepNum++;
}
?>
</div>

<div class="delivery-box">
<strong>Delivery Partner:</strong> <?= $deliveryBoy ?><br>
<strong>Contact:</strong> +91 <?= $contact ?>
</div>

<div class="map">
<iframe src="https://www.google.com/maps?q=Surat,Gujarat&output=embed"></iframe>
</div>

<?php if($status != "Delivered" && $status != "Cancelled"){ ?>
<a href="cancel-order.php?id=<?= $order['id'] ?>" class="cancel">Cancel Order</a>
<?php } ?>

</div>

<!-- FOOTER -->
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