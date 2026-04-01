<?php
require_once 'header.php';

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

// Calculate total
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

$error = '';

// Process checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_checkout'])) {

    // Check stock again before saving
    foreach ($cart as $pid => $item) {
        $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row || $row['stock'] < $item['qty']) {
            $error = "Not enough stock for: " . htmlspecialchars($item['name']);
            break;
        }
    }

    if ($error === '') {
        // Insert sale record
        $stmt = $pdo->prepare("INSERT INTO sales (cashier_id, total) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user']['id'], $total]);
        $saleId = $pdo->lastInsertId();

        // Insert sale items & reduce stock
        foreach ($cart as $pid => $item) {
            $stmt = $pdo->prepare(
                "INSERT INTO sale_items (sale_id, product_id, quantity, price) VALUES (?,?,?,?)"
            );
            $stmt->execute([$saleId, $pid, $item['qty'], $item['price']]);

            $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?")
                ->execute([$item['qty'], $pid]);
        }

        // Clear cart
        $_SESSION['cart'] = [];

        header("Location: receipt.php?sale_id=$saleId");
        exit;
    }
}
?>

<div class="container">
  <div class="page-header">
    <h2> Checkout</h2>
    <a href="cart.php" class="btn btn-secondary">← Back to Cart</a>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="checkout-layout">
    <!-- Order Summary -->
    <div class="checkout-summary">
      <h3>Order Summary</h3>
      <div class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
          </thead>
          <tbody>
            <?php foreach ($cart as $item): ?>
            <tr>
              <td><?= htmlspecialchars($item['name']) ?></td>
              <td><?= $item['qty'] ?></td>
              <td>XAF <?= number_format($item['price'], 2) ?></td>
              <td>XAF <?= number_format($item['price'] * $item['qty'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="3"><strong>Total</strong></td>
              <td><strong>XAF <?= number_format($total, 2) ?></strong></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <!-- Confirm Payment -->
    <div class="checkout-confirm">
      <h3>Payment</h3>
      <div class="payment-box">
        <div class="payment-method">
          <span> Cash</span>
          <span class="payment-selected">Selected</span>
        </div>
        <div class="total-large">
          XAF <?= number_format($total, 2) ?>
        </div>
        <form method="POST">
          <button type="submit" name="confirm_checkout" class="btn btn-primary btn-full btn-large">
             Confirm & Complete Sale
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>
