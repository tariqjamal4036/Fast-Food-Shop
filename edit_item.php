<?php
$pageTitle='Edit Item';
require_once 'admin_header.php';
$id=intval($_GET['id']??0);
$it=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM menu_items WHERE id=$id"));
if(!$it){echo'<div class="alert alert-danger">Not found. <a href="'.url('admin/menu.php').'">Back</a></div>';require_once'admin_footer.php';exit;}
$ok=$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $n=clean($_POST['name']);$c=clean($_POST['category']);$p=floatval($_POST['price']);$d=clean($_POST['description']);$av=isset($_POST['avail'])?1:0;$img=$it['image'];
  if(!empty($_FILES['image']['name'])){
    $ext=strtolower(pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION));
    if(in_array($ext,['jpg','jpeg','png','gif','webp'])){$nn='food_'.time().'.'.$ext;if(move_uploaded_file($_FILES['image']['tmp_name'],BASE_PATH.'/assets/images/'.$nn))$img=$nn;}
    else{$err='Invalid image format.';}
  }
  if(!$err){mysqli_query($conn,"UPDATE menu_items SET name='$n',category='$c',price=$p,description='$d',image='$img',is_available=$av WHERE id=$id");$it=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM menu_items WHERE id=$id"));$ok='Item updated!';}
}
?>
<?php if($ok):?><div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?=$ok?></div><?php endif;?>
<?php if($err):?><div class="alert alert-danger mb-3"><i class="bi bi-exclamation-circle me-2"></i><?=$err?></div><?php endif;?>
<div class="row justify-content-center"><div class="col-lg-7">
  <div class="card p-4">
    <h5 class="fw-bold mb-4"><i class="bi bi-pencil me-2 text-danger"></i>Edit: <?=htmlspecialchars($it['name'])?></h5>
    <form method="POST" enctype="multipart/form-data">
      <div class="row g-3">
        <div class="col-md-8"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required value="<?=htmlspecialchars($it['name'])?>"></div>
        <div class="col-md-4"><label class="form-label">Category *</label>
          <select name="category" class="form-select" required><?php foreach(['Burger','Pizza','Fries','Drinks'] as $c):?><option <?=$it['category']===$c?'selected':''?>><?=$c?></option><?php endforeach;?></select>
        </div>
        <div class="col-md-4"><label class="form-label">Price ($) *</label><input type="number" name="price" class="form-control" step="0.01" min="0.01" required value="<?=$it['price']?>"></div>
        <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"><?=htmlspecialchars($it['description'])?></textarea></div>
        <div class="col-12">
          <label class="form-label">Current Photo</label><br>
          <img id="imgPrev" src="<?=asset('images/'.htmlspecialchars($it['image']))?>" onerror="this.src='<?=asset('images/default_food.png')?>'" style="height:110px;border-radius:10px;object-fit:cover;border:2px solid var(--border)" alt="">
          <div class="mt-2"><label class="form-label">Replace Photo</label><input type="file" name="image" class="form-control" accept="image/*" onchange="previewImg(this,'imgPrev')"></div>
        </div>
        <div class="col-12"><div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="avail" id="av" <?=$it['is_available']?'checked':''?>>
          <label class="form-check-label fw-semibold" for="av">Available for ordering</label>
        </div></div>
        <div class="col-12 d-flex gap-2">
          <button type="submit" class="btn btn-primary flex-grow-1 rounded-pill fw-bold"><i class="bi bi-check-circle me-2"></i>Save Changes</button>
          <a href="<?=url('admin/menu.php')?>" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
        </div>
      </div>
    </form>
  </div>
</div></div>
<?php require_once 'admin_footer.php';?>
