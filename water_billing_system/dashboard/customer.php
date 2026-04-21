<?php
include '../session.php';
checkRole(['Customer']); // restrict to customers

require_once '../payments/payment_service.php';
require_once '../bills/bill_service.php';
require_once '../readings/reading_service.php';
require_once '../rates/rate_service.php';

$profile_id = $_SESSION['profile_id']; // customer’s profile ID

// Fetch metrics.
$unpaid_count   = getUnpaidBillsByCustomer($profile_id);
$paid_count     = getPaidBillsByCustomer($profile_id);
$overdue_count  = getOverdueBillsByCustomer($profile_id);
$payment_status = getPaymentStatusByCustomer($profile_id);
$latest_units   = getLatestUnitsConsumed($profile_id);
$active_rate    = getActiveRate()['rate_per_unit'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | Customer Dashboard</title>
  <link rel="stylesheet" href="../assets/css/dashboard.css">
  <link rel="stylesheet" href="../assets/css/summary.css">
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
      <div class="dashboard-cards">
        <div class="card blue">
          <h3>Unpaid Bills</h3>
          <p><?= $unpaid_count ?></p>
        </div>
        <div class="card green">
          <h3>Paid Bills</h3>
          <p><?= $paid_count ?></p>
        </div>
        <div class="card red">
          <h3>Overdue Bills</h3>
          <p><?= $overdue_count ?></p>
        </div>
        <div class="card orange">
          <h3>Payment Status</h3>
          <p><?= $payment_status ?></p>
        </div>
        <div class="card teal">
          <h3>Units Consumed</h3>
          <p><?= $latest_units ?> m³</p>
        </div>
        <div class="card purple">
          <h3>Rate per Unit</h3>
          <p>₱<?= number_format($active_rate, 2) ?> per m³</p>
        </div>
      </div>
    </div>
  </div>

  <div class="footer">
    <?php include '../includes/footer.php'; ?>
  </div>
</body>

</html>