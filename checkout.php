<?php
session_start();
$conn = new mysqli("localhost","root","","pink_beauty");
if($conn->connect_error){ die("DB Error"); }

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if(empty($cart)){
    echo "<h2 style='text-align:center'>Cart empty 😢</h2>";
    exit;
}

/* ===== PLACE ORDER ===== */
if(isset($_POST['place_order'])){

    // simple order save table
    $conn->query("CREATE TABLE IF NOT EXISTS orders(
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        phone VARCHAR(50),
        address TEXT,
        total INT
    )");

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // calculate total
    $total = 0;
    foreach($cart as $pid=>$qty){
        $p = $conn->query("SELECT sale_price,price FROM products WHERE id=$pid")->fetch_assoc();
        $price = $p['sale_price'] ?: $p['price'];
        $total += $price * $qty;
    }

    $conn->query("INSERT INTO orders(name,phone,address,total)
        VALUES('$name','$phone','$address',$total)");

    // clear cart
    $_SESSION['cart'] = [];

    echo "<h2 style='text-align:center;color:green;margin-top:40px'>
    ✅ Order Placed Successfully!
    </h2>";
    echo "<p style='text-align:center'>
    <a href='home.php'>Go Home</a>
    </p>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<style>
body{font-family:Arial}
.box{
max-width:500px;margin:50px auto;
border:1px solid #eee;
padding:25px;border-radius:8px;
}
input,textarea{
width:100%;
padding:10px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:6px;
}
button{
background:#e91e63;
color:white;
border:none;
padding:12px;
width:100%;
border-radius:6px;
cursor:pointer;
font-size:16px;
}
</style>
</head>

<body>

<div class="box">
<h2>Checkout</h2>

<form method="post">
<input name="name" placeholder="Full Name" required>
<input name="phone" placeholder="Phone Number" required>
<textarea name="address" placeholder="Full Address" required></textarea>

<button name="place_order">Place Order</button>
</form>

</div>

</body>
</html>
