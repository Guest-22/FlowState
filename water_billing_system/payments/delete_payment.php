<?php
include '../session.php';
checkRole(['Admin']); // Only Admins can delete payments
require_once 'payment_service.php';

$message = null;

// Get payment_id from query string
if (!isset($_GET['id'])) {
  die("Payment ID not provided.");
}
$payment_id = intval($_GET['id']);

// Fetch existing payment info
$payment = getPaymentById($payment_id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (deletePayment($payment_id)) {
    $message = "<div class='alert success'>Payment deleted successfully.</div>";
  } else {
    $message = "<div class='alert error'>Error: Failed to delete payment.</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | Delete Payment</title>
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
      <h2>Delete Payment</h2>

      <!-- Feedback message -->
      <?php if ($message) echo $message; ?>

      <?php if ($payment): ?>
        <div class="warning">
          <strong>Warning:</strong> You are about to permanently delete this payment record.
        </div>

        <form action="delete_payment.php?id=<?php echo $payment_id; ?>" method="POST" class="form-box">

          <!-- Payment Information Card -->
          <div class="form-card">
            <h3>Payment Information</h3>
            <p><strong>Payment ID:</strong> <?php echo htmlspecialchars($payment['payment_id']); ?></p>
            <p><strong>Bill ID:</strong> <?php echo htmlspecialchars($payment['bill_id']); ?></p>
            <p><strong>Amount Paid:</strong> ₱<?php echo number_format($payment['amount_paid'], 2); ?></p>
            <p><strong>Method:</strong> <?php echo htmlspecialchars($payment['method']); ?></p>
            <p><strong>Payment Date/Time:</strong>
              <?php echo date("F j, Y | g:i A", strtotime($payment['payment_datetime'])); ?>
            </p>
            <p><strong>Recorded By:</strong> <?php echo htmlspecialchars($payment['recorded_by']); ?></p>
            <div class="form-actions">
              <button type="submit" onclick="return confirm('Are you sure you want to delete this payment?');">
                Delete Payment
              </button>
            </div>
          </div>
        </form>
      <?php else: ?>
        <div class="alert error">Payment not found.</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    <?php include '../includes/footer.php'; ?>
  </div>
</body>

</html>