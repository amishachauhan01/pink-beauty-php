<?php
session_start();

/* ===== DB CONNECT ===== */
$conn = new mysqli("localhost","root","","pink_beauty");
if($conn->connect_error){ die("DB Error"); }

/* ===== LOGIN CHECK ===== */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

/* ===== SESSION SAFE ===== */
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if(!isset($_SESSION['wishlist'])) $_SESSION['wishlist'] = [];

$cart = $_SESSION['cart'];
$wishCount = count($_SESSION['wishlist']);
$cartCount = array_sum($cart);

/* ===== REMOVE ITEM ===== */
if(isset($_GET['remove'])){
    $pid = (int)$_GET['remove'];
    if(isset($_SESSION['cart'][$pid])){
        unset($_SESSION['cart'][$pid]);
    }
    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Cart | Pink Beauty</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
a{text-decoration:none;color:inherit}

/* ===== PERFUME PAGE NAVBAR STYLE ===== */
.navbar{display:flex;justify-content:space-between;align-items:center;padding:15px 20px;border-bottom:1px solid #eee;background:#fff;flex-wrap:wrap;position:relative}
.nav-left{display:flex;align-items:center;gap:15px}
.logo{font-size:22px;font-weight:bold;color:#e91e63}
.menu-btn{font-size:22px;cursor:pointer;display:none}
.nav-links{list-style:none;display:flex;gap:25px;flex-wrap:wrap}
.nav-links a:hover{color:#e91e63}
.search-form{display:flex;border:1px solid #ddd;border-radius:25px;overflow:hidden;margin-right:10px}
.search-form input{border:0;padding:6px 12px;width:180px;outline:none}
.search-form button{border:0;background:#e91e63;color:#fff;padding:6px 12px;cursor:pointer}
.nav-icons{display:flex;gap:15px;font-size:20px;align-items:center;flex-wrap:wrap}
.heart-badge{position:relative}
.badge{position:absolute;top:-8px;right:-10px;background:#e91e63;color:#fff;font-size:11px;padding:2px 6px;border-radius:50%}
.username{font-size:14px}
.myorders-btn{background:#e91e63;color:#fff;padding:6px 12px;border-radius:6px;font-size:14px;margin-left:10px}

/* ===== CART STYLE (UNCHANGED) ===== */
body{background:#f9f9f9}
.cart-container{max-width:1100px;margin:40px auto;display:flex;gap:30px}
.cart-left{flex:2;background:#fff;padding:20px;border-radius:10px}
.cart-right{flex:1;background:#fff;padding:20px;border-radius:10px;height:fit-content}
.cart-table{width:100%;border-collapse:collapse}
.cart-table th,.cart-table td{padding:12px;border-bottom:1px solid #eee;text-align:center}
.cart-table img{width:80px;height:80px;object-fit:cover;border-radius:6px}
.remove-btn{background:#e91e63;color:#fff;padding:6px 12px;border-radius:6px;text-decoration:none}
.summary-row{display:flex;justify-content:space-between;margin:10px 0}
.total{font-weight:bold;font-size:18px}
.checkout-btn{width:100%;background:#e91e63;color:#fff;padding:12px;border:none;border-radius:8px;cursor:pointer;margin-top:20px;font-size:16px;}
.empty{text-align:center;font-size:18px;margin:40px}

/* ===== FOOTER SAME ===== */
.footer{background:#111;color:#fff;padding:40px 20px;margin-top:40px;}
.footer-container{display:grid;grid-template-columns:repeat(4,1fr);gap:30px;max-width:1100px;margin:auto;}
.footer-box h3{color:#e91e63;margin-bottom:10px;font-size:18px;}
.footer-box a{display:block;color:#ccc;margin-bottom:6px;transition:.3s;}
.footer-box a:hover{color:#e91e63}
.footer-contact p{color:#ccc;font-size:14px;margin-bottom:6px;}
.footer-copy{text-align:center;margin-top:20px;color:#aaa;border-top:1px solid #333;padding-top:10px;font-size:14px;}
</style>
</head>

<body>

<!-- ===== PERFUME PAGE STYLE NAVBAR ===== -->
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


<h2 style="text-align:center;margin-top:30px;">Shopping Bag</h2>

<?php if(empty($cart)): ?>
<div class="empty">Your cart is empty 🛒</div>
<?php else: ?>

<div class="cart-container">

<div class="cart-left">
<table class="cart-table">
<tr>
<th>Product</th>
<th>Name</th>
<th>Price</th>
<th>Qty</th>
<th>Subtotal</th>
<th>Action</th>
</tr>

<?php
$total = 0;
foreach($cart as $pid => $qty):
$pid = (int)$pid;
$res = $conn->query("SELECT * FROM products WHERE id=$pid");
if(!$res || $res->num_rows==0) continue;
$p = $res->fetch_assoc();
$price = $p['sale_price'] ?: $p['price'];
$sub = $price * $qty;
$total += $sub;
?>

<tr>
<td><img src="<?= $p['image'] ?>"></td>
<td><?= htmlspecialchars($p['name']) ?></td>
<td>₹<?= $price ?></td>
<td><?= $qty ?></td>
<td>₹<?= $sub ?></td>
<td><a href="cart.php?remove=<?= $pid ?>" class="remove-btn">Remove</a></td>
</tr>

<?php endforeach; ?>
</table>
</div>

<div class="cart-right">
<h3>Order Summary</h3>
<div class="summary-row">
<span>Subtotal</span>
<span>₹<?= $total ?></span>
</div>
<div class="summary-row">
<span>Shipping</span>
<span>Free</span>
</div>
<hr>
<div class="summary-row total">
<span>Total</span>
<span>₹<?= $total ?></span>
</div>

<a href="address.php">
<button class="checkout-btn">SELECT ADDRESS</button>
</a>
</div>

</div>
<?php endif; ?>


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
<a href="#">Facebook</a>
<a href="#">Instagram</a>
<a href="#">Twitter</a>
</div>
</div>

<div class="footer-copy">
© <?=date("Y")?> Pink Beauty. All Rights Reserved.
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