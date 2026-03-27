<!DOCTYPE html>
<html>
<head>
<title>BBQ Heaven Enterprise</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-gradient" style="background: linear-gradient(135deg, #ff9a56 0%, #ff6b35 100%); min-height:100vh;">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 col-xl-5">
      <div class="card shadow-lg border-0">
        <div class="card-body p-5">
          <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-warning mb-3"><i class="bi bi-fire"></i> BBQ Heaven</h1>
            <p class="lead text-muted">Order your favorite BBQ now!</p>
          </div>

          <?php 
          session_start();
          if (isset($_SESSION['error'])) {
              echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                      ' . htmlspecialchars($_SESSION['error']) . '
                      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>';
              unset($_SESSION['error']);
          }
          if (isset($_GET['error'])) {
              // Handle specific errors if needed
          }
          ?>

          <!-- Login Form -->
          <form method="POST" action="auth/login.php">
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control form-control-lg" required>
            </div>
            <div class="mb-4">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control form-control-lg" required>
            </div>
            <button type="submit" class="btn btn-lg btn-warning w-100 mb-3 fw-bold">
              <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
          </form>

          <!-- Register Link -->
          <div class="text-center">
            <p class="text-muted">New customer?</p>
            <a href="auth/register_form.php" class="btn btn-outline-primary btn-lg w-100">
              <i class="bi bi-person-plus"></i> Register
            </a>

          </div>

          <!-- Quick Links -->
          <hr class="my-4">
          <div class="row g-2 text-center">
            <div class="col-6">
              <a href="admin/create_qr.php" class="btn btn-outline-success btn-sm w-100" target="_blank">
                <i class="bi bi-qr-code-scan"></i><br>QR Codes
              </a>
            </div>
            <div class="col-6">
              <a href="customer/menu.php" class="btn btn-outline-info btn-sm w-100">
                <i class="bi bi-cart"></i><br>Menu
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
