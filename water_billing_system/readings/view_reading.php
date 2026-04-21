<?php
include '../session.php';
checkRole(['Customer']);
require_once '../readings/reading_service.php';
require_once '../bills/bill_service.php';

$profile_id = $_SESSION['profile_id'];
$readings = getReadingsByCustomer($profile_id); // new method in reading_service.php
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | My Readings</title>
  <link rel="stylesheet" href="../assets/css/dashboard.css">
  <link rel="stylesheet" href="../assets/css/tables.css">
  <link rel="icon" type="image/ico" href="../assets/images/favicon.ico?v=1">
</head>

<body>
  <div class="header">
    <?php include '../includes/header.php'; ?>
  </div>

  <div class="main-layout">
    <div class="sidebar">
      <?php include '../includes/navbar.php'; ?>
    </div>

    <div class="content">
      <h2>My Meter Readings</h2>

      <table class="default-table">
        <thead>
          <tr>
            <th>Reading Date/Time</th>
            <th>Previous Reading</th>
            <th>Current Reading</th>
            <th>Units Consumed</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($readings as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r['reading_datetime']) ?></td>
              <td><?= htmlspecialchars($r['previous_reading']) ?></td>
              <td><?= htmlspecialchars($r['current_reading']) ?></td>
              <td><?= htmlspecialchars($r['units_consumed']) ?> m³</td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

    </div>
  </div>

  <div class="footer">
    <?php include '../includes/footer.php'; ?>
  </div>
</body>

</html>