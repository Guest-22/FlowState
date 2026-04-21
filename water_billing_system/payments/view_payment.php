<?php
include '../session.php';
checkRole(['Customer']); // Only Customers can access.
require_once 'payment_service.php';

// Fetch only the logged-in customer's payments.
$customer_id = $_SESSION['profile_id'];
$payments = getPaymentsByCustomer($customer_id);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | View Payments</title>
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
      <h2>My Payments</h2>
      <table class="default-table">
        <thead>
          <tr>
            <th>Payment ID</th>
            <th>Bill ID</th>
            <th>Amount Paid</th>
            <th>Method</th>
            <th>Payment Date/Time</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($payments as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['payment_id']) ?></td>
              <td><?= htmlspecialchars($p['bill_id']) ?></td>
              <!-- Format amount with peso sign and 2 decimals -->
              <td>₱<?= number_format($p['amount_paid'], 2) ?></td>
              <td><?= htmlspecialchars($p['method']) ?></td>
              <!-- Format datetime to Month Day, Year | 12hr time -->
              <td><?= date("F j, Y | g:i A", strtotime($p['payment_datetime'])) ?></td>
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