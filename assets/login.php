<?php
// assets/login.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Login - Blood Bank</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; }
    .card { border: none; border-radius: 14px; max-width: 400px; margin: 50px auto; box-shadow: 0 6px 18px rgba(0,0,0,0.08); overflow: hidden; }
    .card-header { background-color: #dc3545; color: #fff; text-align: center; padding: 30px 20px; }
    .card-header h2 { margin: 0; font-size: 24px; font-weight: 600; }
    .card-header p { margin-top: 6px; font-size: 14px; opacity: 0.9; }
    .card-body { padding: 30px 25px; }
    .form-control { border-radius: 8px; border: 1px solid #ddd; padding: 12px 14px; font-size: 14px; margin-bottom: 15px; }
    .form-control:focus { border-color: #dc3545; box-shadow: 0 0 0 0.15rem rgba(220,53,69,0.25); }
    .btn-danger { width: 100%; border-radius: 8px; font-size: 16px; font-weight: 600; padding: 12px; border: none; transition: 0.3s; }
    .btn-danger:hover { background-color: #bb2d3b; }
    .forgot-pass { text-align: right; margin-bottom: 20px; }
    .forgot-pass a { font-size: 13px; color: #dc3545; text-decoration: none; }
    .forgot-pass a:hover { text-decoration: underline; }
    .extra-links { text-align: center; margin-top: 15px; font-size: 14px; }
    .extra-links a { color: #dc3545; text-decoration: none; font-weight: 600; }
    .extra-links a:hover { text-decoration: underline; color: #bb2d3b; }
    .alert { font-size: 14px; text-align: center; margin-bottom: 15px; border-radius: 8px; padding: 10px; }
  </style>
</head>
<body>
  <?php include __DIR__ . '/includes/navbar.php'; ?>
  <div class="card shadow-lg">
    <div class="card-header">
      <h2>User Login</h2>
      <p>Enter your credentials to access your account</p>
    </div>
    <div class="card-body">
      <?php if (isset($_GET['registered']) && $_GET['registered'] === 'success'): ?>
        <div class="alert alert-success">🎉 Registration successful! Please log in.</div>
      <?php endif; ?>
      <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid'): ?>
        <div class="alert alert-danger">Invalid email or password.</div>
      <?php endif; ?>
      <form action="../php/login.php" method="POST">
        <input type="email" class="form-control" name="email" placeholder="Email" required>
        <input type="password" class="form-control" name="password" placeholder="Password" required>
        <div class="forgot-pass">
          <a href="forgot_password.php">Forgot Password?</a>
        </div>
        <button type="submit" class="btn btn-danger">Login</button>
      </form>
      <div class="extra-links">
        Don’t have an account? <a href="register.html">Sign up</a>
      </div>
    </div>
  </div>
  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
