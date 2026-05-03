<?php
$pageTitle='Customers';
require_once 'admin_header.php';
$users=mysqli_fetch_all(mysqli_query($conn,"SELECT u.*,COUNT(o.id) AS oc,COALESCE(SUM(o.total_amount),0) AS ts FROM users u LEFT JOIN orders o ON u.id=o.user_id GROUP BY u.id ORDER BY u.created_at DESC"),MYSQLI_ASSOC);
?>
<div class="card"><div class="p-3"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>ID</th><th>Photo</th><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Spent</th><th>Joined</th></tr></thead>
    <tbody>
      <?php if(empty($users)):?><tr><td colspan="8" class="text-center py-4 text-muted">No customers yet</td></tr><?php endif;?>
      <?php foreach($users as $u):?>
      <tr>
        <td class="text-muted small">#<?=$u['id']?></td>
        <td><img src="<?=url('uploads/profiles/'.htmlspecialchars($u['profile_image']))?>" onerror="this.src='<?=asset('images/default_avatar.png')?>'" width="40" height="40" style="border-radius:50%;object-fit:cover;border:2px solid var(--border)" alt=""></td>
        <td class="fw-semibold"><?=htmlspecialchars($u['name'])?></td>
        <td class="text-muted small"><?=htmlspecialchars($u['email'])?></td>
        <td class="text-muted small"><?=htmlspecialchars($u['phone']??'—')?></td>
        <td><span class="badge bg-primary rounded-pill"><?=$u['oc']?></span></td>
        <td class="fw-bold" style="color:#2a9d8f">$<?=number_format($u['ts'],2)?></td>
        <td class="text-muted small"><?=date('d M Y',strtotime($u['created_at']))?></td>
      </tr>
      <?php endforeach;?>
    </tbody>
  </table>
</div></div></div>
<?php require_once 'admin_footer.php';?>
