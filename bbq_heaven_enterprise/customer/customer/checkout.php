<?php 
session_start(); 
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'CUSTOMER') {
  header("Location: ../../index.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Checkout - BBQ Heaven</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-warning">
  <div class="container">
    <a class="navbar-brand" href="../menu.php"><i class="bi bi-fire"></i> BBQ Heaven</a>
    <div class="navbar-nav ms-auto">
      <a class="nav-link" href="../../index.php">Home</a>
    </div>
  </div>
</nav>

<div class="container my-5">
  <div class="row">
    <!-- Cart Items -->
    <div class="col-lg-8">
      <div class="card shadow-lg">
        <div class="card-header bg-warning">
          <h4 class="mb-0"><i class="bi bi-basket"></i> Your Cart (<span id="item-count">0</span>)</h4>
        </div>
        <div class="card-body p-0">
          <div id="cart-items" class="list-group list-group-flush"></div>
          <div class="card-footer bg-light border-0">
            <div class="row">
              <div class="col-md-6">
                <h5>Subtotal</h5>
              </div>
              <div class="col-md-6 text-end">
                <h4 class="text-warning mb-0" id="subtotal">₱0.00</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Payment Methods -->
    <div class="col-lg-4">
      <div class="card shadow-lg sticky-top" style="top:20px;">
        <div class="card-header bg-success text-white">
          <h5><i class="bi bi-credit-card"></i> Choose Payment</h5>
        </div>
        <div class="card-body">
          <div class="mb-4">
            <h6 class="text-primary mb-2">Total: <span id="total" class="fs-4 text-warning">₱0.00</span></h6>
          </div>
          
          <!-- PayPal -->
          <button class="btn btn-warning btn-lg w-100 mb-3 fw-bold py-3" onclick="paypalCheckout()">
            <i class="bi bi-paypal me-2"></i> PayPal
          </button>
          
          <!-- GCash -->
          <button class="btn btn-success btn-lg w-100 mb-3 fw-bold py-3" onclick="gcashCheckout()">
            <i class="bi bi-phone me-2"></i> GCash
          </button>
          
          <!-- Card (Stripe-like) -->
          <div class="card bg-light border-warning mb-3">
            <div class="card-header bg-warning text-dark">
              <h6><i class="bi bi-credit-card-2-front"></i> Credit/Debit Card</h6>
            </div>
            <div class="card-body p-3">
              <div class="mb-2">
                <input type="text" id="card-number" class="form-control" placeholder="1234 5678 9012 3456">
              </div>
              <div class="row">
                <div class="col-7">
                  <input type="text" id="card-expiry" class="form-control" placeholder="MM/YY">
                </div>
                <div class="col-5">
                  <input type="text" id="card-cvc" class="form-control" placeholder="CVC">
                </div>
              </div>
              <button class="btn btn-primary btn-lg w-100 mt-3 fw-bold" onclick="cardCheckout()">
                <i class="bi bi-lock"></i> Pay with Card
              </button>
              <small class="text-muted d-block mt-1 text-center">Secure payment • Visa/Mastercard</small>
            </div>
          </div>

          <button class="btn btn-outline-secondary btn-lg w-100" onclick="clearCart()">
            <i class="bi bi-trash"></i> Clear Cart
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
let cart = JSON.parse(localStorage.getItem('cart') || '[]');
updateCart();

function updateCart() {
  document.getElementById('cart-items').innerHTML = cart.map((item, idx) => `
    <div class="list-group-item d-flex justify-content-between align-items-center">
      <div>
        <h6>${item.name}</h6>
        <small>₱${item.price} × ${item.qty}</small>
      </div>
      <div class="text-end">
        <strong>₱${(item.price * item.qty).toFixed(2)}</strong>
        <div class="btn-group btn-group-sm mt-1">
          <button class="btn btn-outline-secondary" onclick="changeQty(${idx}, -1)">−</button>
          <span class="btn btn-outline-light px-3">${item.qty}</span>
          <button class="btn btn-outline-secondary" onclick="changeQty(${idx}, 1)">+</button>
          <button class="btn btn-danger" onclick="removeItem(${idx})">×</button>
        </div>
      </div>
    </div>
  `).join('') || '<div class="list-group-item text-center text-muted p-5"><i class="bi bi-cart-x fs-1 d-block mb-3"></i>Cart empty</div>';

  const subtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
  document.getElementById('subtotal').textContent = '₱' + subtotal.toFixed(2);
  document.getElementById('total').textContent = '₱' + subtotal.toFixed(2);
  document.getElementById('item-count').textContent = cart.reduce((sum, item) => sum + item.qty, 0) || 0;
}

function changeQty(idx, delta) {
  cart[idx].qty = Math.max(1, cart[idx].qty + delta);
  localStorage.setItem('cart', JSON.stringify(cart));
  updateCart();
}

function removeItem(idx) {
  cart.splice(idx, 1);
  localStorage.setItem('cart', JSON.stringify(cart));
  updateCart();
}

function clearCart() {
  if (confirm('Clear cart?')) {
    cart = [];
    localStorage.removeItem('cart');
    updateCart();
  }
}

function paypalCheckout() {
  const total = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
  if (total === 0) return alert('Empty cart');
  
  fetch('../api/paypal_create.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({amount: total.toFixed(2)})
  }).then(r=>r.json()).then(d=>location=d.approval_url).catch(()=>alert('Error'));
}

function gcashCheckout() {
  const total = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
  if (total === 0) return alert('Empty cart');
  
  fetch('../api/paymongo_create.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({amount: total.toFixed(2)})
  }).then(r=>r.json()).then(d=>location=d.checkout_url).catch(()=>alert('Error'));
}

function cardCheckout() {
  // Card form validation
  const cardNum = document.getElementById('card-number').value.replace(/\s/g, '');
  const expiry = document.getElementById('card-expiry').value;
  const cvc = document.getElementById('card-cvc').value;
  
  if (cardNum.length !== 16 || !/^\d{3}$/.test(cvc) || !/^\d{2}\/\d{2}$/.test(expiry)) {
    return alert('Invalid card details');
  }

  // Save cart to session/server for order creation
  fetch('../../api/create_order.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({cart, total: cart.reduce((sum, item) => sum + item.price * item.qty, 0)})
  }).then(r=>r.json()).then(data => {
    if (data.order_id) {
      // Simulate card success
      alert(`✅ Paid with Card! Order #${data.order_id}\nCheck kitchen display.`);
      localStorage.removeItem('cart');
      location = '../menu.php';
    } else {
      alert('Payment failed');
    }
  });
}
</script>
</body>
