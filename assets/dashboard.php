<?php
session_start();
require_once __DIR__ . '/../php/db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['name'])) {
    header('Location: ./login.html');
    exit;
}

// Metrics
$totalDonors = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='donor'")->fetch_assoc()['total'] ?? 0;
$totalRecipients = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='recipient'")->fetch_assoc()['total'] ?? 0;
$totalBloodUnits = $conn->query("SELECT SUM(units) AS total FROM blood_inventory")->fetch_assoc()['total'] ?? 0;

// Blood inventory by type
$bloodTypes = [];
$bloodQuantities = [];
$result = $conn->query("SELECT blood_group, SUM(units) AS total FROM blood_inventory GROUP BY blood_group");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $bloodTypes[] = $row['blood_group'];
        $bloodQuantities[] = (int)$row['total'];
    }
}

// Recent donations
$recentDonations = $conn->query(
    "SELECT u.name, d.blood_group, d.units, d.donation_date AS created_at
     FROM donations d
     JOIN users u ON u.id = d.donor_id
     ORDER BY d.donation_date DESC
     LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ADOSBOC Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { font-family: 'Inter', sans-serif; background-color: #f9f9f9; }
.navbar { background-color: #dc3545; }
.navbar .navbar-brand, .navbar .nav-link { color: #fff; }
.navbar .nav-link:hover { color: #ffe6e6; }
.card { border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 20px; }
.metric-card h5 { font-weight: 600; margin-bottom: 10px; }
.metric-card p { font-size: 2rem; font-weight: 700; color: #dc3545; margin: 0; }
.table thead { background-color: #dc3545; color: #fff; }
</style>
</head>
<body>

<!-- Top Navigation -->
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container">

  <!-- Welcome Card -->
  <div class="card p-4 text-center mb-4">
    <h2>Welcome to ADOSBOC</h2>
    <p class="lead mt-2">
      Hello, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>!
      You are logged in as <span class="badge bg-danger"><?php echo htmlspecialchars($_SESSION['role']); ?></span>.
    </p>
  </div>

  <!-- Metrics -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card metric-card text-center p-4">
        <h5>Total Donors</h5>
        <p><?php echo (int)$totalDonors; ?></p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card metric-card text-center p-4">
        <h5>Total Recipients</h5>
        <p><?php echo (int)$totalRecipients; ?></p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card metric-card text-center p-4">
        <h5>Total Blood Units</h5>
        <p><?php echo (int)$totalBloodUnits; ?></p>
      </div>
    </div>
  </div>

  <!-- Blood Inventory Chart -->
  <div class="card p-4 mb-4">
    <h4 class="mb-3">Blood Inventory by Type</h4>
    <canvas id="bloodChart" height="100"></canvas>
  </div>

  <!-- Recent Donations Table -->
  <div class="card p-4 mb-5">
    <h4 class="mb-3">Recent Donations</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Donor Name</th>
            <th>Blood Group</th>
            <th>Units</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($recentDonations && $recentDonations->num_rows > 0): ?>
            <?php while ($row = $recentDonations->fetch_assoc()): ?>
              <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['blood_group']); ?></td>
                <td><?php echo (int)$row['units']; ?></td>
                <td><?php echo htmlspecialchars(date('d M Y', strtotime($row['created_at']))); ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center">No recent donations.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Alerts for Contact form -->
  <?php if (isset($_GET['contact']) && $_GET['contact'] === 'sent'): ?>
    <div class="alert alert-success">Your message has been sent. Thank you!</div>
  <?php elseif (isset($_GET['contact']) && $_GET['contact'] === 'error'): ?>
    <div class="alert alert-danger">Unable to send your message. Please try again later.</div>
  <?php endif; ?>

  <!-- Contact Us -->
  <div class="card p-4 mb-5">
    <h4 class="mb-3">Contact Us</h4>
    <p class="text-muted mb-3">Have a question or feedback? Send us a message and we’ll get back to you.</p>
    <form action="../php/contact.php" method="POST" class="row g-3">
      <div class="col-md-6">
        <label for="contact_name" class="form-label">Name</label>
        <input type="text" id="contact_name" name="name" class="form-control" value="<?php echo htmlspecialchars($_SESSION['name'] ?? ''); ?>" required>
      </div>
      <div class="col-md-6">
        <label for="contact_email" class="form-label">Email</label>
        <input type="email" id="contact_email" name="email" class="form-control" placeholder="you@example.com" required>
      </div>
      <div class="col-12">
        <label for="contact_message" class="form-label">Message</label>
        <textarea id="contact_message" name="message" class="form-control" rows="4" placeholder="Write your message here..." required></textarea>
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-danger">Send Message</button>
      </div>
    </form>
  </div>

</div>

<script>
const ctx = document.getElementById('bloodChart').getContext('2d');
const bloodChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($bloodTypes); ?>,
        datasets: [{
            label: 'Blood Units',
            data: <?php echo json_encode($bloodQuantities); ?>,
            backgroundColor: '#dc3545'
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
