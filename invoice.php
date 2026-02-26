<?php
session_start();

$conn = new mysqli("localhost","root","","pink_beauty");
if($conn->connect_error) die("DB Error");

$id = (int)$_GET['id'];

$order = $conn->query("SELECT * FROM orders WHERE id=$id")->fetch_assoc();
$items = $conn->query("SELECT * FROM order_items WHERE order_id=$id");

$company = "Pink Beauty";
$address = "Surat, Gujarat, India";
$phone = "+91 9510169758";
$email = "support@pinkbeauty.com";

$date = date("d M Y", strtotime($order['created_at']));

$wishCount = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;
$cartCount = array_sum($_SESSION['cart'] ?? []);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Invoice - Order #<?= $id ?></title>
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
body{background:#f4f6f9;padding:20px;}
.invoice-box{
max-width:900px;
margin:40px auto;
background:#fff;
padding:40px;
border-radius:12px;
box-shadow:0 8px 25px rgba(0,0,0,0.08);
}
.print-btn{text-align:right;margin-bottom:20px}
button{background:#e91e63;color:#fff;padding:10px 16px;border:none;border-radius:6px;cursor:pointer}
.header{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;flex-wrap:wrap}
.logo-box{font-size:28px;font-weight:bold;color:#e91e63;margin-bottom:10px}
.company-details{text-align:right;font-size:14px;color:#555}
.invoice-title{text-align:center;margin:20px 0;font-size:24px}
.details{display:flex;justify-content:space-between;margin-bottom:25px;font-size:14px;flex-wrap:wrap}
.details > div{margin-bottom:15px}
table{width:100%;border-collapse:collapse;margin-bottom:20px;table-layout:fixed;word-wrap:break-word;}
th, td{padding:12px;border-bottom:1px solid #eee;text-align:left}
th{background:#fde4ef}
.total{text-align:right;font-size:18px;font-weight:bold;color:#e91e63}
.footer-text{text-align:center;margin-top:40px;font-size:13px;color:#777}

@media print{
button{display:none;}
body{background:#fff;padding:0;}
.invoice-box{box-shadow:none;}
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

/* RESPONSIVE */
@media (max-width:1024px){
.invoice-box{padding:30px;}
.details{flex-direction:column;}
.header{flex-direction:column;}
.company-details{text-align:left;}
.navbar{flex-direction:column;align-items:flex-start;}
.nav-links{gap:15px;}
.nav-icons{gap:10px;}
table, th, td{font-size:14px;}
}

@media (max-width:768px){
.invoice-box{padding:20px;margin:20px 10px;}
table, th, td{font-size:13px;padding:8px;}
.nav-links{flex-direction:column;gap:10px;margin-top:10px;}
.nav-icons{flex-direction:row;flex-wrap:wrap;margin-top:10px;}
}

@media (max-width:480px){
.invoice-box{padding:15px;margin:10px;}
button{width:100%;}
.header{justify-content:flex-start;}
.company-details{text-align:left;margin-top:10px;}
.details{flex-direction:column;}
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
<!-- INVOICE CONTENT -->
<div class="invoice-box">

<div class="print-btn">
<button onclick="window.print()">🖨 Print Invoice</button>
</div>

<div class="header">
<div class="logo-box"><?= $company ?></div>
<div class="company-details">
<?= $address ?><br>
<?= $phone ?><br>
<?= $email ?>
</div>
</div>

<div class="invoice-title">Invoice</div>

<div class="details">
<div>
<strong>Order ID:</strong> #<?= $id ?><br>
<strong>Order Date:</strong> <?= $date ?><br>
<strong>Payment:</strong> <?= $order['payment_method'] ?><br>
<strong>Status:</strong> <?= $order['payment_status'] ?>
</div>

<div>
<strong>Bill To:</strong><br>
Customer ID: <?= $order['user_id'] ?><br>
Thank you for shopping with us ❤️
</div>
</div>

<table>
<tr>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
</tr>

<?php while($item = $items->fetch_assoc()){ ?>
<tr>
<td><?= $item['product_name'] ?></td>
<td>₹<?= number_format($item['price'],2) ?></td>
<td><?= $item['qty'] ?></td>
<td>₹<?= number_format($item['price'] * $item['qty'],2) ?></td>
</tr>
<?php } ?>

</table>

<div class="total">
Grand Total: ₹<?= number_format($order['total'],2) ?>
</div>

<div class="footer-text">
This is a computer generated invoice.<br>
© <?= date("Y") ?> Pink Beauty. All rights reserved.
</div>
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