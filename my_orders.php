<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost","root","","pink_beauty");
if($conn->connect_error){
    die("Connection Failed: ".$conn->connect_error);
}

$user_id = $_SESSION['user_id'];

/* ===== CANCEL ORDER ===== */
if(isset($_GET['cancel'])){
    $oid = (int)$_GET['cancel'];
    $conn->query("UPDATE orders 
                  SET order_status='CANCELLED', 
                  tracking_status='Cancelled'
                  WHERE id=$oid AND user_id=$user_id");
    header("Location: my_orders.php");
    exit();
}

/* ===== FETCH ORDERS ===== */
$orders = $conn->query("
SELECT * FROM orders
WHERE user_id = $user_id
ORDER BY id DESC
");

$wishCount = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;
$cartCount = array_sum($_SESSION['cart'] ?? []);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders | Pink Beauty</title>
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
body{background:#f5f5f5;padding:30px}
.order-card{
background:#fff;
padding:20px;
margin-bottom:25px;
border-radius:12px;
box-shadow:0 4px 10px rgba(0,0,0,.08)
}
.product{
display:flex;
align-items:center;
border-bottom:1px solid #eee;
padding:10px 0;
}
.product img{height:70px;margin-right:15px}
.status{font-weight:bold;color:#e91e63}
.btn{
display:inline-block;
padding:8px 14px;
border-radius:6px;
text-decoration:none;
margin-top:10px;
}
.cancel{background:#333;color:#fff}
.invoice{background:#e91e63;color:#fff}
.track{background:#2196f3;color:#fff}
.header{
display:flex;
justify-content:space-between;
margin-bottom:10px;
}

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
<h2>🛍 My Orders</h2>

<?php if($orders->num_rows > 0){ ?>
<?php while($order = $orders->fetch_assoc()){ ?>

<div class="order-card">

<div class="header">
<div>
<strong>Order #<?= $order['id'] ?></strong><br>
Total: ₹<?= number_format($order['total'],2) ?><br>
Payment: <?= $order['payment_method'] ?> (<?= $order['payment_status'] ?>)
</div>

<div class="status">
<?= $order['tracking_status'] ?>
</div>
</div>

<?php
$order_id = $order['id'];

$items = $conn->query("
SELECT order_items.*, products.image
FROM order_items
LEFT JOIN products ON order_items.product_id = products.id
WHERE order_items.order_id = $order_id
");
?>

<?php while($item = $items->fetch_assoc()){ ?>
<div class="product">
<img src="<?= $item['image'] ?>">
<div>
<?= $item['product_name'] ?><br>
Qty: <?= $item['qty'] ?><br>
₹<?= number_format($item['price'],2) ?>
</div>
</div>
<?php } ?>

<br>
<?php if($order['order_status'] != 'CANCELLED'){ ?>
<a href="?cancel=<?= $order_id ?>" class="btn cancel"
onclick="return confirm('Cancel this order?')">
Cancel Order
</a>
<?php } ?>

<a href="track.php?id=<?= $order_id ?>" class="btn track">
Track Order
</a>

<a href="invoice.php?id=<?= $order_id ?>" class="btn invoice">
Download Invoice
</a>

</div>

<?php } ?>
<?php } else { ?>
<p>No Orders Found</p>
<?php } ?>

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