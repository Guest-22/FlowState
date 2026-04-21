<?php
include '../session.php';
checkRole(['Staff', 'Admin']);
require_once 'bill_service.php';
require_once '../readings/reading_service.php';
require_once '../rates/rate_service.php';

$message = null;

// Handle "Generate Bills" action (Admins only)
if ($_SESSION['role'] === 'Admin' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_bills'])) {
  // Validate due date input
  if (empty($_POST['due_date'])) {
    $message = "<div class='alert error'>You must select a due date before generating bills.</div>";
  } else {
    $readings = getAllReadings();
    $rate = getActiveRate();

    if ($rate) {
      $rate_id = $rate['rate_id'];
      $rate_per_unit = $rate['rate_per_unit'];
      $billing_datetime = date('Y-m-d H:i:s'); // always now
      $due_date = $_POST['due_date']; // must be set manually

      // Prevent invalid due dates (earlier than billing date)
      if (strtotime($due_date) < strtotime($billing_datetime)) {
        $message = "<div class='alert error'>Due date cannot be earlier than the billing date.</div>";
      } else {
        $count = 0;
        foreach ($readings as $r) {
          if (billExistsForReading($r['reading_id'])) continue;

          $amount_due = $r['units_consumed'] * $rate_per_unit;
          if (addBill($r['reading_id'], $rate_id, $billing_datetime, $due_date, $amount_due, 'Unpaid')) {
            $count++;
          }
        }
        $message = "<div class='alert success'>$count bills generated successfully.</div>";
      }
    } else {
      $message = "<div class='alert error'>No active rate found. Please set a rate first.</div>";
    }
  }
}

// Triggers auto-verify overdue bills and add an additional fee of 5%.
if ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Staff') {
  $count = 0;
  $bills = getAllBills();

  // loop through each bills and check for unpaid status.
  foreach ($bills as $b) {
    if ($b['status'] === 'Unpaid') { 
      $due_date = strtotime($b['due_date']);
      $now = strtotime(date('Y-m-d'));

      // If more than 5 days past due date.
      if ($now > strtotime('+5 days', $due_date)) {
        $new_amount = $b['amount_due'] * 1.05; // add 5% late fee.
        if (markBillOverdue($b['bill_id'], $new_amount)) {
          $count++;
        }
      }
    }
  }

  // Display a message applying those changes.
  if ($count > 0) {
    $message = "<div class='alert success'>$count bills automatically marked as overdue with late fees applied.</div>";
  }
}

// Fetch all bills for display.
$bills = getAllBills();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | Manage Bills</title>
  <link rel="stylesheet" href="../assets/css/dashboard.css">
  <link rel="stylesheet" href="../assets/css/tables.css">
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

    .form-inline {
      display: flex;
      gap: 10px;
      align-items: center;
      margin-bottom: 15px;
    }

    .form-inline label {
      font-weight: bold;
    }
  </style>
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
      <h2>Manage Bills</h2>

      <!-- Feedback message -->
      <?php if ($message) echo $message; ?>

      <!-- Generate Bills form (Admins only) -->
      <?php if ($_SESSION['role'] === 'Admin'): ?>
        <form method="POST" class="form-inline">
          <label for="due_date">Due Date:</label>
          <input type="date" id="due_date" name="due_date" required>
          <button type="submit" name="generate_bills" class="btn">Generate Bills</button>
        </form>
      <?php endif; ?>

      <table class="default-table">
        <thead>
          <tr>
            <th>Bill ID</th>
            <th>Customer</th>
            <th>Address</th>
            <th>Contact</th>
            <th>Reading ID</th>
            <th>Rate Applied</th>
            <th>Billing Date/Time</th>
            <th>Due Date</th>
            <th>Amount Due</th>
            <th>Status</th>
          </tr>
        </thead>

        <tbody>
          <?php foreach ($bills as $b): ?>
            <tr>
              <td><?= htmlspecialchars($b['bill_id']) ?></td>
              <td><?= htmlspecialchars($b['first_name'] . ' ' . $b['last_name']) ?></td>
              <td><?= htmlspecialchars($b['address']) ?></td>
              <td><?= htmlspecialchars($b['contact_no']) ?></td>
              <td><?= htmlspecialchars($b['reading_id']) ?></td>
              <td>₱<?= number_format($b['rate_per_unit'], 2) ?></td>
              <td><?= date("F j, Y | g:i A", strtotime($b['billing_datetime'])) ?></td>
              <td><?= date("F j, Y", strtotime($b['due_date'])) ?></td>
              <td>₱<?= number_format($b['amount_due'], 2) ?></td>
              <td><?= htmlspecialchars($b['status']) ?></td>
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