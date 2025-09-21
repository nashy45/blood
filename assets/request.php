<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ./login.php');
    exit;
}
if ($_SESSION['role'] !== 'recipient') {
    header('Location: ./dashboard.php?error=access');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Blood</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
      body { font-family: 'Inter', sans-serif; background: radial-gradient(1200px 500px at -10% -10%, #fff2f4, transparent 60%), radial-gradient(1000px 400px at 120% -20%, #ffe8ec, transparent 60%), #f7f8fb; }
      .hero { background: linear-gradient(135deg, #dc3545, #f06272); color: #fff; border-radius: 16px; padding: 28px; box-shadow: 0 10px 24px rgba(220,53,69,0.25); }
      .hero h1 { font-weight: 700; font-size: 28px; margin: 0; display:flex; align-items:center; gap:10px; }
      .chip { display:inline-flex; align-items:center; gap:6px; padding:6px 10px; border-radius:999px; background:#fff; border:1px solid #ffd6db; color:#dc3545; font-weight:600; font-size:12px; }
      .left-panel { background: #fff4f5; border-right: 1px solid #ffe1e4; border-radius: 16px 0 0 16px; }
      .left-panel .stat { display:flex; align-items:center; gap:10px; margin-bottom:10px; }
      .left-panel .stat .dot { width:10px; height:10px; border-radius:50%; background:#dc3545; display:inline-block; }
      .card-elev { border: 0; border-radius: 16px; box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
      .form-section-title { font-weight: 600; margin-bottom: 12px; }
      .blood-grid { display:grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 10px; }
      .blood-item input { display:none; }
      .blood-item label { display:block; text-align:center; padding:10px 0; border:1px solid #e6e6e6; border-radius:10px; cursor:pointer; font-weight:600; background:#fff; }
      .blood-item input:checked + label { border-color:#dc3545; box-shadow: 0 0 0 3px rgba(220,53,69,0.15); color:#dc3545; }
      .helper { color:#6c757d; font-size: 13px; }
      .btn-danger { font-weight: 700; padding: 12px 16px; }
      .btn-danger .spinner-border { width: 1rem; height: 1rem; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    <div class="container mt-3">
      <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        <div class="alert alert-success">Request approved and processed.</div>
      <?php elseif (isset($_GET['status']) && $_GET['status'] === 'insufficient'): ?>
        <div class="alert alert-danger">Not enough units available.</div>
      <?php elseif (isset($_GET['status']) && $_GET['status'] === 'notfound'): ?>
        <div class="alert alert-warning">Blood group not found in inventory.</div>
      <?php elseif (isset($_GET['status']) && $_GET['status'] === 'error'): ?>
        <div class="alert alert-danger">An error occurred. Please try again.</div>
      <?php elseif (isset($_GET['status']) && $_GET['status'] === 'access'): ?>
        <div class="alert alert-warning">Access denied for your role.</div>
      <?php endif; ?>
    </div>
    <div class="container mt-4">
      <div class="hero mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
          <div>
            <h1><i class="bi bi-heart-pulse"></i> Request Blood</h1>
            <p>Tell us what you need and we’ll allocate available inventory immediately.</p>
          </div>
          <div class="text-end">
            <span class="chip"><i class="bi bi-shield-check"></i> Safe</span>
            <span class="chip ms-2"><i class="bi bi-lightning-charge"></i> Fast</span>
            <span class="chip ms-2"><i class="bi bi-activity"></i> Reliable</span>
          </div>
        </div>
      </div>

      <div class="row g-4 align-items-stretch">
        <div class="col-lg-5">
          <div class="h-100 p-4 left-panel">
            <h5 class="fw-bold mb-3">How it works</h5>
            <div class="stat"><span class="dot"></span><div>Select blood group and units you need.</div></div>
            <div class="stat"><span class="dot"></span><div>We check current inventory in real time.</div></div>
            <div class="stat"><span class="dot"></span><div>If available, we reserve and notify you instantly.</div></div>
            <hr>
            <div class="helper">Only available stock can be reserved. Try alternative groups if compatible.</div>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="card card-elev h-100">
            <div class="card-body p-4">
              <div class="form-section-title">Request Details</div>
              <form action="../php/request.php" method="POST" class="needs-validation" novalidate id="requestForm">
                <div class="mb-3">
                  <label class="form-label">Select Blood Group</label>
                  <div class="blood-grid">
                    <?php $types = ['A+','A-','B+','B-','AB+','AB-','O+','O-']; foreach ($types as $idx => $bg): $id = 'req_bg_' . $idx; ?>
                      <div class="blood-item">
                        <input type="radio" id="<?php echo $id; ?>" name="blood_group" value="<?php echo $bg; ?>" required>
                        <label for="<?php echo $id; ?>"><?php echo $bg; ?></label>
                      </div>
                    <?php endforeach; ?>
                  </div>
                  <div class="invalid-feedback">Please select a blood group.</div>
                </div>

                <div class="mb-3">
                  <label for="units" class="form-label">Units Needed</label>
                  <div class="input-group">
                    <span class="input-group-text">Units</span>
                    <input type="number" id="units" name="units" class="form-control" min="1" value="1" required>
                  </div>
                  <div class="helper mt-1">Ensure your request matches actual patient need.</div>
                  <div class="invalid-feedback">Enter a valid number of units.</div>
                </div>

                <button id="requestBtn" type="submit" class="btn btn-danger w-100">
                  <span class="btn-label">Submit Request</span>
                  <span class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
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
      const form = document.getElementById('requestForm');
      const btn = document.getElementById('requestBtn');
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
