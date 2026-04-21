<?php
include '../session.php';
checkRole(['Admin']);
require_once 'reading_service.php';

$message = null;

// Get reading_id from query string.
if (!isset($_GET['id'])) {
    die("Reading ID not provided.");
}
$reading_id = intval($_GET['id']);

// Fetch existing reading + profile info.
$reading = getReadingById($reading_id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (deleteReading($reading_id)) {
        $message = "<div class='alert success'>Reading deleted successfully.</div>";
    } else {
        $message = "<div class='alert error'>Error: Failed to delete reading.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Flow State | Delete Reading</title>
  <link rel="stylesheet" href="../assets/css/dashboard.css">
  <link rel="stylesheet" href="../assets/css/forms.css">
  <link rel="icon" type="image/ico" href="../assets/images/favicon.ico?v=1">
  <style>
    .alert { padding:10px; margin-bottom:15px; border-radius:4px; }
    .alert.success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
    .alert.error { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }
    .warning { background:#fff3cd; color:#856404; border:1px solid #ffeeba; padding:10px; margin-bottom:15px; border-radius:4px; }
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
      <h2>Delete Reading</h2>

      <!-- Feedback message -->
      <?php if ($message) echo $message; ?>

      <?php if ($reading): ?>
      <div class="warning">
        <strong>Warning:</strong> You are about to permanently delete this reading record.
      </div>

      <form action="delete_reading.php?id=<?php echo $reading_id; ?>" method="POST" class="form-box">

        <!-- Reading Information Card -->
        <div class="form-card">
          <h3>Reading Information</h3>
          <p><strong>Profile ID:</strong> <?php echo htmlspecialchars($reading['profile_id']); ?></p>
          <p><strong>Full Name:</strong> <?php echo htmlspecialchars($reading['full_name']); ?></p>
          <p><strong>Date/Time:</strong> <?php echo htmlspecialchars($reading['reading_datetime']); ?></p>
          <p><strong>Previous Reading:</strong> <?php echo htmlspecialchars($reading['previous_reading']); ?></p>
          <p><strong>Current Reading:</strong> <?php echo htmlspecialchars($reading['current_reading']); ?></p>
          <p><strong>Units Consumed:</strong> <?php echo htmlspecialchars($reading['units_consumed']); ?></p>
        </div>

        <!-- Metadata Card -->
        <div class="form-card">
          <h3>Metadata</h3>
          <p><strong>Recorded By (User ID):</strong> <?php echo htmlspecialchars($reading['recorded_by']); ?></p>
          <p><strong>Created At:</strong> <?php echo htmlspecialchars($reading['created_at']); ?></p>
        </div>

        <!-- Submit button aligned right -->
        <div class="form-actions">
          <button type="submit" onclick="return confirm('Are you sure you want to delete this reading?');">
            Delete Reading
          </button>
        </div>
      </form>
      <?php else: ?>
        <div class="alert error">Reading not found.</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    <?php include '../includes/footer.php'; ?>
  </div>
</body>
</html>