<?php
$pageTitle='Menu';
require_once 'includes/header.php';
$cat=isset($_GET['cat'])?clean($_GET['cat']):'all';
$where=$cat!=='all'?"WHERE category='$cat' AND is_available=1":"WHERE is_available=1";
$items=mysqli_fetch_all(mysqli_query($conn,"SELECT * FROM menu_items $where ORDER BY category,name"),MYSQLI_ASSOC);
?>
<div class="page-hero"><div class="container"><h1><i class="bi bi-grid-fill me-2"></i>Our Menu</h1></div></div>
<div class="container py-4">
  <div class="d-flex flex-wrap gap-3 align-items-center mb-4">
    <div class="search-wrap" style="flex:1;max-width:280px">
      <i class="bi bi-search"></i>
      <input type="text" id="searchFood" class="form-control" placeholder="Search items...">
    </div>
    <div class="cat-tabs">
      <a href="#" class="cat-tab <?=$cat==='all'?'active':''?>" data-cat="all">All</a>
      <?php foreach(['Burger','Pizza','Fries','Drinks'] as $c):?>
      <a href="#" class="cat-tab <?=$cat===$c?'active':''?>" data-cat="<?=$c?>"><?=$c?></a>
      <?php endforeach;?>
    </div>
  </div>
  <div class="row g-4">
    <?php if(empty($items)):?>
    <div class="col-12 text-center py-5">
      <div style="font-size:3.5rem">😕</div>
      <h5 class="text-muted mt-2">No items found</h5>
      <a href="<?=url('menu.php')?>" class="btn btn-outline-danger mt-3 rounded-pill">Clear Filter</a>
    </div>
    <?php endif;?>
    <?php foreach($items as $item):?>
    <div class="col-sm-6 col-md-4 col-lg-3 food-wrap" data-name="<?=htmlspecialchars($item['name'])?>" data-cat="<?=$item['category']?>">
      <div class="card food-card">
        <img class="food-img" src="<?=asset('images/'.htmlspecialchars($item['image']))?>"
             onerror="this.src='<?=asset('images/default_food.png')?>'" alt="<?=htmlspecialchars($item['name'])?>">
        <div class="card-body">
          <span class="cat-badge"><?=$item['category']?></span>
          <h6 class="mt-2 mb-1 fw-bold"><?=htmlspecialchars($item['name'])?></h6>
          <p class="text-muted mb-3" style="font-size:.82rem;flex:1"><?=htmlspecialchars($item['description'])?></p>
          <div class="d-flex justify-content-between align-items-center">
            <span class="food-price"><?=CURR . number_format($item['price'], 0)?></span>
            <button class="btn-add" style="width:auto;padding:7px 16px" onclick="addToCart(<?=$item['id']?>,'<?=addslashes($item['name'])?>',<?=$item['price']?>)"><i class="bi bi-cart-plus me-1"></i>Add</button>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach;?>
  </div>
</div>
<?php require_once 'includes/footer.php';?>
