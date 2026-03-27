<?php 
include "../config/db.php"; 
session_start(); 
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'CUSTOMER') {
  header("Location: ../index.php");
  exit;
}

$products_result = $conn->query("SELECT * FROM product WHERE isActive=1");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu - BBQ Heaven 🔥</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../style.css" rel="stylesheet">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-lg">
    <div class="container">
      <a class="navbar-brand fw-bold fs-4" href="../index.php">
        <i class="bi bi-fire text-danger me-2 fs-3"></i>BBQ Heaven
      </a>
      <div class="navbar-nav ms-auto">
        <span class="nav-link pe-3">
          👋 <?=htmlspecialchars($_SESSION['user']['name'] ?? 'Customer')?>
        </span>
        <a class="nav-link position-relative" href="customer/checkout.php">
          <i class="bi bi-cart3 fs-4"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count">
            0
          </span>
        </a>
        <a class="nav-link" href="../auth/logout.php">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      </div>
    </div>
  </nav>

  <div class="container py-5 my-5">
    <!-- Hero Section -->
    <div class="hero-section mb-5 text-white text-center floating">
      <h1 class="hero-title mb-4">Delicious BBQ Menu</h1>
      <p class="lead fs-4 mb-0">Fresh, smoky, irresistible flavors</p>
      <div class="mt-4">
        <span class="badge fs-6 bg-white text-dark px-3 py-2 me-2 mb-2">Free Delivery</span>
        <span class="badge fs-6 bg-warning px-3 py-2 me-2 mb-2">Fast 30 min</span>
      </div>
    </div>

    <div class="row g-4 mb-5">
      <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2 class="h1 fw-bold text-white mb-0">
            <i class="bi bi-grid-fill me-3"></i>Our Menu
          </h2>
          <div class="cart-total-badge">
            <span class="badge bg-white text-dark fs-5 px-4 py-2 rounded-pill shadow-sm" id="cart-total">
              ₱0
            </span>
          </div>
        </div>
      </div>
      
      <?php if ($products_result && $products_result->num_rows > 0): ?>
        <?php while($p = $products_result->fetch_assoc()): ?>
        <div class="col-lg-4 col-md-6">
          <div class="card product-card h-100">
            <div class="position-relative overflow-hidden">

              <img src="../images/<?= $p['image'] ?: '653689833_1593784955182881_5736693308322015095_n.jpg' ?>" alt="<?=$p['name']?>" class="product-img w-100 card-img-top">

              <div class="position-absolute top-3 end-3">
                <span class="badge bg-warning text-dark fw-bold fs-6 px-3 py-1 rounded-pill">
                  New
                </span>
              </div>
            </div>
            <div class="card-body p-4 text-center">
              <h4 class="card-title fw-bold mb-3"><?=$p['name']?></h4>
              <div class="price-badge mb-4 shadow">
                ₱<?=number_format($p['price'], 2)?>
              </div>
              <button class="btn btn-warning btn-lg w-100 fw-bold rounded-pill py-3 shadow-lg" onclick="addToCart(<?=$p['product_id']?>, '<?=$p['name']?>', <?=$p['price']?>)">
                <i class="bi bi-cart-plus-fill me-2"></i>Add to Cart
              </button>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="text-center py-5">
            <i class="bi bi-emoji-frown display-1 text-muted mb-4"></i>
            <h3 class="text-white mb-3">Menu is Empty</h3>
            <p class="text-muted lead mb-4">Admin needs to add products first</p>
            <a href="../index.php" class="btn btn-outline-warning btn-lg rounded-pill">
              <i class="bi bi-arrow-left me-2"></i>Back Home
            </a>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Image credits or footer -->
    <div class="text-center mt-5 pt-5">
      <small class="text-white opacity-75">Photos from BBQ Heaven collection</small>
    </div>
  </div>

  <script>
let cart = JSON.parse(localStorage.getItem('cart') || '[]');

function addToCart(id, name, price) {
  // Find existing item
  const existing = cart.find(item => item.id === id);
  if (existing) {
    existing.qty += 1;
  } else {
    cart.push({id, name, price, qty: 1});
  }
  
  localStorage.setItem('cart', JSON.stringify(cart));
  updateCartDisplay();
  
  // Feedback animation
  const btn = event.target.closest('button');
  btn.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>Added!';
  btn.classList.add('btn-success');
  setTimeout(() => {
    btn.classList.remove('btn-success');
    btn.innerHTML = '<i class="bi bi-cart-plus-fill me-2"></i>Add to Cart';
  }, 1000);
}

function updateCartDisplay() {
  const count = cart.reduce((sum, item) => sum + item.qty, 0);
  const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
  
  document.getElementById('cart-count').textContent = count;
  document.getElementById('cart-total').textContent = '₱' + total.toFixed(0);
  
  // Animate badge
  const badge = document.querySelector('#cart-count');
  badge.style.transform = 'scale(1.3)';
  setTimeout(() => badge.style.transform = 'scale(1)', 200);
}

// Initial load
document.addEventListener('DOMContentLoaded', updateCartDisplay);
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
