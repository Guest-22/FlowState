<?php
include '../session.php';
checkRole(['Admin']);
require_once 'user_service.php';

// Fetch all users from tbl_user.
$users = getAllUsers();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | Manage Users</title>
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
        <h2>Manage Users</h2>
        <a href="add_user.php" class="btn">Add New User</a>
        <table class="default-table">
          <thead>
            <tr>
              <th>User ID</th>
              <th>Username</th>
              <th>Role</th>
              <th>Role Description</th>
              <th>Status</th>
              <th>Created At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $user): ?>
              <tr>
                <td><?= htmlspecialchars($user['user_id']) ?></td>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['role']) ?></td>
                <td><?= htmlspecialchars($user['role_desc']) ?></td>
                <td><?= htmlspecialchars($user['status']) ?></td>
                <td><?= htmlspecialchars($user['created_at']) ?></td>
                <td>
                  <a href="edit_user.php?id=<?= $user['user_id'] ?>">Edit</a> |
                  <a href="delete_user.php?id=<?= $user['user_id'] ?>"
                    onclick="return confirm('Delete this user?')">Delete</a>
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