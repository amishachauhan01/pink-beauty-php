<?php
session_start();

$conn = new mysqli("localhost","root","","pink_beauty");
if($conn->connect_error) die("DB Error");

/* CREATE TABLES */
$conn->query("CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(20),
    payment_status VARCHAR(20),
    order_status VARCHAR(20) DEFAULT 'PLACED',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255),
    price DECIMAL(10,2),
    qty INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(empty($_SESSION['cart'])){
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'];
$user_id = $_SESSION['user_id'];
$total = 0;
$productsData = [];

foreach($cart as $pid => $qty){
    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param("i",$pid);
    $stmt->execute();
    $res = $stmt->get_result();
    if($res->num_rows==0) continue;

    $row = $res->fetch_assoc();
    $price = $row['sale_price'] > 0 ? $row['sale_price'] : $row['price'];
    $final = $price * $qty;
    $total += $final;

    $productsData[] = [
        "id"=>$pid,
        "name"=>$row['name'],
        "price"=>$price,
        "qty"=>$qty,
        "final"=>$final
    ];
}

/* HANDLE PAYMENT */
if(isset($_POST['pay_now'])){

    if(empty($_POST['method'])){
        die("Please select payment method");
    }

    $method = strtoupper($_POST['method']);
    $status = ($method=="COD") ? "PENDING" : "PAID";

    // Validation
    if($method=="CARD"){
        if(empty($_POST['card_number']) || empty($_POST['card_name']) || empty($_POST['card_exp']) || empty($_POST['card_cvv'])){
            die("Please fill all card details");
        }
    }

    if($method=="UPI"){
        if(empty($_POST['upi_id'])){
            die("Please enter UPI ID");
        }
    }

    $stmt = $conn->prepare("INSERT INTO orders(user_id,total,payment_method,payment_status)
    VALUES(?,?,?,?)");
    $stmt->bind_param("idss",$user_id,$total,$method,$status);
    $stmt->execute();

    $order_id = $stmt->insert_id;

    foreach($productsData as $p){
        $stmt2 = $conn->prepare("INSERT INTO order_items(order_id,product_id,product_name,price,qty)
        VALUES(?,?,?,?,?)");
        $stmt2->bind_param("iisdi",$order_id,$p['id'],$p['name'],$p['price'],$p['qty']);
        $stmt2->execute();
    }

    $_SESSION['cart'] = [];
    header("Location: payment-success.php?id=".$order_id);
    exit;
}

$wishCount = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;
$cartCount = array_sum($cart);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Secure Payment | Pink Beauty</title>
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

.nav-left{display:flex;align-items:center;gap:15px;}
.logo{font-size:22px;font-weight:bold;color:#e91e63;}
.menu-btn{font-size:22px;cursor:pointer;display:none;}

.nav-links{list-style:none;display:flex;gap:25px;flex-wrap:wrap;}
.nav-links a:hover{color:#e91e63;}

.search-form{display:flex;border:1px solid #ddd;border-radius:25px;overflow:hidden;margin-right:10px;}
.search-form input{border:0;padding:6px 12px;width:180px;outline:none;}
.search-form button{border:0;background:#e91e63;color:#fff;padding:6px 12px;cursor:pointer;}

.nav-icons{display:flex;gap:15px;font-size:20px;align-items:center;flex-wrap:wrap;}
.heart-badge{position:relative}
.badge{position:absolute;top:-8px;right:-10px;background:#e91e63;color:#fff;font-size:11px;padding:2px 6px;border-radius:50%;}

@media(max-width:900px){
.menu-btn{display:block;}
.nav-links{
position:absolute;top:100%;left:0;width:100%;
background:#fff;flex-direction:column;padding:20px;
display:none;border-top:1px solid #eee;}
.nav-links.active{display:flex;}
}

body{background:#f8f8f8}
.container{max-width:1100px;margin:50px auto;padding:0 20px}
.header{background:linear-gradient(135deg,#e91e63,#ad1457);color:#fff;padding:25px;border-radius:12px;text-align:center}
.grid{display:grid;grid-template-columns:1.2fr .8fr;gap:30px;margin-top:30px}
.card{background:#fff;padding:25px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,.08)}
.method{padding:15px;border:1px solid #ddd;border-radius:8px;margin-bottom:10px;cursor:pointer}
.method:hover{border-color:#e91e63}
.active{border:2px solid #e91e63;background:#fde4ef}
input{width:100%;padding:12px;margin-bottom:10px;border-radius:8px;border:1px solid #ccc}
button{width:100%;padding:14px;background:#e91e63;color:#fff;border:none;border-radius:8px;font-size:16px;cursor:pointer}
.summary-item{display:flex;justify-content:space-between;margin-bottom:10px}
.total{font-size:20px;font-weight:bold;color:#e91e63}

/* FOOTER */
.footer{background:#111;color:#fff;padding:40px 20px;margin-top:40px;}
.footer-container{display:grid;grid-template-columns:repeat(4,1fr);gap:30px;max-width:1100px;margin:auto;}
.footer-box h3{color:#e91e63;margin-bottom:10px;font-size:18px;}
.footer-box a{display:block;color:#ccc;margin-bottom:6px;transition:.3s;}
.footer-box a:hover{color:#e91e63}
.footer-contact p{color:#ccc;font-size:14px;margin-bottom:6px;}
.footer-copy{text-align:center;margin-top:20px;color:#aaa;border-top:1px solid #333;padding-top:10px;font-size:14px;}
</style>

<script>
function selectMethod(m){

document.getElementById("method").value=m.toUpperCase();

document.querySelectorAll(".method").forEach(el=>el.classList.remove("active"));
document.getElementById(m).classList.add("active");

document.getElementById("cardBox").style.display=m=="card"?"block":"none";
document.getElementById("upiBox").style.display=m=="upi"?"block":"none";
document.getElementById("codBox").style.display=m=="cod"?"block":"none";

// remove required
document.querySelectorAll("#cardBox input").forEach(i=>i.removeAttribute("required"));
document.querySelector("#upiBox input")?.removeAttribute("required");

// add required dynamically
if(m=="card"){
document.querySelectorAll("#cardBox input").forEach(i=>i.setAttribute("required","true"));
}
if(m=="upi"){
document.querySelector("#upiBox input").setAttribute("required","true");
}
}

window.onload=function(){selectMethod("card")}

function toggleMenu(){
document.getElementById("navLinks").classList.toggle("active");
}
</script>
</head>

<body>
    <!-- NAVBAR -->
<nav class="navbar">
<div class="nav-left">
<div class="menu-btn" onclick="toggleMenu()">
<i class="fa-solid fa-bars"></i>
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


<!-- PAGE CONTENT -->
<div class="container">

<div class="header">
<h1>Secure Payment 💄</h1>
<p>Choose your payment method</p>
</div>

<div class="grid">

<!-- LEFT -->
<div class="card">
<h3>Payment Options</h3>

<div id="card" class="method" onclick="selectMethod('card')"><strong>Card</strong></div>
<div id="upi" class="method" onclick="selectMethod('upi')"><strong>UPI</strong></div>
<div id="cod" class="method" onclick="selectMethod('cod')"><strong>Cash on Delivery</strong></div>

<form method="POST">
<input type="hidden" name="method" id="method">

<div id="cardBox">
<input type="text" name="card_number" placeholder="Card Number">
<input type="text" name="card_name" placeholder="Card Holder Name">
<input type="text" name="card_exp" placeholder="MM/YY">
<input type="text" name="card_cvv" placeholder="CVV">
</div>

<div id="upiBox" style="display:none;">
<input type="text" name="upi_id" placeholder="Enter UPI ID (example: amisha@okaxis)">
</div>

<div id="codBox" style="display:none;background:#fde4ef;padding:10px;border-radius:8px;margin-bottom:10px;">
Pay cash when order arrives.
</div>

<button type="submit" name="pay_now">
Pay ₹<?= number_format($total,2) ?>
</button>
</form>
</div>


<!-- RIGHT -->
<div class="card">
<h3>Order Summary</h3>

<?php foreach($productsData as $p){ ?>
<div class="summary-item">
<span><?= $p['name'] ?> (x<?= $p['qty'] ?>)</span>
<span>₹<?= number_format($p['final'],2) ?></span>
</div>
<?php } ?>

<hr>
<div class="total">Total: ₹<?= number_format($total,2) ?></div>

</div>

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