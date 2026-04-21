<?php
include '../session.php';
checkRole(['Staff']); // restrict to staff

require_once '../users/user_service.php';
require_once '../readings/reading_service.php';
require_once '../rates/rate_service.php';
require_once '../payments/payment_service.php';
require_once '../bills/bill_service.php';

// Fetch metrics.
$pending_readings = getPendingReadings();
$unpaid_bills = getUnpaidBills();
$overdue_bills = getOverdueBills(); 
$payments_today = getPaymentsTodayByStaff(); 
$customers_to_call = getUnpaidOverdueBills();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | Staff Dashboard</title>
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
          <h3>Pending Meter Readings</h3>
          <p><?= $pending_readings ?></p>
        </div>
        <div class="card orange">
          <h3>Unpaid Bills</h3>
          <p><?= $unpaid_bills ?></p>
        </div>
        <div class="card red">
          <h3>Overdue Bills</h3>
          <p><?= $overdue_bills ?></p>
        </div>
        <div class="card teal">
          <h3>Payments Processed Today</h3>
          <p><?= $payments_today ?></p>
        </div>
        <div class="card purple">
          <h3>Customers to Call</h3>
          <p><?= $customers_to_call ?></p>
        </div>
      </div>
    </div>
  </div>

  <div class="footer">
    <?php include '../includes/footer.php'; ?>
  </div>
</body>

</html>