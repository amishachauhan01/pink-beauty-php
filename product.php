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

/* ===== GET PRODUCT ID SAFE ===== */
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id <= 0) die("Invalid product");

/* ===== FETCH PRODUCT ===== */
$res = $conn->query("SELECT * FROM products WHERE id=$id");
if(!$res || $res->num_rows == 0) die("Product not found");
$product = $res->fetch_assoc();

/* ===== ADD TO CART ===== */
if(isset($_POST['add_cart'])){
    $qty = isset($_POST['qty']) ? max(1,(int)$_POST['qty']) : 1;
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;

    header("Location: product.php?id=".$id);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?= $product['name'] ?> | Pink Beauty</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{font-family:Arial;margin:0;background:#fafafa}

/* NAVBAR */
.navbar{
display:flex;justify-content:space-between;align-items:center;
padding:15px 20px;border-bottom:1px solid #eee;background:#fff;position:relative
}
.nav-left{display:flex;align-items:center;gap:15px}
.logo{font-size:22px;color:#e91e63;font-weight:bold;text-decoration:none}
.menu-btn{font-size:22px;cursor:pointer;display:none}
.nav-links{list-style:none;display:flex;gap:25px;margin:0;padding:0}
.nav-links a{text-decoration:none;color:#333}
.nav-links a:hover{color:#e91e63}

.search-form{display:flex;border:1px solid #ddd;border-radius:25px;overflow:hidden;margin-right:10px}
.search-form input{border:0;padding:6px 12px;width:160px;outline:none}
.search-form button{border:0;background:#e91e63;color:#fff;padding:6px 12px;cursor:pointer}

.nav-icons{display:flex;gap:15px;font-size:20px;align-items:center}
.heart-badge{position:relative}
.badge{
position:absolute;top:-8px;right:-10px;background:#e91e63;
color:#fff;font-size:11px;padding:2px 6px;border-radius:50%
}
.username{font-size:14px}
.myorders-btn{
background:#e91e63;color:#fff;padding:6px 12px;
border-radius:6px;font-size:14px;margin-left:8px;text-decoration:none;
}

/* PRODUCT DETAIL */
.product-detail{
max-width:950px;margin:40px auto;display:flex;gap:30px;
background:#fff;padding:25px;border-radius:12px;
box-shadow:0 4px 12px rgba(0,0,0,.06)
}
.product-detail img{
width:420px;height:420px;object-fit:cover;border-radius:10px;
}
.product-info{flex:1}
.product-info h2{color:#e91e63;margin-bottom:12px;}
.price{font-size:20px;margin-bottom:10px;}
.old{text-decoration:line-through;color:#888;margin-right:8px;}
.desc{margin:15px 0;color:#555;line-height:1.5;}
.qty-box{margin:15px 0}
.qty-box input{
width:80px;padding:8px;text-align:center;
border:1px solid #ccc;border-radius:6px;
}
.add-btn{
background:#e91e63;color:#fff;padding:12px 25px;
border:none;border-radius:8px;cursor:pointer;font-size:16px;
}
.add-btn:hover{opacity:.9}

/* FOOTER */
.footer{
background:#111;color:#fff;
padding:40px 20px;margin-top:40px;
}
.footer-container{
display:grid;grid-template-columns:repeat(4,1fr);
gap:30px;max-width:1100px;margin:auto;
}
.footer-box h3{
color:#e91e63;margin-bottom:10px;font-size:18px;
}
.footer-box a{
display:block;color:#ccc;margin-bottom:6px;transition:.3s;
text-decoration:none;
}
.footer-box a:hover{color:#e91e63}
.footer-contact p{
color:#ccc;font-size:14px;margin-bottom:6px;
}
.footer-copy{
text-align:center;margin-top:20px;color:#aaa;
border-top:1px solid #333;padding-top:10px;font-size:14px;
}

/* RESPONSIVE */
@media(max-width:900px){
.menu-btn{display:block}
.nav-links{
position:absolute;top:100%;left:0;width:100%;
background:#fff;flex-direction:column;padding:20px;display:none
}
.nav-links.active{display:flex}
.product-detail{flex-direction:column;align-items:center}
.product-detail img{width:100%;height:300px}
.footer-container{grid-template-columns:1fr;}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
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
</div>

<!-- PRODUCT DETAIL -->
<div class="product-detail">
<img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
<div class="product-info">
<h2><?= $product['name'] ?></h2>

<div class="price">
<?php if($product['sale_price']){ ?>
<span class="old">₹<?= $product['price'] ?></span>
₹<?= $product['sale_price'] ?>
<?php } else { ?>
₹<?= $product['price'] ?>
<?php } ?>
</div>

<p><strong>Category:</strong> <?= ucfirst($product['category']) ?></p>

<?php if(!empty($product['description'])){ ?>
<div class="desc"><?= $product['description'] ?></div>
<?php } ?>

<form method="post">
<div class="qty-box">
<label>Quantity:</label><br>
<input type="number" name="qty" value="1" min="1">
</div>

<button type="submit" name="add_cart" class="add-btn">
<i class="fa fa-cart-plus"></i> Add to Cart
</button>
</form>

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

<script>
function toggleMenu(){
document.getElementById("navLinks").classList.toggle("active");
document.getElementById("menuIcon").classList.toggle("fa-bars");
document.getElementById("menuIcon").classList.toggle("fa-xmark");
}
</script>

</body>
</html>