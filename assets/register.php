<?php
// assets/register.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Registration - Blood Bank</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; }
    .card { border: none; border-radius: 14px; overflow: hidden; max-width: 1000px; margin: 30px auto; box-shadow: 0 6px 18px rgba(0,0,0,0.08); }
    .card-left { background: linear-gradient(135deg, #dc3545, #ff4b5c); color: #fff; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 40px 20px; }
    .card-left h2 { font-weight: 700; font-size: 26px; }
    .card-left p { font-size: 14px; margin-top: 10px; opacity: 0.95; }
    .card-left img { max-width: 60%; margin-top: 20px; }
    .card-right { background: #fff; padding: 40px 30px; }
    .btn-danger { border-radius: 8px; font-size: 16px; font-weight: 600; padding: 12px; transition: 0.3s; }
    .btn-danger:hover { background-color: #bb2d3b; }
    .login-link { text-align: center; margin-top: 20px; font-size: 14px; }
    .login-link a { color: #dc3545; text-decoration: none; font-weight: 600; }
    .login-link a:hover { color: #bb2d3b; text-decoration: underline; }
  </style>
</head>
<body>
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="card shadow-lg">
  <div class="row g-0 flex-lg-row flex-column">
    <div class="col-lg-5 card-left d-flex flex-column justify-content-center align-items-center">
      <h2>Welcome to Blood Bank</h2>
      <p>Every drop counts. Join us today and help save lives.</p>
      <img src="https://cdn-icons-png.flaticon.com/512/2966/2966327.png" alt="Blood Donation Illustration">
    </div>

    <div class="col-lg-7 card-right">
      <h3 class="mb-4 fw-bold text-center">Create Your Account</h3>
      <form action="../php/register.php" method="POST">
        <div class="mb-3">
          <label for="name" class="form-label">Full Name</label>
          <input type="text" id="name" name="name" class="form-control rounded-3" placeholder="Enter your name" required>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" id="email" name="email" class="form-control rounded-3" placeholder="Enter your email" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" id="password" name="password" class="form-control rounded-3" placeholder="Create a password" required>
        </div>
        <div class="mb-3">
          <label for="role" class="form-label">Register As</label>
          <select id="role" name="role" class="form-select rounded-3" required>
            <option value="donor">Donor</option>
            <option value="recipient">Recipient</option>
          </select>
        </div>
        <button type="submit" class="btn btn-danger w-100">Sign Up</button>
      </form>
      <div class="login-link">
        Already have an account? <a href="login.php">Login</a>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
