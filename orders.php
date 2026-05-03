<?php
$pageTitle='My Orders';
require_once dirname(__DIR__).'/includes/header.php';
if(!isUser())redirect(url('user/login.php'));
$uid=$_SESSION['user_id'];
$orders=mysqli_fetch_all(mysqli_query($conn,"SELECT * FROM orders WHERE user_id=$uid ORDER BY created_at DESC"),MYSQLI_ASSOC);
?>
<div class="page-hero"><div class="container"><h1><i class="bi bi-bag-check me-2"></i>My Orders</h1></div></div>
<div class="container py-5">
  <?php if(empty($orders)):?>
  <div class="text-center py-5">
    <div style="font-size:4rem">📦</div>
    <h4 class="text-muted mt-3">No orders yet</h4>
    <a href="<?=url('menu.php')?>" class="btn btn-primary mt-3 rounded-pill px-5">Order Now 🍔</a>
  </div>
  <?php else:?>
  <div class="row g-4">
    <?php foreach($orders as $o):
      $sc='s-'.($o['status']??'Pending');
      $ois=mysqli_fetch_all(mysqli_query($conn,"SELECT oi.quantity,mi.name FROM order_items oi JOIN menu_items mi ON oi.menu_item_id=mi.id WHERE oi.order_id=".$o['id']),MYSQLI_ASSOC);
      $il=implode(', ',array_map(fn($i)=>$i['name'].' ×'.$i['quantity'],$ois));
    ?>
    <div class="col-12">
      <div class="card overflow-hidden">
        <div class="d-flex justify-content-between align-items-center px-4 py-3" style="background:#f8f8f8;border-bottom:1px solid var(--border)">
          <div>
            <span class="fw-bold">Order #<?=$o['id']?></span>
            <span class="text-muted small ms-3"><?=date('d M Y, h:i A',strtotime($o['created_at']))?></span>
          </div>
          <span class="sbadge <?=$sc?>"><?=$o['status']?></span>
        </div>
        <div class="px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
          <div class="text-muted small" style="flex:1;min-width:160px"><?=htmlspecialchars($il)?></div>
          <div class="d-flex align-items-center gap-3">
            <span class="fw-bold fs-5" style="color:var(--red)">$<?=number_format($o['total_amount'],2)?></span>
            <a href="<?=url('order_confirm.php?id='.$o['id'])?>" class="btn btn-sm btn-outline-danger rounded-pill px-3">
              <i class="bi bi-receipt me-1"></i>Receipt
            </a>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach;?>
  </div>
  <?php endif;?>
</div>
<?php require_once dirname(__DIR__).'/includes/footer.php';?>
