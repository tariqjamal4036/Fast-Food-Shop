<?php
$pageTitle='My Profile';
require_once dirname(__DIR__).'/includes/header.php';
if(!isUser())redirect(url('user/login.php'));
$uid=$_SESSION['user_id'];
$user=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=$uid"));
$ok=$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $n=clean($_POST['name']);$ph=clean($_POST['phone']);$ad=clean($_POST['address']);
  $img=$user['profile_image'];
  if(!empty($_FILES['photo']['name'])){
    $ext=strtolower(pathinfo($_FILES['photo']['name'],PATHINFO_EXTENSION));
    if(in_array($ext,['jpg','jpeg','png','gif','webp'])){
      $nn='u'.$uid.'_'.time().'.'.$ext;
      if(move_uploaded_file($_FILES['photo']['tmp_name'],BASE_PATH.'/uploads/profiles/'.$nn))$img=$nn;
    }else{$err='Invalid image type. Use JPG, PNG or GIF.';}
  }
  if(!$err&&!empty($_POST['newpw'])){
    if(!password_verify($_POST['curpw'],$user['password'])){$err='Current password is wrong.';}
    elseif(strlen($_POST['newpw'])<6){$err='New password must be 6+ chars.';}
    else{$h=password_hash($_POST['newpw'],PASSWORD_DEFAULT);mysqli_query($conn,"UPDATE users SET password='$h' WHERE id=$uid");}
  }
  if(!$err){
    mysqli_query($conn,"UPDATE users SET name='$n',phone='$ph',address='$ad',profile_image='$img' WHERE id=$uid");
    $_SESSION['user_name']=$n;$_SESSION['user_avatar']=$img;
    $user=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=$uid"));
    $ok=$ok?:'Profile updated!';
  }
}
?>
<div class="page-hero"><div class="container"><h1><i class="bi bi-person-circle me-2"></i>My Profile</h1></div></div>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <?php if($ok):?><div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?=$ok?></div><?php endif;?>
      <?php if($err):?><div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?=$err?></div><?php endif;?>
      <div class="card p-4">
        <div class="text-center mb-4">
          <img id="avPrev" src="<?=url('uploads/profiles/'.htmlspecialchars($user['profile_image']))?>"
               onerror="this.src='<?=asset('images/default_avatar.png')?>'"
               class="avatar-img mb-2" alt="Profile">
          <div class="text-muted small">Member since <?=date('M Y',strtotime($user['created_at']))?></div>
        </div>
        <form method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Change Photo</label>
            <input type="file" name="photo" class="form-control" accept="image/*" onchange="previewImg(this,'avPrev')">
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" required value="<?=htmlspecialchars($user['name'])?>"></div>
            <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?=htmlspecialchars($user['phone']??'')?>"></div>
          </div>
          <div class="mb-3"><label class="form-label">Email <span class="text-muted fw-normal">(read-only)</span></label><input class="form-control" value="<?=htmlspecialchars($user['email'])?>" disabled></div>
          <div class="mb-3"><label class="form-label">Delivery Address</label><textarea name="address" class="form-control" rows="2" placeholder="Your full address…"><?=htmlspecialchars($user['address']??'')?></textarea></div>
          <div class="p-3 mb-3 rounded" style="background:#fff9f4;border:1px solid var(--border)">
            <h6 class="fw-bold mb-3">Change Password <small class="text-muted fw-normal">(leave blank to keep)</small></h6>
            <div class="row g-3">
              <div class="col-md-6"><input type="password" name="curpw" class="form-control" placeholder="Current password"></div>
              <div class="col-md-6"><input type="password" name="newpw" class="form-control" placeholder="New password (6+)"></div>
            </div>
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1 rounded-pill fw-bold py-2"><i class="bi bi-check-circle me-2"></i>Save Changes</button>
            <a href="<?=url('user/orders.php')?>" class="btn btn-outline-danger rounded-pill px-4"><i class="bi bi-bag me-1"></i>Orders</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once dirname(__DIR__).'/includes/footer.php';?>
