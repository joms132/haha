<?php
include "../config/db.php";
include "../auth/session.php";

if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'KITCHEN') {
  header("Location: ../index.php");
  exit;
}

// Get pending orders with safe query
$orders = [];
$result = $conn->query("SELECT * FROM `orders` WHERE status != 'COMPLETED' ORDER BY created_at DESC");
if ($result) {
  while ($row = $result->fetch_assoc()) {
    $items_result = $conn->query("SELECT p.name, od.quantity FROM `order_detail` od JOIN `product` p ON od.product_id = p.id WHERE od.order_id = {$row['id']}");
    $items = [];
    if ($items_result) {
      while ($item = $items_result->fetch_assoc()) {
        $items[] = $item;
      }
    }
    $row['items'] = $items;
    $orders[] = $row;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kitchen Display - BBQ Heaven 🔥</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <meta http-equiv="refresh" content="15">
  <style>
    body { background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460); color: white; font-family: 'Arial Black', sans-serif; }
    .order-card { border-left: 8px solid #ff6b6b; animation: pulse 2s infinite; backdrop-filter: blur(10px); }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.7; } }
    .status-badge { font-weight: bold; font-size: 1.1em; }
    .kitchen-container { max-width: 1400px; margin: 0 auto; }
    .order-item { background: rgba(255,255,255,0.1); border-radius: 8px; margin: 5px 0; padding: 8px; }
  </style>
</head>
<body>
  <div class="kitchen-container py-5 px-3">
    <div class="text-center mb-5">
      <h1 class="display-3 fw-bold text-warning mb-3"><i class="bi bi-fire"></i> KITCHEN 🔥</h1>
      <h2 class="text-white-50 mb-4"><i class="bi bi-shop"></i> BBQ Heaven Orders (<?=count($orders)?>)</h2>
      <div class="btn-group">
        <a href="../index.php" class="btn btn-outline-light btn-lg"><i class="bi bi-house"></i> Home</a>
        <button class="btn btn-warning btn-lg" onclick="window.location.reload()"><i class="bi bi-arrow-clockwise"></i> Refresh</button>
      </div>
    </div>

    <?php if (empty($orders)): ?>
      <div class="text-center py-10">
        <i class="bi bi-check-circle-fill display-1 text-success mb-4"></i>
        <h3 class="text-white-50">No pending orders! 👏</h3>
        <p class="lead text-muted">Great job team!</p>
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($orders as $order): ?>
        <div class="col-lg-4 col-md-6">
          <div class="card order-card bg-dark bg-gradient text-white shadow-lg h-100">
            <div class="card-header bg-danger border-0">
              <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold">Order #<?=$order['id']?></h4>
                <span class="badge status-badge bg-warning text-dark fs-6">₱<?=number_format($order['total_amount'] ?? 0, 2)?></span>
              </div>
              <small class="text-white-50"><?=date('M j, H:i', strtotime($order['created_at']))?></small>
            </div>
            <div class="card-body p-4">
              <span class="badge fs-6 mb-3 d-block <?=$order['status'] === 'PAID' ? 'bg-success' : 'bg-warning'?>">
                <?=strtoupper($order['status'])?>
              </span>
              
              <?php if (!empty($order['items'])): ?>
                <h6 class="fw-bold mb-3 border-bottom pb-2">Items:</h6>
                <?php foreach ($order['items'] as $item): ?>
                  <div class="order-item">
                    <strong><?=$item['name']?></strong> ×<?=$item['quantity']?>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <p class="text-muted">Items loading...</p>
              <?php endif; ?>
            </div>
            <div class="card-footer bg-dark border-0 pt-0">
              <button class="btn btn-success btn-sm w-100" onclick="markComplete(<?=$order['id']?>)">
                <i class="bi bi-check-lg"></i> Mark Complete
              </button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <script>
    function markComplete(orderId) {
      if (confirm('Mark order #' + orderId + ' as COMPLETED?')) {
        fetch('../api/complete_order.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify({order_id: orderId})
        }).then(() => location.reload());
      }
    }
  </script>
</body>
</html>
