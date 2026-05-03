<?php
$pageTitle='Order Confirmed';
require_once 'includes/header.php';
if(!isUser())redirect(url('user/login.php'));
$oid=intval($_GET['id']??0);
$stmt=mysqli_prepare($conn,"SELECT o.*,u.name,u.phone FROM orders o JOIN users u ON o.user_id=u.id WHERE o.id=? AND o.user_id=?");
mysqli_stmt_bind_param($stmt,'ii',$oid,$_SESSION['user_id']);mysqli_stmt_execute($stmt);
$o=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$o){echo '<div class="container py-5 text-center"><h4>Order not found.</h4><a href="'.url('user/orders.php').'">My orders</a></div>';require_once 'includes/footer.php';exit;}
$ois=mysqli_fetch_all(mysqli_query($conn,"SELECT oi.*,mi.name AS fname FROM order_items oi JOIN menu_items mi ON oi.menu_item_id=mi.id WHERE oi.order_id=$oid"),MYSQLI_ASSOC);
$steps=['Pending','Confirmed','Preparing','Ready','Delivered'];
$ci=array_search($o['status'],$steps);if($ci===false)$ci=0;
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="text-center mb-4">
        <div style="font-size:4rem">✅</div>
        <h2 class="fw-bold mt-2" style="color:#2a9d8f">Order Placed!</h2>
        <p class="text-muted">Order <strong>#<?=$oid?></strong> received. We're on it!</p>
      </div>
      <div class="card p-4 mb-4">
        <h6 class="fw-bold mb-3">Order Status</h6>
        <div class="timeline">
          <?php foreach($steps as $i=>$step):$cls=$i<$ci?'done':($i===$ci?'active':'');?>
          <div class="tl-step">
            <div class="tl-dot <?=$cls?>"><?=$i<$ci?'✓':($i+1)?></div>
            <div class="tl-label"><?=$step?></div>
          </div>
          <?php endforeach;?>
        </div>
      </div>
      <div class="receipt-box mb-4" id="printArea">
        <h4>🍔 FastBite</h4>
        <p class="text-center" style="font-size:.78rem;color:#888">UEAS Swat Kabal | +92 3443640611</p>
        <div class="receipt-div"></div>
        <p><strong>Order #:</strong> <?=$oid?></p>
        <p><strong>Date:</strong> <?=date('d M Y, h:i A',strtotime($o['created_at']))?></p>
        <p><strong>Customer:</strong> <?=htmlspecialchars($o['name'])?></p>
        <p><strong>Payment:</strong> <?=htmlspecialchars($o['payment_method'])?></p>
        <div class="receipt-div"></div>
        <?php foreach($ois as $oi):?>
        <div class="d-flex justify-content-between"><span><?=htmlspecialchars($oi['fname'])?> × <?=$oi['quantity']?></span><span>$<?=number_format($oi['price']*$oi['quantity'],2)?></span></div>
        <?php endforeach;?>
        <div class="receipt-div"></div>
        <div class="d-flex justify-content-between fw-bold"><span>TOTAL</span><span>$<?=number_format($o['total_amount'],2)?></span></div>
        <?php if($o['notes']):?><p class="mt-2" style="font-size:.78rem"><em>Note: <?=htmlspecialchars($o['notes'])?></em></p><?php endif;?>
        <p class="text-center mt-3" style="font-size:.8rem">Thank you for choosing FastBite! 🎉</p>
      </div>
      <div class="d-flex gap-3 mb-3">
        <button onclick="printReceipt()" class="btn btn-outline-secondary flex-grow-1 rounded-pill"><i class="bi bi-printer me-1"></i>Print</button>
        <a href="<?=url('menu.php')?>" onclick="clearCart()" class="btn btn-primary flex-grow-1 rounded-pill"><i class="bi bi-bag me-1"></i>Order Again</a>
      </div>
      <div class="text-center"><a href="<?=url('user/orders.php')?>" class="text-muted small">View all my orders →</a></div>
    </div>
  </div>
</div>
<script>try{localStorage.removeItem('fb_cart');}catch(e){}const b=document.getElementById('cartBadge');if(b)b.textContent='0';</script>
<?php require_once 'includes/footer.php';?>
