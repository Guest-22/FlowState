<?php
include '../session.php';
checkRole(['Admin']);
require_once 'rate_service.php';

$message = null;

// Get rate_id from query string.
if (!isset($_GET['id'])) {
  die("Rate ID not provided.");
}
$rate_id = intval($_GET['id']);

// Fetch existing rate info.
$rate = getRateById($rate_id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (deleteRate($rate_id)) {
    $message = "<div class='alert success'>Rate deleted successfully.</div>";
  } else {
    $message = "<div class='alert error'>Error: Failed to delete rate.</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | Delete Rate</title>
  <link rel="stylesheet" href="../assets/css/dashboard.css">
  <link rel="stylesheet" href="../assets/css/forms.css">
  <link rel="icon" type="image/ico" href="../assets/images/favicon.ico?v=1">
  <style>
    .alert {
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 4px;
    }

    .alert.success {
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .alert.error {
      background: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    .warning {
      background: #fff3cd;
      color: #856404;
      border: 1px solid #ffeeba;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 4px;
    }
  </style>
</head>

<body>
  <!-- Header -->
  <div class="header">
    <?php include '../includes/header.php'; ?>
  </div>

  <!-- Main layout -->
  <div class="main-layout">
    <!-- Sidebar -->
    <div class="sidebar">
      <?php include '../includes/navbar.php'; ?>
    </div>

    <!-- Content -->
    <div class="content">
      <h2>Delete Rate</h2>

      <!-- Feedback message -->
      <?php if ($message) echo $message; ?>

      <?php if ($rate): ?>
        <div class="warning">
          <strong>Warning:</strong> You are about to permanently delete this rate record.
        </div>

        <form action="delete_rate.php?id=<?php echo $rate_id; ?>" method="POST" class="form-box">

          <!-- Rate Information Card -->
          <div class="form-card">
            <h3>Rate Information</h3>
            <p><strong>Rate ID:</strong> <?php echo htmlspecialchars($rate['rate_id']); ?></p>
            <p><strong>Effective Date:</strong> <?php echo htmlspecialchars($rate['effective_date']); ?></p>
            <p><strong>Rate Per Unit:</strong> <?php echo htmlspecialchars($rate['rate_per_unit']); ?></p>
            <p><strong>Created At:</strong> <?php echo htmlspecialchars($rate['created_at']); ?></p>
            <div class="form-actions">
              <button type="submit" onclick="return confirm('Are you sure you want to delete this rate?');">
                Delete Rate
              </button>
            </div>
          </div>

        </form>
      <?php else: ?>
        <div class="alert error">Rate not found.</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    <?php include '../includes/footer.php'; ?>
  </div>
</body>

</html>