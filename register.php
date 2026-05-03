<?php
require_once dirname(__DIR__).'/includes/config.php';
if(isUser())redirect(url('index.php'));
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $n=clean($_POST['name']);$em=clean($_POST['email']);$pw=$_POST['password'];$ph=clean($_POST['phone']);
  if(mysqli_num_rows(mysqli_query($conn,"SELECT id FROM users WHERE email='$em'"))>0){$err='Email already registered. <a href="'.url('user/login.php').'">Login</a>';}
  elseif(strlen($pw)<6){$err='Password must be at least 6 characters.';}
  else{
    $h=password_hash($pw,PASSWORD_DEFAULT);
    mysqli_query($conn,"INSERT INTO users(name,email,password,phone)VALUES('$n','$em','$h','$ph')");
    $uid=mysqli_insert_id($conn);
    $_SESSION['user_id']=$uid;$_SESSION['user_name']=$n;$_SESSION['user_avatar']='default_avatar.png';
    redirect(url('index.php'));
  }
}
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register – FastBite</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?=url('assets/css/style.css')?>" rel="stylesheet">
</head><body class="auth-page">
<div class="auth-box">
  <div class="auth-logo mb-1">🍔 <span>Fast</span>Bite</div>
  <p class="text-center text-muted mb-4" style="font-size:.9rem">Create your free account</p>
  <?php if($err):?><div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle me-1"></i><?=$err?></div><?php endif;?>
  <form method="POST">
    <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" required placeholder="John Doe"></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required placeholder="john@email.com"></div>
    <div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" placeholder="+1 234 567 8900"></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required placeholder="Min. 6 characters"></div>
    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-pill"><i class="bi bi-person-plus me-2"></i>Create Account</button>
  </form>
  <p class="text-center mt-3 small mb-0">Already have an account? <a href="<?=url('user/login.php')?>" class="fw-bold text-danger">Login</a></p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
