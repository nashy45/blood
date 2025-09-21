<?php
include 'db_connect.php';
$token = $_GET['token'] ?? '';

if (!$token) die("Invalid or missing token.");

$stmt = $conn->prepare("SELECT user_id, expires_at FROM password_resets WHERE token=?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) die("Invalid or expired token.");

$resetData = $result->fetch_assoc();
if (strtotime($resetData['expires_at']) < time()) die("Token expired.");
$userId = $resetData['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password - Blood Bank</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; }
    .card { max-width: 400px; margin: 80px auto; border: none; border-radius: 14px; box-shadow: 0 6px 18px rgba(0,0,0,0.08); }
    .card-header { background-color: #dc3545; color: #fff; text-align: center; padding: 30px 20px; }
    .card-body { padding: 30px 25px; }
    .form-control { border-radius: 8px; border: 1px solid #ddd; padding: 12px 14px; font-size: 14px; margin-bottom: 20px; }
    .btn-danger { width: 100%; border-radius: 8px; font-size: 16px; font-weight: 600; padding: 12px; }
    .extra-links { text-align: center; margin-top: 20px; font-size: 14px; }
    .extra-links a { color: #dc3545; font-weight: 600; text-decoration: none; }
    .extra-links a:hover { text-decoration: underline; color: #bb2d3b; }
  </style>
</head>
<body>
<div class="card shadow-lg">
  <div class="card-header">
    <h2>Reset Password</h2>
    <p>Enter your new password</p>
  </div>
  <div class="card-body">
    <form action="reset_password_process.php" method="POST">
      <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
      <input type="password" name="new_password" class="form-control" placeholder="New Password" required>
      <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
      <button type="submit" class="btn btn-danger">Reset Password</button>
    </form>
    <div class="extra-links">
      <a href="../assets/login.php">Back to Login</a>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
