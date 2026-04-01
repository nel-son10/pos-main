<?php
require_once 'header.php';

// Remove item from cart
if (isset($_GET['remove'])) {
    $pid = (int)$_GET['remove'];
    unset($_SESSION['cart'][$pid]);
    header('Location: cart.php');
    exit;
}

// Update quantities
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $pid => $qty) {
        $pid = (int)$pid;
        $qty = (int)$qty;
        if ($qty <= 0) {
            unset($_SESSION['cart'][$pid]);
        } else {
            $_SESSION['cart'][$pid]['qty'] = $qty;
        }
    }
    header('Location: cart.php');
    exit;
}

$cart  = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}
?>

<div class="container">
  <div class="page-header">
    <h2> Shopping Cart</h2>
    <a href="products.php" class="btn btn-secondary">← Continue Shopping</a>
  </div>

  <?php if (empty($cart)): ?>
    <div class="empty-state">
      <p>Your cart is empty.</p>
      <a href="products.php" class="btn btn-primary">Browse Products</a>
    </div>
  <?php else: ?>

  <form method="POST">
  <div class="table-wrapper">
    <table class="data-table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Unit Price</th>
          <th>Quantity</th>
          <th>Subtotal</th>
          <th>Remove</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cart as $pid => $item): ?>
        <tr>
          <td><?= htmlspecialchars($item['name']) ?></td>
          <td>XAF <?= number_format($item['price'], 2) ?></td>
          <td>
            <input type="number" name="qty[<?= $pid ?>]"
                   value="<?= $item['qty'] ?>" min="0" class="qty-input">
          </td>
          <td>XAF <?= number_format($item['price'] * $item['qty'], 2) ?></td>
          <td>
            <a href="cart.php?remove=<?= $pid ?>" class="btn-danger-sm"
               onclick="return confirm('Remove this item?')">remove</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="cart-footer">
    <button type="submit" name="update_cart" class="btn btn-secondary">
       Update Cart
    </button>
    <div class="cart-total">
      Total: <strong>XAF <?= number_format($total, 2) ?></strong>
    </div>
    <a href="checkout.php" class="btn btn-primary">Proceed to Checkout →</a>
  </div>
  </form>

  <?php endif; ?>
</div>

</body>
</html>
