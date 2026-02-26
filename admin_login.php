<?php
session_start();

$msg = "";

/* ===== SIMPLE ADMIN CREDENTIAL ===== */
/* change as you like */
$admin_email = "admin@pink.com";
$admin_pass  = "12345";

if(isset($_POST['login'])){
    if($_POST['email'] == $admin_email && $_POST['password'] == $admin_pass){
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $msg = "Invalid admin login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{
font-family:Arial;
background:#f5f5f5;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}
.box{
background:#fff;
padding:30px;
width:350px;
border-radius:8px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}
input{
width:100%;
padding:12px;
margin:10px 0;
}
button{
width:100%;
padding:12px;
background:#e91e63;
color:#fff;
border:0;
cursor:pointer;
}
.msg{color:red;text-align:center}
</style>
</head>

<body>

<div class="box">
<h2>Admin Login</h2>

<div class="msg"><?= $msg ?></div>

<form method="post">
<input name="email" placeholder="Admin Email" required>
<input name="password" type="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

</div>

</body>
</html>
