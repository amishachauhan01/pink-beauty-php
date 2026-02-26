<?php
session_start();

/* ===== DATABASE AUTO SETUP ===== */
$conn = new mysqli("localhost","root","");
if($conn->connect_error) die("DB Error: ".$conn->connect_error);

$conn->query("CREATE DATABASE IF NOT EXISTS pink_beauty");
$conn->select_db("pink_beauty");

/* ===== USERS TABLE ===== */
$conn->query("CREATE TABLE IF NOT EXISTS users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$msg = "";

/* ===== SIGNUP ===== */
if(isset($_POST['signup'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT id FROM users WHERE email='$email'");

    if($check->num_rows > 0){
        $msg = "Email already registered";
    } else {
        $conn->query("INSERT INTO users(name,email,password)
                      VALUES('$name','$email','$pass')");
        $msg = "Signup successful — please login";
    }
}

/* ===== LOGIN ===== */
if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($res->num_rows == 1){
        $user = $res->fetch_assoc();

        if(password_verify($password,$user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: home.php");
            exit;
        } else {
            $msg = "Wrong password";
        }
    } else {
        $msg = "User not found";
    }
}

$wishCount = count($_SESSION['wishlist'] ?? []);
$cartCount = array_sum($_SESSION['cart'] ?? []);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login | Pink Beauty</title>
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
padding:1px 8px;
width:180px;
outline:none;
}

.search-form button{
border:0;
background:#e91e63;
color:#fff;
padding:1px 8px;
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

/* LOGIN BOX */
.login-wrapper{display:flex;justify-content:center;align-items:center;min-height:80vh;background:#fafafa}
.box{
background:#fff;
padding:30px;
width:360px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,.08);
}
h2{text-align:center;color:#e91e63}
input{width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:6px}
button{width:100%;padding:12px;background:#e91e63;color:white;border:none;border-radius:6px;cursor:pointer}
button:hover{opacity:.9}
.tabs{display:flex;gap:10px;margin-bottom:15px}
.tab{flex:1;text-align:center;padding:8px;background:#eee;cursor:pointer;border-radius:6px}
.active{background:#e91e63;color:#fff}
.msg{text-align:center;color:#e91e63;margin-bottom:10px;font-size:14px}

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

@media(max-width:768px){
.menu-btn{display:block}
.nav-links{position:absolute;top:100%;left:0;width:100%;background:#fff;flex-direction:column;padding:20px;display:none}
.nav-links.active{display:flex}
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


<!-- LOGIN CONTENT -->
<div class="login-wrapper">
<div class="box">

<h2>Account</h2>

<?php if($msg){ echo "<div class='msg'>$msg</div>"; } ?>

<div class="tabs">
<div id="t1" class="tab active" onclick="show('login')">Login</div>
<div id="t2" class="tab" onclick="show('signup')">Signup</div>
</div>

<form method="post" id="login">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

<form method="post" id="signup" style="display:none">
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="signup">Signup</button>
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

function show(tab){
document.getElementById('login').style.display = tab=='login'?'block':'none';
document.getElementById('signup').style.display = tab=='signup'?'block':'none';
document.getElementById('t1').classList.toggle('active',tab=='login');
document.getElementById('t2').classList.toggle('active',tab=='signup');
}
</script>

</body>
</html>
