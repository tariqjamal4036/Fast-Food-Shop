<?php
if (!defined('BASE_URL')) require_once __DIR__.'/config.php';
$_cur = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?=SITE_NAME?> — <?=htmlspecialchars($pageTitle??'Fast Food')?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?=asset('css/style.css')?>" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="<?=url('index.php')?>">🍔 <span>Fast</span>Bite</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nb">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nb">
      <ul class="navbar-nav me-auto ms-3">
        <li class="nav-item"><a class="nav-link <?=$_cur==='index.php'?'active':''?>" href="<?=url('index.php')?>"><i class="bi bi-house-fill"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link <?=$_cur==='menu.php'?'active':''?>"  href="<?=url('menu.php')?>"><i class="bi bi-grid-fill"></i> Menu</a></li>
        <li class="nav-item"><a class="nav-link <?=$_cur==='contact.php'?'active':''?>" href="<?=url('contact.php')?>"><i class="bi bi-envelope-fill"></i> Contact</a></li>
      </ul>
      <ul class="navbar-nav align-items-center gap-2">
        <li class="nav-item">
          <button class="btn btn-outline-light btn-sm position-relative" onclick="openCart()">
            <i class="bi bi-cart3"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark" id="cartBadge">0</span>
          </button>
        </li>
        <li class="nav-item">
          <button class="dark-toggle" id="darkToggle">🌙 Dark</button>
        </li>
        <?php if(isUser()): ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
            <img src="<?=url('uploads/profiles/'.htmlspecialchars($_SESSION['user_avatar']??'default_avatar.png'))?>"
                 onerror="this.src='<?=asset('images/default_avatar.png')?>'"
                 width="28" height="28" style="border-radius:50%;object-fit:cover;border:2px solid #ffd166" alt="">
            <?=htmlspecialchars($_SESSION['user_name'])?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow border-0">
            <li><a class="dropdown-item" href="<?=url('user/profile.php')?>"><i class="bi bi-person-circle me-2 text-danger"></i>My Profile</a></li>
            <li><a class="dropdown-item" href="<?=url('user/orders.php')?>"><i class="bi bi-bag-check me-2 text-danger"></i>My Orders</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="<?=url('user/logout.php')?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
          </ul>
        </li>
        <?php else: ?>
        <li class="nav-item"><a class="btn btn-outline-light btn-sm px-3" href="<?=url('user/login.php')?>">Login</a></li>
        <li class="nav-item"><a class="btn btn-warning btn-sm px-3 fw-bold text-dark" href="<?=url('user/register.php')?>">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Cart Overlay + Sidebar -->
<div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
<div class="cart-sidebar" id="cartSidebar">
  <div class="cart-header">
    <span><i class="bi bi-cart3 me-2"></i>Your Cart</span>
    <button class="btn-close-cart" onclick="closeCart()">✕</button>
  </div>
  <div class="cart-body" id="cartItems">
    <div class="cart-empty"><i class="bi bi-cart-x"></i><p>Your cart is empty</p></div>
  </div>
  <div class="cart-footer">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <span class="fw-bold">Total:</span>
      <span class="cart-total" id="cartTotal">$0.00</span>
    </div>
    <a href="<?=url('checkout.php')?>" class="btn btn-primary w-100 py-2 fw-bold rounded-pill">
      <i class="bi bi-arrow-right-circle me-1"></i> Checkout
    </a>
    <button onclick="clearCart()" class="btn btn-link text-muted w-100 mt-1 small">Clear cart</button>
  </div>
</div>

<div id="toast-box"></div>
