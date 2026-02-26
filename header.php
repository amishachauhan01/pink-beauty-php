<!-- header.php -->
<style>
/* ===== RESET ===== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: Arial, sans-serif;
}
a {
  text-decoration: none;
  color: inherit;
}

/* ===== NAVBAR ===== */
.navbar{
  display:flex;justify-content:space-between;align-items:center;
  padding:15px 20px;border-bottom:1px solid #eee;background:#fff;
  position:relative; z-index:10;
}
.nav-left{display:flex;align-items:center;gap:15px}
.logo{font-size:22px;font-weight:bold;color:#e91e63}
.menu-btn{font-size:22px;cursor:pointer;display:none}

.nav-links{list-style:none;display:flex;gap:25px}
.nav-links li a{color:#333;font-weight:500;transition:color 0.3s ease}
.nav-links li a:hover{color:#e91e63}

/* ===== MOBILE ===== */
@media(max-width:768px){
  .menu-btn{display:block}
  .nav-links{
    position:absolute;top:100%;left:0;width:100%;
    flex-direction:column;
    background:#fff;
    padding:20px 0;
    display:none;
    border-top:1px solid #eee;
  }
  .nav-links.active{display:flex}
  .nav-links li{padding:10px 20px}
  .nav-links li a{font-size:16px}
}
</style>

<nav class="navbar">
  <div class="nav-left">
    <div class="menu-btn" onclick="toggleMenu()">
      <i class="fa-solid fa-bars" id="menuIcon"></i>
    </div>
    <a href="home.php" class="logo">Pink Beauty Store</a>
  </div>

  <ul class="nav-links" id="navLinks">
    <li><a href="home.php" onclick="closeMenu()">New In</a></li>
    <li><a href="clothing.php" onclick="closeMenu()">Clothing</a></li>
    <li><a href="dresses.php" onclick="closeMenu()">Dresses</a></li>
    <li><a href="tops.php" onclick="closeMenu()">Tops</a></li>
    <li><a href="beauty.php" onclick="closeMenu()">Beauty Products</a></li>
  </ul>
</nav>

<script>
function toggleMenu(){
  const navLinks = document.getElementById("navLinks");
  const menuIcon = document.getElementById("menuIcon");
  navLinks.classList.toggle("active");
  menuIcon.classList.toggle("fa-bars");
  menuIcon.classList.toggle("fa-xmark");
}

function closeMenu(){
  const navLinks = document.getElementById("navLinks");
  const menuIcon = document.getElementById("menuIcon");
  navLinks.classList.remove("active");
  menuIcon.classList.remove("fa-xmark");
  menuIcon.classList.add("fa-bars");
}
</script>
