<?php
require_once 'header.php';
requireAdmin();

// Date filter
$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to']   ?? date('Y-m-d');

// Total sales summary
$stmt = $pdo->prepare("
    SELECT COUNT(*) AS num_sales, SUM(total) AS revenue
    FROM sales
    WHERE DATE(created_at) BETWEEN ? AND ?
");
$stmt->execute([$from, $to]);
$summary = $stmt->fetch(PDO::FETCH_ASSOC);

// Sales list
$stmt = $pdo->prepare("
    SELECT s.id, s.total, s.created_at, u.username
    FROM sales s
    JOIN users u ON u.id = s.cashier_id
    WHERE DATE(s.created_at) BETWEEN ? AND ?
    ORDER BY s.created_at DESC
");
$stmt->execute([$from, $to]);
$sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Top products
$stmt = $pdo->prepare("
    SELECT p.name, SUM(si.quantity) AS total_qty, SUM(si.quantity * si.price) AS total_revenue
    FROM sale_items si
    JOIN products p ON p.id = si.product_id
    JOIN sales s ON s.id = si.sale_id
    WHERE DATE(s.created_at) BETWEEN ? AND ?
    GROUP BY p.id, p.name
    ORDER BY total_qty DESC
    LIMIT 5
");
$stmt->execute([$from, $to]);
$topProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
  <div class="page-header">
    <h2>📊 Sales Reports</h2>
  </div>

  <!-- Date Filter -->
  <form method="GET" class="filter-form">
    <label>From: <input type="date" name="from" value="<?= $from ?>"></label>
    <label>To: <input type="date" name="to" value="<?= $to ?>"></label>
    <button type="submit" class="btn btn-primary">Filter</button>
  </form>

  <!-- Summary Cards -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-value"><?= (int)$summary['num_sales'] ?></div>
      <div class="stat-label">Total Sales</div>
    </div>
    <div class="stat-card">
      <div class="stat-value">XAF <?= number_format($summary['revenue'] ?? 0, 2) ?></div>
      <div class="stat-label">Total Revenue</div>
    </div>
    <div class="stat-card">
      <div class="stat-value">
        <?php
          $avg = ($summary['num_sales'] > 0)
               ? $summary['revenue'] / $summary['num_sales'] : 0;
          echo 'XAF ' . number_format($avg, 2);
        ?>
      </div>
      <div class="stat-label">Avg. Sale Value</div>
    </div>
  </div>

  <div class="reports-layout">
    <!-- Sales Table -->
    <div>
      <h3>Sales History</h3>
      <?php if (empty($sales)): ?>
        <p class="empty-state">No sales in this period.</p>
      <?php else: ?>
      <div class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Date</th>
              <th>Cashier</th>
              <th>Amount</th>
              <th>Receipt</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($sales as $s): ?>
            <tr>
              <td><?= str_pad($s['id'], 6, '0', STR_PAD_LEFT) ?></td>
              <td><?= date('d M Y H:i', strtotime($s['created_at'])) ?></td>
              <td><?= htmlspecialchars($s['username']) ?></td>
              <td>XAF <?= number_format($s['total'], 2) ?></td>
              <td>
                <a href="receipt.php?sale_id=<?= $s['id'] ?>"
                   class="btn btn-secondary btn-sm">View</a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>

    <!-- Top Products -->
    <div>
      <h3>Top 5 Products</h3>
      <?php if (empty($topProducts)): ?>
        <p class="empty-state">No data.</p>
      <?php else: ?>
      <div class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr><th>Product</th><th>Units Sold</th><th>Revenue</th></tr>
          </thead>
          <tbody>
            <?php foreach ($topProducts as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['name']) ?></td>
              <td><?= $p['total_qty'] ?></td>
              <td>XAF <?= number_format($p['total_revenue'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
