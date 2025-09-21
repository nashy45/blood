<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ./login.php');
    exit;
}
if ($_SESSION['role'] !== 'donor') {
    header('Location: ./dashboard.php?error=access');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate Blood</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
      :root{
        --brand:#dc3545; --brand-2:#f06272; --ink:#222; --muted:#6c757d; --card:#ffffff;
        --ring: rgba(220,53,69,.15); --line:#f0f0f0; --chip:#ffd6db;
      }
      body{ font-family:'Inter',sans-serif; background:linear-gradient(160deg,#fff 0%,#f8faff 50%,#ffeef1 100%); min-height:100vh; }
      .shell{ max-width:720px; margin:28px auto 44px; padding:0 14px; }
      .glass{ backdrop-filter:blur(10px); background:rgba(255,255,255,.86); border:1px solid rgba(255,255,255,.7); box-shadow:0 12px 44px rgba(0,0,0,.06); border-radius:16px; }
      .head{ text-align:center; padding:18px 22px; border-bottom:1px solid var(--line); }
      .head-title{ display:inline-flex; align-items:center; gap:10px; font-weight:800; font-size:24px; color:var(--brand); margin:0; letter-spacing:.2px; }
      .pills{ margin-top:8px; display:flex; gap:8px; flex-wrap:wrap; justify-content:center; }
      .pill{ display:inline-flex; align-items:center; gap:6px; padding:6px 10px; border-radius:999px; background:#fff; border:1px solid var(--chip); color:var(--brand); font-weight:600; font-size:12px; }
      .body{ padding:20px; }
      .card-elev{ border:1px solid var(--line); border-radius:14px; background:var(--card); box-shadow:0 10px 26px rgba(0,0,0,.06); }
      .section-title{ font-weight:700; margin-bottom:12px; color:var(--ink); }
      .form-label{ font-weight:600; }
      .form-control, .form-select{ border-radius:10px; border:1px solid #e6e6e6; }
      .form-control:focus{ border-color:var(--brand); box-shadow:0 0 0 3px var(--ring); }
      .input-group-text{ border-color:#e6e6e6; }
      .blood-grid{ display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:10px; }
      @media (max-width:768px){ .blood-grid{ grid-template-columns:repeat(3,minmax(0,1fr)); } }
      @media (max-width:576px){ .blood-grid{ grid-template-columns:repeat(2,minmax(0,1fr)); } }
      .blood-item input{ display:none; }
      .blood-item label{ display:block; text-align:center; padding:12px 0; border:1px solid #e9e9e9; border-radius:10px; cursor:pointer; font-weight:700; color:#333; background:#fff; transition:all .2s ease; }
      .blood-item label:hover{ transform:translateY(-1px); box-shadow:0 6px 14px rgba(0,0,0,.06); }
      .blood-item input:checked + label{ border-color:var(--brand); box-shadow:0 0 0 3px var(--ring); color:var(--brand); }
      .helper{ color:var(--muted); font-size:13px; }
      .btn-danger{ font-weight:700; padding:12px 16px; border-radius:10px; background:var(--brand); border-color:var(--brand); }
      .btn-danger:hover{ background:#c32f3e; border-color:#c32f3e; }
      .btn-danger:focus{ box-shadow:0 0 0 3px var(--ring); }
      .btn-danger .spinner-border{ width:1rem; height:1rem; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    <div class="container mt-3">
      <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        <div class="alert alert-success">Donation recorded successfully.</div>
      <?php elseif (isset($_GET['status']) && $_GET['status'] === 'insufficient'): ?>
        <div class="alert alert-danger">Not enough inventory available.</div>
      <?php elseif (isset($_GET['status']) && $_GET['status'] === 'error'): ?>
        <div class="alert alert-danger">An error occurred. Please try again. <?php if (isset($_GET['code'])) echo '<small class="text-muted">[' . htmlspecialchars($_GET['code']) . ']</small>'; ?></div>
      <?php elseif (isset($_GET['status']) && $_GET['status'] === 'access'): ?>
        <div class="alert alert-warning">Access denied for your role.</div>
      <?php endif; ?>
    </div>
    <div class="shell">
      <div class="glass">
        <div class="head">
          <h2 class="head-title"><i class="bi bi-droplet-fill"></i> Donate Blood</h2>
          <div class="pills">
            <span class="pill"><i class="bi bi-shield-check"></i> Secure</span>
            <span class="pill"><i class="bi bi-lightning-charge"></i> Fast</span>
            <span class="pill"><i class="bi bi-heart-fill"></i> Impactful</span>
          </div>
        </div>
        <div class="body">
          <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
              <div class="card-elev p-4 p-md-5">
                <h5 class="section-title mb-3">Donation Details</h5>
                <form action="../php/donate.php" method="POST" class="needs-validation" novalidate id="donateForm">
                  <div class="mb-3">
                    <label class="form-label">Select Blood Group</label>
                    <div class="blood-grid">
                      <?php $types = ['A+','A-','B+','B-','AB+','AB-','O+','O-']; foreach ($types as $idx => $bg): $id = 'bg_' . $idx; ?>
                        <div class="blood-item">
                          <input type="radio" id="<?php echo $id; ?>" name="blood_group" value="<?php echo $bg; ?>" required>
                          <label for="<?php echo $id; ?>"><?php echo $bg; ?></label>
                        </div>
                      <?php endforeach; ?>
                    </div>
                    <div class="invalid-feedback">Please select your blood group.</div>
                  </div>

                  <div class="mb-3">
                    <label for="units" class="form-label">Units to Donate</label>
                    <div class="input-group">
                      <span class="input-group-text">Units</span>
                      <input type="number" id="units" name="units" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="helper mt-1">Typically 1 unit ≈ 450ml</div>
                    <div class="invalid-feedback">Enter a valid number of units.</div>
                  </div>

                  <button id="submitBtn" type="submit" class="btn btn-danger w-100">
                    <span class="btn-label">Submit Donation</span>
                    <span class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center helper mt-3">After submitting, the inventory updates automatically. View totals on the <a class="link-danger fw-semibold" href="./inventory.php">Inventory</a> page.</div>
    </div>
    <script>
    // Simple client-side validation
    (function(){
      const forms = document.querySelectorAll('.needs-validation');
      Array.from(forms).forEach(form => {
        form.addEventListener('submit', function (event) {
          if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
          }
          form.classList.add('was-validated');
        }, false);
      });
    })();

    // Submit button loading state
    (function(){
      const form = document.getElementById('donateForm');
      const btn = document.getElementById('submitBtn');
      const spinner = btn.querySelector('.spinner-border');
      const label = btn.querySelector('.btn-label');
      if (form && btn && spinner && label) {
        form.addEventListener('submit', function(e){
          if (form.checkValidity()) {
            btn.setAttribute('disabled', 'disabled');
            spinner.classList.remove('d-none');
            label.textContent = 'Submitting...';
          }
        });
      }
    })();
    </script>
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
