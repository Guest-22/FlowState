<?php
include '../session.php';
checkRole(['Staff', 'Admin']);
require_once 'payment_service.php';

$payments = getAllPayments();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | Manage Payments</title>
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
      <h2>Manage Payments</h2>
      <a href="add_payment.php" class="btn">Add New Payment</a>
      <table class="default-table">
        <thead>
          <tr>
            <th>Payment ID</th>
            <th>Bill ID</th>
            <th>Amount Paid</th>
            <th>Method</th>
            <th>Payment Date/Time</th>
            <th>Recorded By</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($payments as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['payment_id']) ?></td>
              <td><?= htmlspecialchars($p['bill_id']) ?></td>
              <td><?= htmlspecialchars($p['amount_paid']) ?></td>
              <td><?= htmlspecialchars($p['method']) ?></td>
              <td><?= htmlspecialchars($p['payment_datetime']) ?></td>
              <td><?= htmlspecialchars($p['recorded_by']) ?></td>
              <td>
                <?php if ($_SESSION['role'] === 'Admin'): ?>
                  <a href="delete_payment.php?id=<?= $p['payment_id'] ?>" onclick="return confirm('Delete this payment?')">Delete</a>
                <?php else: ?>
                  <span style="color:gray; cursor:not-allowed;">Disabled</span>
                <?php endif; ?>
              </td>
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