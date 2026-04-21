<?php
include '../session.php';
checkRole(['Admin']);
require_once '../users/user_service.php';
require_once '../readings/reading_service.php';
require_once '../rates/rate_service.php';
require_once '../payments/payment_service.php';
require_once '../bills/bill_service.php';

$total_customers = getTotalCustomers();
$pending_accounts = getPendingAccounts();
$total_bills = getTotalBills();
$unpaid_overdue = getUnpaidOverdueBills();
$total_payments = getTotalPayments();
$active_rate = getActiveRate()['rate_per_unit'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | Admin Dashboard</title>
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
          <h3>Total Customers</h3>
          <p><?= $total_customers ?></p>
        </div>
        <div class="card orange">
          <h3>Pending Accounts</h3>
          <p><?= $pending_accounts ?></p>
        </div>
        <div class="card green">
          <h3>Total Bills Issued</h3>
          <p><?= $total_bills ?></p>
        </div>
        <div class="card red">
          <h3>Unpaid/Overdue Bills</h3>
          <p><?= $unpaid_overdue ?></p>
        </div>
        <div class="card teal">
          <h3>Total Payments Received</h3>
          <p>₱<?= number_format($total_payments, 2) ?></p>
        </div>
        <div class="card purple">
          <h3>Active Rate</h3>
          <p>₱<?= number_format($active_rate, 2) ?> per unit</p>
        </div>
      </div>
    </div>
  </div>

  <div class="footer">
    <?php include '../includes/footer.php'; ?>
  </div>
</body>

</html>