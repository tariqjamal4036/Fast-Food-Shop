<?php
$pageTitle='Messages';
require_once 'admin_header.php';
if(isset($_GET['del'])){$mid=intval($_GET['del']);mysqli_query($conn,"DELETE FROM contact_messages WHERE id=$mid");}
$msgs=mysqli_fetch_all(mysqli_query($conn,"SELECT * FROM contact_messages ORDER BY created_at DESC"),MYSQLI_ASSOC);
?>
<?php if(empty($msgs)):?>
<div class="card p-5 text-center text-muted"><div style="font-size:3rem">📭</div><h5 class="mt-3">No messages yet</h5><p class="small">Contact form submissions will appear here.</p></div>
<?php else:?>
<div class="row g-3">
  <?php foreach($msgs as $m):?>
  <div class="col-12"><div class="card p-4">
    <div class="d-flex justify-content-between align-items-start gap-3">
      <div style="flex:1">
        <div class="d-flex gap-2 mb-1 flex-wrap align-items-center">
          <span class="fw-bold"><?=htmlspecialchars($m['name'])?></span>
          <span class="text-muted small">— <?=htmlspecialchars($m['email'])?></span>
        </div>
        <p class="mb-1" style="white-space:pre-line"><?=nl2br(htmlspecialchars($m['message']))?></p>
        <small class="text-muted"><i class="bi bi-clock me-1"></i><?=date('d M Y, h:i A',strtotime($m['created_at']))?></small>
      </div>
      <button onclick="confirmDelete('<?=url('admin/messages.php?del='.$m['id'])?>')" class="btn btn-sm btn-outline-danger rounded-pill flex-shrink-0"><i class="bi bi-trash"></i></button>
    </div>
  </div></div>
  <?php endforeach;?>
</div>
<?php endif;?>
<?php require_once 'admin_footer.php';?>
