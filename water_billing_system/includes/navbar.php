<?php
// Only start session if not already active.
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Get current page filename (e.g. "admin.php").
$current_page = basename($_SERVER['PHP_SELF']);

// Helper function: check if current page contains a prefix.
function isActive($current_page, $prefix)
{
  return strpos($current_page, $prefix) !== false ? 'active' : '';
}
?>

<nav class="sidebar">
  <ul>
    <?php if ($_SESSION['role'] === 'Admin'): ?>
      <li><a href="../dashboard/admin.php" class="<?= $current_page === 'admin.php' ? 'active' : '' ?>">Home</a></li>
      <li><a href="../users/manage_users.php" class="<?= isActive($current_page, 'user') ?>">Users</a></li>
      <li><a href="../rates/manage_rates.php" class="<?= isActive($current_page, 'rate') ?>">Rates</a></li>
      <li><a href="../readings/manage_readings.php" class="<?= isActive($current_page, 'reading') ?>">Readings</a></li>
      <li><a href="../bills/manage_bills.php" class="<?= isActive($current_page, 'bill') ?>">Bills</a></li>
      <li><a href="../payments/manage_payments.php" class="<?= isActive($current_page, 'payment') ?>">Payments</a></li>

    <?php elseif ($_SESSION['role'] === 'Staff'): ?>
      <li><a href="../dashboard/staff.php" class="<?= $current_page === 'staff.php' ? 'active' : '' ?>">Home</a></li>
      <li><a href="../readings/manage_readings.php" class="<?= isActive($current_page, 'reading') ?>">Readings</a></li>
      <li><a href="../bills/manage_bills.php" class="<?= isActive($current_page, 'bill') ?>">Bills</a></li>
      <li><a href="../payments/manage_payments.php" class="<?= isActive($current_page, 'payment') ?>">Payments</a></li>

    <?php elseif ($_SESSION['role'] === 'Customer'): ?>
      <li><a href="../dashboard/customer.php" class="<?= $current_page === 'customer.php' ? 'active' : '' ?>">Home</a></li>
      <li><a href="../readings/view_reading.php" class="<?= isActive($current_page, 'reading') ?>">Readings</a></li>
      <li><a href="../bills/view_bill.php" class="<?= isActive($current_page, 'bill') ?>">Bills</a></li>
      <li><a href="../payments/view_payment.php" class="<?= isActive($current_page, 'payment') ?>">Payments</a></li>
    <?php endif; ?>

    <!-- Universal menu (logout) -->
    <li><a href="../logout.php" class="<?= $current_page === 'logout.php' ? 'active' : '' ?>">Logout</a></li>
  </ul>
</nav>