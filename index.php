<?php
$pageTitle='Home';
require_once 'includes/header.php';
$featured=mysqli_fetch_all(mysqli_query($conn,"SELECT * FROM menu_items WHERE is_available=1 LIMIT 8"),MYSQLI_ASSOC);
?>
<section class="hero">
  <div class="container" style="position:relative">
    <div style="font-size:4rem;line-height:1;margin-bottom:16px">🍔</div>
    <h1>Hungry? We've Got You!</h1>
    <p class="mt-3 mb-4">Fresh burgers · Hot pizzas · Crispy fries · Cool drinks</p>
    <a href="<?=url('menu.php')?>" class="btn-hero me-2">Browse Menu 🍕</a>
    <a href="<?=url('user/register.php')?>" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">Sign Up Free</a>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <h2 class="section-title center">Our Categories</h2>
    <div class="row g-3 justify-content-center">
      <?php foreach([['Burger','🍔','#e63946'],['Pizza','🍕','#f4a261'],['Fries','🍟','#ffd166'],['Drinks','🥤','#2a9d8f']] as [$n,$e,$c]):?>
      <div class="col-6 col-md-3">
        <a href="<?=url('menu.php?cat='.$n)?>" class="text-decoration-none">
          <div class="card text-center py-4 px-2 h-100" style="border-top:4px solid <?=$c?>">
            <div style="font-size:2.8rem"><?=$e?></div>
            <h6 class="mt-2 fw-bold mb-0" style="color:var(--txt)"><?=$n?></h6>
          </div>
        </a>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</section>

<section class="py-4" style="background:var(--card)">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="section-title mb-0">Featured Items</h2>
      <a href="<?=url('menu.php')?>" class="btn btn-outline-danger btn-sm rounded-pill px-4">View All →</a>
    </div>
    <div class="row g-4">
      <?php foreach($featured as $item):?>
      <div class="col-sm-6 col-md-4 col-lg-3 food-wrap" data-name="<?=htmlspecialchars($item['name'])?>" data-cat="<?=$item['category']?>">
        <div class="card food-card">
          <img class="food-img" src="<?=asset('images/'.htmlspecialchars($item['image']))?>"
               onerror="this.src='<?=asset('images/default_food.png')?>'" alt="<?=htmlspecialchars($item['name'])?>">
          <div class="card-body">
            <span class="cat-badge"><?=$item['category']?></span>
            <h6 class="mt-2 mb-1 fw-bold"><?=htmlspecialchars($item['name'])?></h6>
            <p class="text-muted mb-3" style="font-size:.82rem;flex:1"><?=htmlspecialchars($item['description'])?></p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="food-price">RS.<?=number_format($item['price'],2)?></span>
              <button class="btn-add" style="width:auto;padding:7px 14px" onclick="addToCart(<?=$item['id']?>,'<?=addslashes($item['name'])?>',<?=$item['price']?>)">+ Add</button>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <h2 class="section-title center">Why Choose FastBite?</h2>
    <div class="row g-4">
      <?php foreach([['🔥','Made Fresh','Cooked fresh per order — never frozen'],['⚡','Super Fast','Ready in minutes'],['💰','Best Value','Great prices every day'],['📱','Easy Order','Order from any device']] as [$ic,$t,$d]):?>
      <div class="col-sm-6 col-md-3"><div class="card text-center p-4 h-100">
        <div style="font-size:2.4rem"><?=$ic?></div>
        <h6 class="fw-bold mt-2 mb-1"><?=$t?></h6>
        <p class="text-muted small mb-0"><?=$d?></p>
      </div></div>
      <?php endforeach;?>
    </div>
  </div>
</section>
<?php require_once 'includes/footer.php';?>
