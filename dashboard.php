<?php
$pageTitle='Dashboard';
require_once 'admin_header.php';
$tOrders=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM orders"))[0];
$tSales =mysqli_fetch_row(mysqli_query($conn,"SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status!='Cancelled'"))[0];
$tUsers =mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM users"))[0];
$tItems =mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM menu_items WHERE is_available=1"))[0];
$pending=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM orders WHERE status='Pending'"))[0];
$today  =mysqli_fetch_row(mysqli_query($conn,"SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE DATE(created_at)=CURDATE() AND status!='Cancelled'"))[0];
$recent =mysqli_fetch_all(mysqli_query($conn,"SELECT o.*,u.name AS un FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC LIMIT 8"),MYSQLI_ASSOC);
function sb($s){$m=['Pending'=>'s-Pending','Confirmed'=>'s-Confirmed','Preparing'=>'s-Preparing','Ready'=>'s-Ready','Delivered'=>'s-Delivered','Cancelled'=>'s-Cancelled'];return'<span class="sbadge '.($m[$s]??'s-Pending').'">'.$s.'</span>';}
?>
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3"><div class="stat-card red"><div><p>Total Orders</p><h3><?=$tOrders?></h3></div><i class="bi bi-bag-check si"></i></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat-card yellow"><div><p>Total Sales</p><h3>$<?=number_format($tSales,2)?></h3></div><i class="bi bi-currency-dollar si"></i></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat-card green"><div><p>Customers</p><h3><?=$tUsers?></h3></div><i class="bi bi-people si"></i></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat-card blue"><div><p>Menu Items</p><h3><?=$tItems?></h3></div><i class="bi bi-grid si"></i></div></div>
</div>
<div class="row g-4 mb-4">
  <div class="col-md-6"><div class="card p-4 text-center">
    <div style="font-size:2.2rem">⏳</div><h3 class="fw-bold mb-1" style="color:#e6b800"><?=$pending?></h3>
    <p class="text-muted mb-3">Pending Orders</p>
    <a href="<?=url('admin/orders.php?status=Pending')?>" class="btn btn-warning rounded-pill px-4 fw-bold text-dark">View Pending</a>
  </div></div>
  <div class="col-md-6"><div class="card p-4 text-center">
    <div style="font-size:2.2rem">📅</div><h3 class="fw-bold mb-1" style="color:#2a9d8f">$<?=number_format($today,2)?></h3>
    <p class="text-muted mb-3">Today's Sales</p>
    <a href="<?=url('admin/orders.php')?>" class="btn btn-success rounded-pill px-4 fw-bold">All Orders</a>
  </div></div>
</div>
<div class="card">
  <div class="d-flex justify-content-between align-items-center p-4 pb-0">
    <h5 class="fw-bold mb-0">Recent Orders</h5>
    <a href="<?=url('admin/orders.php')?>" class="btn btn-sm btn-outline-danger rounded-pill px-3">View All</a>
  </div>
  <div class="p-3"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>#</th><th>Customer</th><th>Amount</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
      <tbody>
        <?php if(empty($recent)):?><tr><td colspan="6" class="text-center text-muted py-4">No orders yet</td></tr><?php endif;?>
        <?php foreach($recent as $r):?>
        <tr>
          <td><strong>#<?=$r['id']?></strong></td>
          <td><?=htmlspecialchars($r['un'])?></td>
          <td class="fw-bold" style="color:var(--red)">$<?=number_format($r['total_amount'],2)?></td>
          <td><?=sb($r['status'])?></td>
          <td class="text-muted small"><?=date('d M, h:i A',strtotime($r['created_at']))?></td>
          <td><a href="<?=url('admin/orders.php?hl='.$r['id'])?>" class="btn btn-sm btn-outline-primary rounded-pill">View</a></td>
        </tr>
        <?php endforeach;?>
      </tbody>
    </table>
  </div></div>
</div>
<?php require_once 'admin_footer.php';?>
