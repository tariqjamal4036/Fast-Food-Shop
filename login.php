<?php
require_once dirname(__DIR__).'/includes/config.php';
if(isUser())redirect(url('index.php'));
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $em=clean($_POST['email']);$pw=$_POST['password'];
  $row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE email='$em'"));
  if($row&&password_verify($pw,$row['password'])){
    $_SESSION['user_id']=$row['id'];$_SESSION['user_name']=$row['name'];$_SESSION['user_avatar']=$row['profile_image'];
    redirect($_SESSION['after_login']??url('index.php'));unset($_SESSION['after_login']);
  }else{$err='Invalid email or password.';}
}
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login – FastBite</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?=url('assets/css/style.css')?>" rel="stylesheet">
</head><body class="auth-page">
<div class="auth-box">
  <div class="auth-logo mb-1">🍔 <span>Fast</span>Bite</div>
  <p class="text-center text-muted mb-4" style="font-size:.9rem">Welcome back!</p>
  <?php if($err):?><div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle me-1"></i><?=$err?></div><?php endif;?>
  <form method="POST">
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required placeholder="your@email.com"></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required placeholder="••••••••"></div>
    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-pill"><i class="bi bi-box-arrow-in-right me-2"></i>Login</button>
  </form>
  <hr class="my-3">
  <p class="text-center small mb-1">No account? <a href="<?=url('user/register.php')?>" class="fw-bold text-danger">Register Free</a></p>
  <p class="text-center small text-muted mb-0">Admin? <a href="<?=url('admin/login.php')?>" class="text-danger">Admin Panel →</a></p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
