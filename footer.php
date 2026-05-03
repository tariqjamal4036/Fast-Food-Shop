<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="footer-brand mb-2">🍔 <span>Fast</span>Bite</div>
        <p class="text-muted small">Fresh food made with love. Burgers, pizzas, fries and drinks — all in one place.</p>
      </div>
      <div class="col-md-4">
        <h6 class="footer-heading">Quick Links</h6>
        <a href="<?=url('index.php')?>"   class="footer-link d-block"><i class="bi bi-chevron-right"></i> Home</a>
        <a href="<?=url('menu.php')?>"    class="footer-link d-block"><i class="bi bi-chevron-right"></i> Our Menu</a>
        <a href="<?=url('contact.php')?>" class="footer-link d-block"><i class="bi bi-chevron-right"></i> Contact Us</a>
      </div>
      <div class="col-md-4">
        <h6 class="footer-heading">Find Us</h6>
        <p class="text-muted small mb-1"><i class="bi bi-geo-alt-fill text-danger me-2"></i>123 Food Street, City</p>
        <p class="text-muted small mb-1"><i class="bi bi-telephone-fill text-danger me-2"></i>+1 234 567 8900</p>
        <p class="text-muted small mb-1"><i class="bi bi-clock-fill text-danger me-2"></i>9 AM – 11 PM Daily</p>
      </div>
    </div>
    <hr style="border-color:#2a2a40;margin:24px 0 16px">
    <p class="text-center text-muted small mb-0">© <?=date('Y')?> FastBite. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>const BASE_URL="<?=BASE_URL?>";</script>
<script src="<?=asset('js/main.js')?>"></script>
</body></html>
