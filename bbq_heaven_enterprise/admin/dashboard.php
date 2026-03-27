<?php
include "../config/db.php";
include "../auth/session.php";

if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'ADMIN') {
  header("Location: ../index.php");
  exit;
}

// Handle POST actions
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['add_product'])) {
    $name = $conn->real_escape_string(trim($_POST['name']));
    $price = (float)$_POST['price'];
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
      $upload_dir = '../images/';
      $image_name = uniqid() . '_' . basename($_FILES['image']['name']);
      $image_path = $upload_dir . $image_name;
      if (move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
        $image = "images/" . $image_name;
      }
    }
    $query = "INSERT INTO `product` (name, price, isActive, image) VALUES ('$name', $price, 1, " . ($image ? "'$image'" : "NULL") . ")";
    if ($conn->query($query)) {
      $message = '<div class="alert alert-success">Product "' . htmlspecialchars($_POST['name']) . '" added' . ($image ? ' with image' : '') . '!</div>';
    } else {
      $message = '<div class="alert alert-danger">Failed to add product: ' . $conn->error . '</div>';
      if ($image && file_exists($image_path)) unlink($image_path);
    }
  }

    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
    if ($id > 0 && $price > 0 && $conn->query("UPDATE `product` SET price = $price WHERE id = $id")) {
      $message = '<div class="alert alert-success">Price updated!</div>';
    } else {
      $message = '<div class="alert alert-danger">Update failed. Check ID/price.</div>';
    }
  } elseif (isset($_POST['delete_product'])) {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    if ($id > 0) {
      $name_result = $conn->query("SELECT name FROM `product` WHERE id = $id");
      $name = $name_result && $name_result->num_rows ? $name_result->fetch_assoc()['name'] : 'Unknown';
      if ($conn->query("DELETE FROM `product` WHERE id = $id")) {
        $message = '<div class="alert alert-success">"'.htmlspecialchars($name).'" deleted!</div>';
      } else {
        $message = '<div class="alert alert-danger">Delete failed.</div>';
      }
    }
  }

function get_safe_count($conn, $query) {
  $result = $conn->query($query);
  if (!$result) return 0;
  $row = $result->fetch_assoc();
  return $row ? (int)$row['c'] : 0;
}

// Stats
$total_orders = get_safe_count($conn, "SELECT COUNT(*) c FROM payments");
$paid_orders = get_safe_count($conn, "SELECT COUNT(*) c FROM payments WHERE status='PAID'");
$customers = get_safe_count($conn, "SELECT COUNT(*) c FROM users WHERE role='CUSTOMER'");
$pending_orders = get_safe_count($conn, "SELECT COUNT(*) c FROM `orders` WHERE status!='COMPLETED'");

// Chart data
$chart_data = [];
$chart_result = $conn->query("SELECT DATE(created_at) d, COUNT(*) c FROM `orders` GROUP BY d ORDER BY d DESC LIMIT 7");
if ($chart_result) {
  while ($row = $chart_result->fetch_assoc()) {
    $chart_data[] = $row;
  }
}

// Products list - reset for safe access
$conn->next_result();
$products_result = $conn->query("SELECT * FROM `product` ORDER BY name ASC");
$products = [];
if ($products_result) {
  while($product = $products_result->fetch_assoc()) {
    $products[] = $product;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - BBQ Heaven 🔥</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gradient py-5">
  <div class="container">
    <nav class="navbar navbar-expand-lg navbar-dark bg-warning shadow-lg mb-5 rounded-3">
      <div class="container-fluid">
        <a class="navbar-brand fw-bold fs-3" href="#">
          <i class="bi bi-fire text-danger me-2"></i>BBQ Admin
        </a>
        <span class="navbar-text text-dark fw-bold">👋 <?=htmlspecialchars($_SESSION['user']['name'] ?? 'Admin')?></span>
      </div>
    </nav>

    <?php if ($message): echo $message; endif; ?>

    <!-- Stats -->
    <div class="row g-4 mb-5">
      <div class="col-md-3"><div class="card h-100 text-center p-4 bg-white shadow">
        <i class="bi bi-receipt fs-1 text-primary mb-3"></i>
        <h2><?=$total_orders?></h2>
        <p class="text-muted">Total Orders</p>
      </div></div>
      <div class="col-md-3"><div class="card h-100 text-center p-4 bg-white shadow">
        <i class="bi bi-check-circle fs-1 text-success mb-3"></i>
        <h2><?=$paid_orders?></h2>
        <p class="text-muted">Paid Orders</p>
      </div></div>
      <div class="col-md-3"><div class="card h-100 text-center p-4 bg-white shadow">
        <i class="bi bi-people fs-1 text-info mb-3"></i>
        <h2><?=$customers?></h2>
        <p class="text-muted">Customers</p>
      </div></div>
      <div class="col-md-3"><div class="card h-100 text-center p-4 bg-white shadow">
        <i class="bi bi-clock fs-1 text-warning mb-3"></i>
        <h2><?=$pending_orders?></h2>
        <p class="text-muted">Pending</p>
      </div></div>
    </div>

    <!-- Add Product -->
    <div class="card shadow mb-5">
      <div class="card-header bg-warning">
        <h5><i class="bi bi-plus-circle"></i> Add Product</h5>
      </div>
      <div class="card-body">
        <form method="POST">

          <div class="row">
            <div class="col-md-4 mb-3">
              <input type="text" name="name" class="form-control" placeholder="Product Name" required>
            </div>
            <div class="col-md-3 mb-3">
              <input type="number" name="price" step="0.01" class="form-control" placeholder="Price ₱" required>
            </div>
            <div class="col-md-3 mb-3">
              <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="col-md-2 mb-3">
              <button type="submit" name="add_product" class="btn btn-success w-100">
                <i class="bi bi-plus-circle"></i> Add
              </button>
            </div>
          </div>

        </form>
      </div>
    </div>

    <!-- Products Table -->
    <div class="card shadow">
      <div class="card-header bg-warning">
        <h5><i class="bi bi-list"></i> Products (<?=count($products)?>)</h5>
      </div>
      <div class="card-body">
        <?php if (empty($products)): ?>
          <div class="text-center py-5">
            <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
            <h5>No products. Add some above!</h5>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead class="table-warning">
                <tr>

<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Actions</th>

                </tr>
              </thead>
              <tbody>
                <?php foreach ($products as $product): ?>

                <tr>
                  <td><?=$product['product_id']?></td>
                  <td><?=$product['image'] ? '<img src="../images/' . htmlspecialchars($product['image']) . '" class="thumb" style="width:50px;height:50px;object-fit:cover;border-radius:4px;">' : 'No image'?></td>
                  <td><?=htmlspecialchars($product['name'])?></td>
                  <td>₱<?=number_format($product['price'],2)?></td>
                  <td>

                    <form method="POST" style="display:inline;" class="me-2">
                      <input type="hidden" name="product_id" value="<?=$product['product_id']?>">
                      <input type="number" name="price" value="<?=$product['price']?>" step="0.01" class="form-control form-control-sm d-inline-block w-auto" style="width:80px;">
                      <button type="submit" name="update_price" class="btn btn-sm btn-primary">Update</button>
                    </form>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete?')">
                      <input type="hidden" name="product_id" value="<?=$product['product_id']?>">
                      <button type="submit" name="delete_product" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
