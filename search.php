<?php
session_start();

/* ===== DATABASE SETUP ===== */
$conn = new mysqli("localhost","root","");

// Check connection
if($conn->connect_error){
    die("Database connection failed: " . $conn->connect_error);
}

// Create database if not exists
$conn->query("CREATE DATABASE IF NOT EXISTS pink_beauty");
$conn->select_db("pink_beauty");

// Create products table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS products(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200),
    price INT,
    sale_price INT,
    category VARCHAR(50),
    image VARCHAR(255)
)");

// Insert sample products if table empty
$resCheck = $conn->query("SELECT COUNT(*) as cnt FROM products");
$countRow = $resCheck->fetch_assoc();
if($countRow['cnt'] == 0){
    $conn->query("INSERT INTO products (name, price, sale_price, category, image) VALUES
    ('Lipstick Red', 500, 450, 'makeup', 'assets/lipstick.jpg'),
    ('Face Wash', 300, 250, 'skincare', 'assets/facewash.jpg'),
    ('Perfume Rose', 1200, 1000, 'perfume', 'assets/perfume.jpg'),
    ('Shampoo', 400, 350, 'haircare', 'assets/shampoo.jpg')
    ");
}

/* ===== WISHLIST COUNT ===== */
$wishCount = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;

/* ===== SEARCH QUERY ===== */
$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$results = [];

if($query != ''){
    $safeQuery = $conn->real_escape_string($query);
    $sql = "SELECT * FROM products WHERE name LIKE '%$safeQuery%' ORDER BY id DESC";
    $res = $conn->query($sql);
    if($res && $res->num_rows > 0){
        while($row = $res->fetch_assoc()){
            $results[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Search Results | Pink Beauty</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body{font-family:Arial;margin:0;padding:0;}
.navbar{display:flex;justify-content:space-between;align-items:center;padding:15px 20px;border-bottom:1px solid #eee;background:#fff}
.nav-left a.logo{font-size:22px;color:#e91e63;font-weight:bold;text-decoration:none;}
.nav-links{list-style:none;display:flex;gap:25px;margin:0;padding:0}
.nav-links li a{text-decoration:none;color:#333;}
.nav-links li a:hover{color:#e91e63;}
.nav-icons{display:flex;gap:15px;align-items:center;}
.search-form{display:flex;border:1px solid #ddd;border-radius:25px;overflow:hidden;}
.search-form input{border:0;padding:8px 12px;outline:none;}
.search-form button{border:0;background:#e91e63;color:#fff;padding:8px 14px;cursor:pointer;}
.heart-badge{position:relative;}
.badge{position:absolute;top:-8px;right:-10px;background:#e91e63;color:#fff;font-size:11px;padding:2px 6px;border-radius:50%;}
.product-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;padding:20px;}
.product-card{border:1px solid #eee;border-radius:8px;overflow:hidden;background:#fff;text-align:center;padding:10px;text-decoration:none;color:#333;transition:.3s;}
.product-card:hover{transform:translateY(-5px);box-shadow:0 8px 20px rgba(0,0,0,0.08);}
.product-card img{width:100%;height:220px;object-fit:cover;border-radius:6px;}
.sale-price{color:#e91e63;font-weight:bold;font-size:18px;}
.original-price{text-decoration:line-through;color:#999;margin-left:10px;}
@media(max-width:768px){.product-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:480px){.product-grid{grid-template-columns:1fr;}}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-left">
    <a href="home.php" class="logo">Pink Beauty Store</a>
  </div>

  <ul class="nav-links">
    <li><a href="home.php">New In</a></li>
    <li><a href="skincare.php">Skin Care</a></li>
    <li><a href="haircare.php">Hair Care</a></li>
    <li><a href="perfume.php">Perfume</a></li>
    <li><a href="makeup.php">Makeup</a></li>
  </ul>

  <div class="nav-icons">
    <form action="search.php" method="get" class="search-form">
      <input type="text" name="q" placeholder="Search products..." value="<?= htmlspecialchars($query) ?>" required>
      <button type="submit"><i class="fa fa-search"></i></button>
    </form>
    <a href="wishlist.php" class="heart-badge">
      <i class="fa-regular fa-heart"></i>
      <?php if($wishCount>0){ ?><span class="badge"><?= $wishCount ?></span><?php } ?>
    </a>
  </div>
</nav>

<!-- SEARCH RESULTS -->
<h2 style="padding:20px;">Search results for: "<span style="color:hotpink"><?= htmlspecialchars($query) ?></span>"</h2>

<div class="product-grid">
<?php if(!empty($results)): ?>
    <?php foreach($results as $p): ?>
        <a href="#" class="product-card">
            <img src="<?= $p['image'] ?>" alt="<?= $p['name'] ?>">
            <h4><?= $p['name'] ?></h4>
            <div>
                <span class="sale-price">₹<?= $p['sale_price'] ?></span>
                <span class="original-price">₹<?= $p['price'] ?></span>
            </div>
        </a>
    <?php endforeach; ?>
<?php else: ?>
    <p style="padding:20px;">No products found 😢</p>
<?php endif; ?>
</div>

</body>
</html>
