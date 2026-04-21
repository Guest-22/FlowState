<?php
include '../session.php';
checkRole(['Staff', 'Admin']);
require_once 'payment_service.php';

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $bill_id = $_POST['bill_id'];
  $amount_paid = $_POST['amount_paid'];
  $method = $_POST['method'];
  $payment_datetime = $_POST['payment_datetime'];
  $recorded_by = $_SESSION['user_id'];

  // Verify whether the payment go smoothly.
  if (addPayment($bill_id, $amount_paid, $method, $payment_datetime, $recorded_by)) {
    // Mark the bill as Paid after successful payment.
    markBillAsPaid($bill_id);
    $message = "<div class='alert success'>Payment added successfully.</div>";
  } else {
    $message = "<div class='alert error'>Error: Failed to add payment.</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | Add Payment</title>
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
      <h2>Add New Payment</h2>

      <!-- Feedback message -->
      <?php if ($message) echo $message; ?>

      <form action="add_payment.php" method="POST" class="form-box">

        <!-- Payment Information Card -->
        <div class="form-card">
          <h3>Payment Information</h3>

          <label for="bill_id">Bill ID</label>
          <input type="number" id="bill_id" name="bill_id" required>
          <div id="bill-info" style="margin-top:5px; font-size:0.9em; color:#333;"></div>

          <label for="amount_paid">Amount Paid</label>
          <input type="number" step="0.01" id="amount_paid" name="amount_paid" required>

          <label for="method">Payment Method</label>
          <select id="method" name="method" required>
            <option value="Cash">Cash</option>
            <!-- Future methods can be added here -->
          </select>

          <label for="payment_datetime">Payment Date/Time</label>
          <input type="datetime-local" id="payment_datetime" name="payment_datetime" required>
          <div class="form-actions">
          <button type="submit">Add Payment</button>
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

<script>
  document.getElementById('bill_id').addEventListener('blur', function() {
    const billId = this.value;
    if (billId) {
      fetch('payment_service.php?bill_lookup=' + billId)
        .then(response => response.json())
        .then(data => {
          if (data && data.amount_due) {
            document.getElementById('bill-info').innerHTML =
              "Amount Due: ₱" + data.amount_due + " (" + data.status + ")";
            // Optional: auto-fill amount_paid
            document.getElementById('amount_paid').value = data.amount_due;
          } else {
            document.getElementById('bill-info').innerHTML =
              "<span style='color:red'>Bill not found or already paid.</span>";
          }
        })
        .catch(err => {
          document.getElementById('bill-info').innerHTML =
            "<span style='color:red'>Error fetching bill info.</span>";
        });
    }
  });
</script>