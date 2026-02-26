<?php
session_start();

/* ===== DB CONNECT ===== */
$conn = new mysqli("localhost","root","","pink_beauty");
if($conn->connect_error){ die("DB Connection Failed"); }

/* ===== AUTO CREATE TABLE ===== */ 
$conn->query("CREATE TABLE IF NOT EXISTS addresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    pincode VARCHAR(10),
    city VARCHAR(50),
    state VARCHAR(50),
    house VARCHAR(150),
    area VARCHAR(150),
    landmark VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

/* ===== LOGIN CHECK ===== */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if(!isset($_SESSION['wishlist'])) $_SESSION['wishlist'] = [];

$wishCount = count($_SESSION['wishlist']);
$cartCount = array_sum($_SESSION['cart']);

$user_id = $_SESSION['user_id'];

/* ===== SAVE ADDRESS ===== */
if(isset($_POST['save_address'])){

    $full = htmlspecialchars($_POST['full_name']);
    $phone = htmlspecialchars($_POST['phone']);
    $pin   = htmlspecialchars($_POST['pincode']);
    $city  = htmlspecialchars($_POST['city']);
    $state = htmlspecialchars($_POST['state']);
    $house = htmlspecialchars($_POST['house']);
    $area  = htmlspecialchars($_POST['area']);
    $land  = htmlspecialchars($_POST['landmark']);

    $conn->query("DELETE FROM addresses WHERE user_id=$user_id");

    $stmt = $conn->prepare("INSERT INTO addresses 
        (user_id, full_name, phone, pincode, city, state, house, area, landmark) 
        VALUES (?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param("issssssss",$user_id,$full,$phone,$pin,$city,$state,$house,$area,$land);
    $stmt->execute();

    $_SESSION['selected_address'] = [
        "full_name"=>$full,
        "phone"=>$phone,
        "pincode"=>$pin,
        "city"=>$city,
        "state"=>$state,
        "house"=>$house,
        "area"=>$area,
        "landmark"=>$land
    ];

    header("Location: order-summary.php");
    exit;
}

/* ===== FETCH SAVED ADDRESS ===== */
$res = $conn->query("SELECT * FROM addresses WHERE user_id=$user_id");
$saved = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Delivery Address | Pink Beauty</title>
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
.search-form input{border:0;padding:1px 8px;width:180px;outline:none}
.search-form button{border:0;background:#e91e63;color:#fff;padding:6px 12px;cursor:pointer}
.nav-icons{display:flex;gap:15px;font-size:20px;align-items:center;flex-wrap:wrap}
.heart-badge{position:relative}
.badge{position:absolute;top:-8px;right:-10px;background:#e91e63;color:#fff;font-size:11px;padding:2px 6px;border-radius:50%}
.username{font-size:14px}
.myorders-btn{background:#e91e63;color:#fff;padding:6px 12px;border-radius:6px;font-size:14px;margin-left:10px}

/* ===== PAGE ===== */
body{background:#f9f9f9}
.container{max-width:700px;margin:50px auto;background:#fff;padding:30px;border-radius:10px}
input{width:100%;padding:8px;margin-top:5px;margin-bottom:15px}
button{background:#e91e63;color:#fff;padding:10px 20px;border:none;border-radius:6px;cursor:pointer}
.saved-box{background:#f5f5f5;padding:20px;border-radius:8px;margin-bottom:20px}
.edit-btn{background:#333;margin-left:10px}
h2{margin-bottom:20px}

/* ===== FOOTER ===== */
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

<!-- ===== PERFUME STYLE NAVBAR ===== -->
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


<div class="container">
<h2>Delivery Address</h2>

<?php if($saved): ?>
<div class="saved-box">
<p><strong><?= $saved['full_name'] ?> · <?= $saved['phone'] ?></strong></p>
<p><?= $saved['house'] ?>, <?= $saved['area'] ?></p>
<p><?= $saved['city'] ?>, <?= $saved['state'] ?> - <?= $saved['pincode'] ?></p>
<?php if($saved['landmark']): ?>
<p>Landmark: <?= $saved['landmark'] ?></p>
<?php endif; ?>

<br>

<a href="order-summary.php">
<button>Continue to Checkout</button>
</a>

<button class="edit-btn" onclick="document.getElementById('formBox').style.display='block'">
Edit Address
</button>
</div>
<?php endif; ?>

<div id="formBox" style="<?= $saved ? 'display:none;' : '' ?>">
<form method="post">
<input type="text" name="full_name" placeholder="Full Name" required>
<input type="text" name="phone" placeholder="Mobile Number" required>
<input type="text" name="pincode" placeholder="Pincode" required>
<input type="text" name="city" placeholder="City" required>
<input type="text" name="state" placeholder="State" required>
<input type="text" name="house" placeholder="House / Building" required>
<input type="text" name="area" placeholder="Area / Street" required>
<input type="text" name="landmark" placeholder="Landmark (optional)">
<button name="save_address">Save & Continue</button>
</form>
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

<script>
function toggleMenu(){
document.getElementById("navLinks").classList.toggle("active");
document.getElementById("menuIcon").classList.toggle("fa-bars");
document.getElementById("menuIcon").classList.toggle("fa-xmark");
}
</script>

</body>
</html>