<?php
session_start();

/* ===== ADMIN LOGIN CHECK ===== */
if(!isset($_SESSION['admin']) || $_SESSION['admin'] !== true){
    header("Location: admin_login.php");
    exit();
}

/* ===== ACTIVE TAB FIX ===== */
$activeTab = $_GET['tab'] ?? 'products';

/* ===== DATABASE CONNECTION ===== */
$conn = new mysqli("localhost","root","","pink_beauty");
if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

/* ================= DELETE SECTION ================= */

if(isset($_GET['delete_product'])){
    $conn->query("DELETE FROM products WHERE id=".(int)$_GET['delete_product']);
    header("Location: admin.php?tab=products");
    exit();
}

if(isset($_GET['delete_user'])){
    $conn->query("DELETE FROM users WHERE id=".(int)$_GET['delete_user']);
    header("Location: admin.php?tab=users");
    exit();
}

if(isset($_GET['delete_order'])){
    $conn->query("DELETE FROM orders WHERE id=".(int)$_GET['delete_order']);
    header("Location: admin.php?tab=orders");
    exit();
}

if(isset($_GET['delete_address'])){
    $conn->query("DELETE FROM addresses WHERE id=".(int)$_GET['delete_address']);
    header("Location: admin.php?tab=address");
    exit();
}

/* ================= ADD PRODUCT ================= */
if(isset($_POST['add'])){
    $name=$_POST['name'];
    $price=$_POST['price'];
    $sale=$_POST['sale'];
    $cat=$_POST['category'];
    $desc=$_POST['description'];

    $path="";
    if($_FILES['image']['name']!=""){
        $img=time()."_".$_FILES['image']['name'];
        $path="assets/".$img;
        move_uploaded_file($_FILES['image']['tmp_name'],$path);
    }

    $conn->query("INSERT INTO products(name,price,sale_price,category,description,image)
    VALUES('$name','$price','$sale','$cat','$desc','$path')");

    header("Location: admin.php?tab=products");
    exit();
}

/* ================= EDIT PRODUCT ================= */
$editData=null;
if(isset($_GET['edit'])){
    $id=(int)$_GET['edit'];
    $editData=$conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
    $activeTab='products';
}

/* ================= UPDATE PRODUCT ================= */
if(isset($_POST['update'])){
    $id=$_POST['id'];
    $name=$_POST['name'];
    $price=$_POST['price'];
    $sale=$_POST['sale'];
    $cat=$_POST['category'];
    $desc=$_POST['description'];

    if($_FILES['image']['name']!=""){
        $img=time()."_".$_FILES['image']['name'];
        $path="assets/".$img;
        move_uploaded_file($_FILES['image']['tmp_name'],$path);

        $conn->query("UPDATE products SET
        name='$name',
        price='$price',
        sale_price='$sale',
        category='$cat',
        description='$desc',
        image='$path'
        WHERE id=$id");
    } else {
        $conn->query("UPDATE products SET
        name='$name',
        price='$price',
        sale_price='$sale',
        category='$cat',
        description='$desc'
        WHERE id=$id");
    }

    header("Location: admin.php?tab=products");
    exit();
}

/* ================= FETCH DATA ================= */
$productResult=$conn->query("SELECT * FROM products ORDER BY id DESC");
$userResult=$conn->query("SELECT * FROM users ORDER BY id DESC");

$orderResult=$conn->query("
SELECT orders.*, users.name AS customer_name, users.email
FROM orders
LEFT JOIN users ON orders.user_id = users.id
ORDER BY orders.id DESC
");

$addressResult=$conn->query("
SELECT addresses.*, users.name AS customer_name, users.email
FROM addresses
LEFT JOIN users ON addresses.user_id = users.id
ORDER BY addresses.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
body{margin:0;font-family:Arial;background:#f4f6f9}
.wrap{display:flex}
.sidebar{width:220px;background:#111;color:#fff;padding:20px;height:100vh}
.sidebar h2{color:#e91e63}
.sidebar a{display:block;color:#fff;padding:12px;margin:8px 0;background:#222;text-decoration:none;border-radius:6px}
.sidebar a.active{background:#e91e63}
.main{flex:1;padding:30px}
table{width:100%;border-collapse:collapse;background:#fff;margin-bottom:40px}
th,td{padding:10px;border:1px solid #eee;text-align:left}
img{height:50px}
button{padding:8px 12px;background:#e91e63;color:#fff;border:0;border-radius:6px;cursor:pointer}
.topbar{display:flex;justify-content:space-between;margin-bottom:20px}
.logout{background:#333;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none}
.modalBg{position:fixed;inset:0;background:rgba(0,0,0,.6);display:none;align-items:center;justify-content:center}
.modal{background:#fff;padding:25px;border-radius:12px;width:500px}
input,select,textarea{width:100%;padding:10px;margin:8px 0}
textarea{height:80px}
</style>

<script>
function openModal(){document.getElementById("modal").style.display="flex";}
function closeModal(){document.getElementById("modal").style.display="none";}
</script>

</head>
<body>

<div class="wrap">

<div class="sidebar">
<h2>Admin</h2>
<a href="admin.php?tab=products" class="<?= $activeTab=='products'?'active':'' ?>">Products</a>
<a href="admin.php?tab=users" class="<?= $activeTab=='users'?'active':'' ?>">Users</a>
<a href="admin.php?tab=orders" class="<?= $activeTab=='orders'?'active':'' ?>">Orders</a>
<a href="admin.php?tab=address" class="<?= $activeTab=='address'?'active':'' ?>">Address</a>
<a href="admin_logout.php">Logout</a>
</div>

<div class="main">

<div class="topbar">
<h2><?= ucfirst($activeTab) ?></h2>
<?php if($activeTab=='products'){ ?>
<button onclick="openModal()">+ Add Product</button>
<?php } ?>
</div>

<?php if($activeTab=='products'){ ?>
<table>
<tr><th>ID</th><th>Image</th><th>Name</th><th>Price</th><th>Sale</th><th>Category</th><th>Action</th></tr>
<?php while($row=$productResult->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?php if($row['image']) echo "<img src='".$row['image']."'>"; ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['price'] ?></td>
<td><?= $row['sale_price'] ?></td>
<td><?= $row['category'] ?></td>
<td>
<a href="admin.php?edit=<?= $row['id'] ?>&tab=products">Edit</a>
<a href="admin.php?delete_product=<?= $row['id'] ?>&tab=products" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>
<?php } ?>

<?php if($activeTab=='users'){ ?>
<table>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Date</th><th>Action</th></tr>
<?php while($u=$userResult->fetch_assoc()){ ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= $u['name'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['created_at'] ?></td>
<td>
<a href="admin.php?delete_user=<?= $u['id'] ?>&tab=users">Delete</a>
</td>
</tr>
<?php } ?>
</table>
<?php } ?>

<?php if($activeTab=='orders'){ ?>
<table>
<tr><th>ID</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Action</th></tr>
<?php while($o=$orderResult->fetch_assoc()){ ?>
<tr>
<td><?= $o['id'] ?></td>
<td><?= $o['customer_name'] ?? '-' ?></td>
<td><?= $o['total'] ?></td>
<td><?= $o['payment_method'] ?></td>
<td><?= $o['payment_status'] ?></td>
<td><?= $o['created_at'] ?></td>
<td>
<a href="admin.php?delete_order=<?= $o['id'] ?>&tab=orders">Delete</a>
</td>
</tr>
<?php } ?>
</table>
<?php } ?>

<?php if($activeTab=='address'){ ?>
<table>
<tr><th>ID</th><th>User ID</th><th>City</th><th>Pincode</th><th>Action</th></tr>
<?php while($a=$addressResult->fetch_assoc()){ ?>
<tr>
<td><?= $a['id'] ?></td>
<td><?= $a['user_id'] ?></td>
<td><?= $a['city'] ?></td>
<td><?= $a['pincode'] ?></td>
<td>
<a href="admin.php?delete_address=<?= $a['id'] ?>&tab=address">Delete</a>
</td>
</tr>
<?php } ?>
</table>
<?php } ?>

</div>
</div>

<!-- PRODUCT MODAL -->
<div id="modal" class="modalBg" style="<?= $editData?'display:flex':'' ?>">
<div class="modal">
<h3><?= $editData ? "Edit Product" : "Add Product" ?></h3>
<form method="post" enctype="multipart/form-data">
<input name="name" placeholder="Name" value="<?= $editData['name'] ?? '' ?>" required>
<input name="price" placeholder="Price" value="<?= $editData['price'] ?? '' ?>" required>
<input name="sale" placeholder="Sale Price" value="<?= $editData['sale_price'] ?? '' ?>" required>

<select name="category" required>
<option value="">Select</option>
<?php
$cats=["haircare","skincare","makeup","perfume","home"];
foreach($cats as $c){
$sel=($editData && $editData['category']==$c)?"selected":"";
echo "<option $sel value='$c'>$c</option>";
}
?>
</select>

<textarea name="description" required><?= $editData['description'] ?? '' ?></textarea>
<input type="file" name="image">

<?php if($editData){ ?>
<input type="hidden" name="id" value="<?= $editData['id'] ?>">
<button name="update">Update</button>
<?php } else { ?>
<button name="add">Add</button>
<?php } ?>

<button type="button" onclick="closeModal()">Close</button>
</form>
</div>
</div>

</body>
</html>