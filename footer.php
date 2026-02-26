<!-- footer.php -->
<style>
.footer{background:#111;color:#fff;padding:40px 20px 20px}
.footer-container{
  display:grid;grid-template-columns:repeat(3,1fr);
  gap:30px;max-width:1100px;margin:auto
}
.footer-box h3{color:#e91e63;margin-bottom:10px}
.footer-box a{display:block;color:#ccc;margin-bottom:6px}
.footer-copy{
  text-align:center;margin-top:20px;color:#aaa;
  border-top:1px solid #333;padding-top:10px
}

/* ===== MOBILE ===== */
@media(max-width:768px){
  .footer-container{grid-template-columns:1fr;text-align:center}
}
</style>

<footer class="footer">
  <div class="footer-container">
    <div class="footer-box">
      <h3>Company</h3>
      <a href="about.php">About Us</a>
      <a href="contact.php">Contact</a>
      <a href="careers.php">Careers</a>
    </div>

    <div class="footer-box">
      <h3>Help</h3>
      <a href="faq.php">FAQ</a>
      <a href="shipping.php">Shipping</a>
      <a href="returns.php">Returns</a>
    </div>

    <div class="footer-box">
      <h3>Follow Us</h3>
      <a href="#">Facebook</a>
      <a href="#">Instagram</a>
      <a href="#">Twitter</a>
    </div>
  </div>

  <div class="footer-copy">
    © <?= date("Y") ?> MyFashion. All Rights Reserved.
  </div>
</footer>
