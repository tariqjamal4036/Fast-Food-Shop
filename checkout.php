<?php
$pageTitle='Checkout';
require_once 'includes/header.php';
if(!isUser()){$_SESSION['after_login']=url('checkout.php');redirect(url('user/login.php'));}
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $cj=$_POST['cart_data']??'[]';$notes=clean($_POST['notes']??'');$pay=clean($_POST['payment']??'Cash on Delivery');
  $cd=json_decode($cj,true);
  if(empty($cd)){$err='Cart is empty. Please add items first.';}
  else{
    $total=array_reduce($cd,fn($s,$i)=>$s+floatval($i['price'])*intval($i['qty']),0);
    $uid=$_SESSION['user_id'];
    $s=mysqli_prepare($conn,"INSERT INTO orders(user_id,total_amount,payment_method,notes)VALUES(?,?,?,?)");
    mysqli_stmt_bind_param($s,'idss',$uid,$total,$pay,$notes);mysqli_stmt_execute($s);
    $oid=mysqli_insert_id($conn);
    foreach($cd as $ci){
      $mid=intval($ci['id']);$qty=intval($ci['qty']);$pr=floatval($ci['price']);
      $s2=mysqli_prepare($conn,"INSERT INTO order_items(order_id,menu_item_id,quantity,price)VALUES(?,?,?,?)");
      mysqli_stmt_bind_param($s2,'iiid',$oid,$mid,$qty,$pr);mysqli_stmt_execute($s2);
    }
    redirect(url('order_confirm.php?id='.$oid));
  }
}
$user=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=".$_SESSION['user_id']));
?>
<div class="page-hero"><div class="container"><h1><i class="bi bi-bag-check me-2"></i>Checkout</h1></div></div>
<div class="container py-5">
  <div class="row g-4 justify-content-center">
    <div class="col-lg-7">
      <?php if($err):?><div class="alert alert-danger"><?=$err?></div><?php endif;?>
      <div class="card p-4 mb-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-list-ul me-2 text-danger"></i>Order Summary</h5>
        <div id="coItems"><p class="text-muted text-center py-2">Loading cart…</p></div>
        <hr><div class="d-flex justify-content-between align-items-center">
          <span class="fw-bold fs-5">Total:</span>
          <span class="fw-bold fs-4" style="color:var(--red)" id="coTotal">$0.00</span>
        </div>
      </div>
      <div class="card p-4 mb-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-person-fill me-2 text-danger"></i>Delivery Info</h5>
        <div class="row g-2 text-muted small">
          <div class="col-6"><strong style="color:var(--txt)">Name:</strong> <?=htmlspecialchars($user['name'])?></div>
          <div class="col-6"><strong style="color:var(--txt)">Phone:</strong> <?=htmlspecialchars($user['phone']??'—')?></div>
          <div class="col-12"><strong style="color:var(--txt)">Address:</strong> <?=htmlspecialchars($user['address']??'Not set — please update')?></div>
        </div>
        <a href="<?=url('user/profile.php')?>" class="btn btn-sm btn-outline-danger mt-3 rounded-pill"><i class="bi bi-pencil me-1"></i>Update Info</a>
      </div>
      <form method="POST">
        <input type="hidden" name="cart_data" id="cartDataInput">
        <div class="card p-4 mb-4">
          <h5 class="fw-bold mb-3"><i class="bi bi-credit-card me-2 text-danger"></i>Payment</h5>
          <div class="form-check p-3 rounded mb-3" style="background:#fff9f4;border:2px solid var(--border)">
            <input class="form-check-input" type="radio" name="payment" value="Cash on Delivery" id="cod" checked>
            <label class="form-check-label fw-semibold" for="cod">💵 Cash on Delivery</label>
            <p class="text-muted small mb-0 mt-1">Pay with cash when your order arrives</p>
          </div>
          <div><label class="form-label">Special Instructions <span class="text-muted fw-normal">(optional)</span></label>
          <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Extra ketchup, no onions…"></textarea></div>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold fs-5 rounded-pill">
          <i class="bi bi-bag-check me-2"></i>Place Order
        </button>
      </form>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded',()=>{
  let cart=[];try{cart=JSON.parse(localStorage.getItem('fb_cart'))||[];}catch(e){}
  document.getElementById('cartDataInput').value=JSON.stringify(cart);
  const el=document.getElementById('coItems'),tl=document.getElementById('coTotal');
  if(!cart.length){el.innerHTML='<p class="text-muted text-center">Cart empty. <a href="<?=url('menu.php')?>">Browse menu</a></p>';return;}
  let tot=0,html='';
  cart.forEach(it=>{const s=it.price*it.qty;tot+=s;html+=`<div class="d-flex justify-content-between py-2 border-bottom"><div><span class="fw-semibold">${it.name}</span> <span class="text-muted small">×${it.qty}</span></div><span class="fw-bold">$${s.toFixed(2)}</span></div>`;});
  el.innerHTML=html;tl.textContent='$'+tot.toFixed(2);
});
</script>
<?php require_once 'includes/footer.php';?>
