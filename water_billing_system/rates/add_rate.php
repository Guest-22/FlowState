<?php
include '../session.php';
checkRole(['Admin']);
require_once 'rate_service.php';

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $effective_date = $_POST['effective_date'];
  $rate_per_unit  = $_POST['rate_per_unit'];

  if (addRate($effective_date, $rate_per_unit)) {
    $message = "<div class='alert success'>Rate added successfully.</div>";
  } else {
    $message = "<div class='alert error'>Error: Failed to add rate.</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | Add Rate</title>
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
      <h2>Add New Rate</h2>

      <!-- Feedback message -->
      <?php if ($message) echo $message; ?>

      <form action="add_rate.php" method="POST" class="form-box">

        <!-- Rate Information Card -->
        <div class="form-card">
          <h3>Rate Information</h3>

          <label for="effective_date">Effective Date</label>
          <input type="date" id="effective_date" name="effective_date" required>

          <label for="rate_per_unit">Rate Per Unit</label>
          <input type="number" step="0.01" id="rate_per_unit" name="rate_per_unit" required>
          <div class="form-actions">
            <button type="submit">Add Rate</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    <?php include '../includes/footer.php'; ?>
  </div>
</body>

</html>