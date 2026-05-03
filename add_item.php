<?php
$pageTitle='Add Food Item';
require_once 'admin_header.php';
$ok=$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $n=clean($_POST['name']);$c=clean($_POST['category']);$p=floatval($_POST['price']);$d=clean($_POST['description']);$img='default_food.png';
  if(!$n||!$c||$p<=0){$err='Fill all required fields.';}
  else{
    if(!empty($_FILES['image']['name'])){
      $ext=strtolower(pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION));
      if(in_array($ext,['jpg','jpeg','png','gif','webp'])){$nn='food_'.time().'.'.$ext;if(move_uploaded_file($_FILES['image']['tmp_name'],BASE_PATH.'/assets/images/'.$nn))$img=$nn;}
      else{$err='Invalid image format.';}
    }
    if(!$err){mysqli_query($conn,"INSERT INTO menu_items(name,category,price,description,image)VALUES('$n','$c',$p,'$d','$img')");$ok='Item added! <a href="'.url('admin/menu.php').'">View Menu →</a>';}
  }
}
?>
<?php if($ok):?><div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?=$ok?></div><?php endif;?>
<?php if($err):?><div class="alert alert-danger mb-3"><i class="bi bi-exclamation-circle me-2"></i><?=$err?></div><?php endif;?>
<div class="row justify-content-center"><div class="col-lg-7">
  <div class="card p-4">
    <h5 class="fw-bold mb-4"><i class="bi bi-plus-circle me-2 text-danger"></i>Add New Food Item</h5>
    <form method="POST" enctype="multipart/form-data">
      <div class="row g-3">
        <div class="col-md-8"><label class="form-label">Item Name *</label><input type="text" name="name" class="form-control" required placeholder="e.g. Classic Burger"></div>
        <div class="col-md-4"><label class="form-label">Category *</label>
          <select name="category" class="form-select" required><option value="">Select…</option><?php foreach(['Burger','Pizza','Fries','Drinks'] as $c):?><option><?=$c?></option><?php endforeach;?></select>
        </div>
        <div class="col-md-4"><label class="form-label">Price (RS.) *</label><input type="number" name="price" class="form-control" step="0.01" min="0.01" required placeholder="5.99"></div>
        <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2" placeholder="Brief description…"></textarea></div>
        <div class="col-12">
          <label class="form-label">Item Photo</label>
          <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImg(this,'imgPrev')">
          <div class="mt-3 text-center"><img id="imgPrev" src="<?=asset('images/default_food.png')?>" style="height:120px;border-radius:10px;object-fit:cover;border:2px solid var(--border)" alt=""></div>
        </div>
        <div class="col-12 d-flex gap-2 pt-1">
          <button type="submit" class="btn btn-primary flex-grow-1 rounded-pill fw-bold"><i class="bi bi-plus-circle me-2"></i>Add to Menu</button>
          <a href="<?=url('admin/menu.php')?>" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
        </div>
      </div>
    </form>
  </div>
</div></div>
<?php require_once 'admin_footer.php';?>
