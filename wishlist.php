<?php
session_start();

/* ===== DB CONNECT ===== */
$conn = new mysqli("localhost","root","","pink_beauty");
if($conn->connect_error) die("DB Error");

/* ===== WISHLIST INIT ===== */
if(!isset($_SESSION['wishlist'])){
    $_SESSION['wishlist'] = [];
}

/* ===== CART INIT ===== */
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

/* ===== REMOVE ITEM ===== */
if(isset($_GET['remove'])){
    $id = (int)$_GET['remove'];
    $_SESSION['wishlist'] = array_diff($_SESSION['wishlist'], [$id]);
    header("Location: wishlist.php");
    exit();
}

$wishCount = count($_SESSION['wishlist']);
$cartCount = array_sum($_SESSION['cart']);

/* ===== FETCH PRODUCTS ===== */
$products = [];
if($wishCount > 0){
    $ids = implode(",", $_SESSION['wishlist']);
    $res = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    while($row = $res->fetch_assoc()){
        $products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Wishlist | Pink Beauty</title>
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
.page{max-width:1200px;margin:50px auto;padding:0 20px}
.page h1{text-align:center;margin-bottom:30px;color:#e91e63}

/* GRID */
.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:25px}

.card{
border:1px solid #eee;
border-radius:8px;
overflow:hidden;
background:#fff;
position:relative;
transition:.3s;
cursor:pointer;
}
.card:hover{
transform:translateY(-6px);
box-shadow:0 10px 25px rgba(0,0,0,0.08)
}

.card img{
width:100%;
height:280px;
object-fit:cover;
}

.remove-btn{
position:absolute;
top:10px;
right:10px;
background:#e91e63;
color:#fff;
padding:6px 10px;
border-radius:4px;
font-size:13px;
z-index:2;
}

.info{
padding:15px;
text-align:center;
}

.sale{
color:#e91e63;
font-weight:bold;
}

.old{
text-decoration:line-through;
color:#999;
font-size:14px;
}

/* RESPONSIVE */
@media(max-width:768px){
.grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:576px){
.grid{grid-template-columns:1fr}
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

<!-- PAGE -->
<div class="page">

<h1>Your Wishlist ❤️</h1>

<?php if($wishCount == 0){ ?>
<h2 style="text-align:center">Wishlist Empty</h2>
<?php } else { ?>

<div class="grid">

<?php foreach($products as $p){ ?>
<div class="card">

<a href="?remove=<?= $p['id'] ?>" class="remove-btn"
onclick="event.stopPropagation();">
Remove
</a>

<a href="product.php?id=<?= $p['id'] ?>">
<img src="<?= $p['image'] ?>" alt="<?= $p['name'] ?>">
<div class="info">
<h3><?= $p['name'] ?></h3>

<?php if($p['sale_price']){ ?>
<div>
<span class="old">₹<?= $p['price'] ?></span>
<span class="sale">₹<?= $p['sale_price'] ?></span>
</div>
<?php } else { ?>
<div class="sale">₹<?= $p['price'] ?></div>
<?php } ?>

</div>
</a>

</div>
<?php } ?>

</div>
<?php } ?>

</div>

</body>
</html>