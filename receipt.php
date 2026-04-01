<?php
require_once 'header.php';

$saleId = (int)($_GET['sale_id'] ?? 0);
if ($saleId <= 0) {
    header('Location: products.php');
    exit;
}

// Fetch sale
$stmt = $pdo->prepare("
    SELECT s.*, u.username
    FROM sales s
    JOIN users u ON u.id = s.cashier_id
    WHERE s.id = ?
");
$stmt->execute([$saleId]);
$sale = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$sale) {
    header('Location: products.php');
    exit;
}

// Fetch sale items
$stmt = $pdo->prepare("
    SELECT si.*, p.name
    FROM sale_items si
    JOIN products p ON p.id = si.product_id
    WHERE si.sale_id = ?
");
$stmt->execute([$saleId]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
  <div class="page-header">
    <h2>Receipt</h2>
    <div>
      <a href="products.php" class="btn btn-primary">New Sale</a>
      <button onclick="window.print()" class="btn btn-secondary"> Print</button>
    </div>
  </div>

  <div class="receipt-card" id="receipt-area">
    <div class="receipt-header">
      <h2> POS System</h2>
      <p>Official Receipt</p>
      <hr>
    </div>

    <div class="receipt-meta">
      <div><strong>Receipt #:</strong> <?= str_pad($saleId, 6, '0', STR_PAD_LEFT) ?></div>
      <div><strong>Date:</strong> <?= date('d M Y, H:i', strtotime($sale['created_at'])) ?></div>
      <div><strong>Cashier:</strong> <?= htmlspecialchars($sale['username']) ?></div>
    </div>

    <hr>

    <table class="receipt-table">
      <thead>
        <tr>
          <th>Item</th>
          <th>Qty</th>
          <th>Price</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
        <tr>
          <td><?= htmlspecialchars($item['name']) ?></td>
          <td><?= $item['quantity'] ?></td>
          <td>XAF <?= number_format($item['price'], 2) ?></td>
          <td>XAF <?= number_format($item['price'] * $item['quantity'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="3"><strong>TOTAL</strong></td>
          <td><strong>XAF <?= number_format($sale['total'], 2) ?></strong></td>
        </tr>
      </tfoot>
    </table>

    <hr>
    <div class="receipt-footer">
      <p>Thank you for your purchase!</p>
      <p style="font-size:12px;color:#999">Please keep this receipt.</p>
    </div>
  </div>
</div>

<style>
@media print {
  .navbar, .page-header { display: none !important; }
  .receipt-card { box-shadow: none; border: none; }
}
</style>

</body>
</html>
