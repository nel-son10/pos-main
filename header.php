<?php require_once 'config.php'; requireLogin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>POS System</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
  <div class="nav-brand"> POS System</div>
  <div class="nav-links">
    <a href="products.php"  <?= basename($_SERVER['PHP_SELF'])=='products.php'  ? 'class="active"':'' ?>>Products</a>
    <a href="cart.php"      <?= basename($_SERVER['PHP_SELF'])=='cart.php'       ? 'class="active"':'' ?>>
      Cart
      <?php
        $cartCount = 0;
        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) $cartCount += $item['qty'];
        }
        if ($cartCount > 0) echo "<span class='badge'>$cartCount</span>";
      ?>
    </a>
    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
    <a href="reports.php"   <?= basename($_SERVER['PHP_SELF'])=='reports.php'   ? 'class="active"':'' ?>>Reports</a>
    <?php endif; ?>
    <span class="nav-user"> <?= htmlspecialchars($_SESSION['user']['username']) ?></span>
    <a href="logout.php" class="btn-logout">Logout</a>
  </div>
</nav>
