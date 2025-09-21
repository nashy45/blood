<?php
// assets/includes/navbar.php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
$current = basename($_SERVER['PHP_SELF'] ?? '');
$isAuth = isset($_SESSION['user_id']);
function is_active($name, $current) { return $current === $name ? ' active' : ''; }
?>
<nav class="navbar navbar-expand-lg navbar-dark mb-4" style="background-color:#dc3545;">
  <div class="container">
    <a class="navbar-brand" href="<?php echo $isAuth ? './dashboard.php' : './login.php'; ?>">ADOSBOC</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <?php if ($isAuth): ?>
          <li class="nav-item"><a class="nav-link<?php echo is_active('dashboard.php',$current); ?>" href="./dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link<?php echo is_active('donate.php',$current); ?>" href="./donate.php">Donate Blood</a></li>
          <li class="nav-item"><a class="nav-link<?php echo is_active('request.php',$current); ?>" href="./request.php">Request Blood</a></li>
          <li class="nav-item"><a class="nav-link<?php echo is_active('inventory.php',$current); ?>" href="./inventory.php">Inventory</a></li>
          <li class="nav-item"><a class="nav-link" href="../php/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link<?php echo is_active('login.php',$current); ?>" href="./login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link<?php echo is_active('register.php',$current); ?>" href="./register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
