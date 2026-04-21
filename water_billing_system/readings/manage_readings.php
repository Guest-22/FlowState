<?php
include '../session.php';
checkRole(['Staff', 'Admin']);
require_once 'reading_service.php';

$readings = getAllReadings();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | Manage Readings</title>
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
      <h2>Manage Readings</h2>
      <div>
        <a href="add_reading.php" class="btn">Add New Reading</a>
        <a href="customer_reading_list.php" class="btn">Customer Reading List</a>
      </div>

      <table class="default-table">
        <thead>
          <tr>
            <th>Reading ID</th>
            <th>Profile ID</th>
            <th>Reading Date/Time</th>
            <th>Previous Reading</th>
            <th>Current Reading</th>
            <th>Units Consumed</th>
            <th>Recorded By</th>
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($readings as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r['reading_id']) ?></td>
              <td><?= htmlspecialchars($r['profile_id']) ?></td>
              <td><?= htmlspecialchars($r['reading_datetime']) ?></td>
              <td><?= htmlspecialchars($r['previous_reading']) ?></td>
              <td><?= htmlspecialchars($r['current_reading']) ?></td>
              <td><?= htmlspecialchars($r['units_consumed']) ?></td>
              <td><?= htmlspecialchars($r['recorded_by']) ?></td>
              <td><?= htmlspecialchars($r['created_at']) ?></td>
              <td>
                <?php if ($_SESSION['role'] === 'Admin'): ?>
                  <a href="edit_reading.php?id=<?= $r['reading_id'] ?>">Edit</a> |
                  <a href="delete_reading.php?id=<?= $r['reading_id'] ?>" onclick="return confirm('Delete this reading?')">Delete</a>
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