<?php
require_once 'header.php';

// Handle add-to-cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $pid = (int)$_POST['product_id'];
    $qty = max(1, (int)$_POST['quantity']);

    // Fetch product
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$pid]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product && $product['stock'] >= $qty) {
        if (isset($_SESSION['cart'][$pid])) {
            $_SESSION['cart'][$pid]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$pid] = [
                'name'  => $product['name'],
                'price' => $product['price'],
                'qty'   => $qty,
            ];
        }
        $msg = " {$product['name']} added to cart!";
    } else {
        $msg = " Not enough stock.";
    }
}

// Search / filter
$search = trim($_GET['search'] ?? '');
$sql    = "SELECT * FROM products WHERE stock > 0";
$params = [];
if ($search !== '') {
    $sql    .= " AND name LIKE ?";
    $params[] = "%$search%";
}
$sql .= " ORDER BY name";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
  <div class="page-header">
    <h2> Products</h2>
    <form method="GET" class="search-form">
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
             placeholder="Search products…">
      <button type="submit" class="btn btn-secondary">Search</button>
      <?php if ($search): ?>
        <a href="products.php" class="btn btn-secondary">Clear</a>
      <?php endif; ?>
    </form>
  </div>

  <?php if (!empty($msg)): ?>
    <div class="alert <?= str_starts_with($msg,'') ? 'alert-success' : 'alert-error' ?>">
      <?= htmlspecialchars($msg) ?>
    </div>
  <?php endif; ?>

  <?php if (empty($products)): ?>
    <p class="empty-state">No products found.</p>
  <?php else: ?>
  <div class="product-grid">
    <?php foreach ($products as $p): ?>
    <div class="product-card">
      <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
      <div class="product-price">XAF <?= number_format($p['price'], 2) ?></div>
      <div class="product-stock <?= $p['stock'] <= 5 ? 'low-stock' : '' ?>">
        Stock: <?= $p['stock'] ?>
      </div>
      <form method="POST" class="add-cart-form">
        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
        <input type="number" name="quantity" value="1" min="1"
               max="<?= $p['stock'] ?>" class="qty-input">
        <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm">
          Add to Cart
        </button>
      </form>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

</body>
</html>
