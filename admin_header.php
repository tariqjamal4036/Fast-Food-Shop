<?php
require_once dirname(__DIR__).'/includes/config.php';
if(!isAdmin())redirect(url('admin/login.php'));
$cur=basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin – <?=htmlspecialchars($pageTitle??'FastBite')?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?=asset('css/style.css')?>" rel="stylesheet">
</head><body>
<div class="admin-wrapper">
<aside class="admin-sidebar">
  <div class="admin-brand">🍔 <span>Fast</span>Bite<small>Admin Panel</small></div>
  <nav class="admin-nav">
    <a href="<?=url('admin/dashboard.php')?>" class="<?=$cur==='dashboard.php'?'active':''?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="<?=url('admin/orders.php')?>"    class="<?=$cur==='orders.php'?'active':''?>"><i class="bi bi-bag-check"></i> Manage Orders</a>
    <a href="<?=url('admin/menu.php')?>"      class="<?=$cur==='menu.php'?'active':''?>"><i class="bi bi-grid"></i> Menu Items</a>
    <a href="<?=url('admin/add_item.php')?>"  class="<?=$cur==='add_item.php'?'active':''?>"><i class="bi bi-plus-circle"></i> Add Item</a>
    <a href="<?=url('admin/customers.php')?>" class="<?=$cur==='customers.php'?'active':''?>"><i class="bi bi-people"></i> Customers</a>
    <a href="<?=url('admin/messages.php')?>"  class="<?=$cur==='messages.php'?'active':''?>"><i class="bi bi-envelope"></i> Messages</a>
    <hr class="ndiv">
    <a href="<?=url('index.php')?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View Site</a>
    <a href="<?=url('admin/logout.php')?>" style="color:#ff6b6b"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </nav>
</aside>
<div class="admin-main">
  <div class="admin-topbar">
    <h5><?=htmlspecialchars($pageTitle??'Dashboard')?></h5>
    <div class="d-flex align-items-center gap-3">
      <span class="text-muted small d-none d-md-block"><?=date('D, d M Y')?></span>
      <span class="badge bg-danger px-3 py-2"><i class="bi bi-shield-fill-check me-1"></i>Admin</span>
    </div>
  </div>
  <div class="admin-body">
