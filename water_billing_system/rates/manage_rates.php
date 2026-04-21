<?php
include '../session.php';
checkRole(['Admin']);
require_once 'rate_service.php';

// Fetch all rates from tbl_rate.
$rates = getAllRates();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Flow State | Manage Rates</title>
  <link rel="stylesheet" href="../assets/css/dashboard.css">
  <link rel="stylesheet" href="../assets/css/tables.css">
  <link rel="icon" type="image/ico" href="../assets/images/favicon.ico?v=1">
</head>
<body>
  <div class="dashboard-box">

    <!-- Header -->
    <div class="header">
      <?php include '../includes/header.php'; ?>
    </div>

    <div class="main-layout">
      <!-- Sidebar -->
      <div class="sidebar">
        <?php include '../includes/navbar.php'; ?>
      </div>

      <!-- Content -->
      <div class="content">
        <h2>Manage Rates</h2>
        <a href="add_rate.php" class="btn">Add New Rate</a>
        <table class="default-table">
          <thead>
            <tr>
              <th>Rate ID</th>
              <th>Effective Date</th>
              <th>Rate Per Unit</th>
              <th>Created At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($rates as $rate): ?>
              <tr>
                <td><?= htmlspecialchars($rate['rate_id']) ?></td>
                <td><?= htmlspecialchars($rate['effective_date']) ?></td>
                <td><?= htmlspecialchars($rate['rate_per_unit']) ?></td>
                <td><?= htmlspecialchars($rate['created_at']) ?></td>
                <td>
                  <a href="edit_rate.php?id=<?= $rate['rate_id'] ?>">Edit</a> |
                  <a href="delete_rate.php?id=<?= $rate['rate_id'] ?>" 
                     onclick="return confirm('Delete this rate?')">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Footer -->
    <div class="footer">
      <?php include '../includes/footer.php'; ?>
    </div>

  </div>
</body>
</html>