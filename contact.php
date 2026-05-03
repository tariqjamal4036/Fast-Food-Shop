<?php
$pageTitle='Contact';
require_once 'includes/header.php';
$ok='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $n=clean($_POST['name']);
  $e=clean($_POST['email']);
  $m=clean($_POST['message']);

  mysqli_query($conn,"INSERT INTO contact_messages(name,email,message)VALUES('$n','$e','$m')");
  $ok='Message sent! We\'ll get back to you soon. 😊';
}
?>

<div class="page-hero">
  <div class="container">
    <h1><i class="bi bi-envelope-fill me-2"></i>Contact Us</h1>
  </div>
</div>

<div class="container py-5">
  <div class="row g-4 justify-content-center">

    <!-- FORM -->
    <div class="col-lg-6">
      <div class="card p-4">
        <h4 class="fw-bold mb-4">Send a Message</h4>

        <?php if($ok):?>
          <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i><?=$ok?>
          </div>
        <?php endif;?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Your Name</label>
            <input type="text" name="name" class="form-control" required placeholder="John Doe">
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required placeholder="john@email.com">
          </div>

          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-control" rows="5" required placeholder="How can we help?"></textarea>
          </div>

          <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">
            <i class="bi bi-send me-2"></i>Send Message
          </button>
        </form>
      </div>
    </div>

    <!-- CONTACT INFO -->
    <div class="col-lg-4">
      <div class="card p-4 h-100">
        <h5 class="fw-bold mb-4">Get In Touch</h5>

        <?php 
        $contacts = [
          ['bi-geo-alt-fill','Address','UEAS Swat, Kabal'],
          ['bi-telephone-fill','Phone','+923443640611'],
          ['bi-telephone-fill','Phone','+923196118380'], // ✅ Second Phone
          ['bi-envelope-fill','Email','tariqjamalpro@gmail.com'],
          ['bi-clock-fill','Hours','9 AM – 11 PM Daily']
        ];

        foreach($contacts as [$ic,$lb,$vl]):?>

        <div class="d-flex gap-3 mb-3">

          <div style="width:38px;height:38px;background:rgba(230,57,70,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="bi <?=$ic?> text-danger"></i>
          </div>

          <div style="width:100%;">
            <div class="fw-semibold" style="font-size:.8rem;color:var(--muted)">
              <?=$lb?>
            </div>

            <div style="font-size:.9rem">
              <?=$vl?>
            </div>

            <!-- ✅ CALL BUTTON ONLY FOR PHONE -->
            <?php if($lb === 'Phone'): ?>
              <a href="tel:<?=$vl?>" class="btn btn-sm btn-danger mt-1 rounded-pill">
                <i class="bi bi-telephone-fill me-1"></i> Call Now
              </a>
            <?php endif; ?>

          </div>

        </div>

        <?php endforeach;?>
      </div>
    </div>

  </div>
</div>

<?php require_once 'includes/footer.php';?>