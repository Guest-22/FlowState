<?php
include '../session.php';
checkRole(['Admin']);
require_once 'user_service.php';

$message = null;

// Get user_id from query string.
if (!isset($_GET['id'])) {
  die("User ID not provided.");
}
$user_id = intval($_GET['id']);

// Fetch existing user + profile info.
global $conn;
$sql = 
  "SELECT u.*, p.* 
  FROM tbl_user u 
  LEFT JOIN tbl_profile p ON u.user_id = p.user_id 
  WHERE u.user_id = ?";
  
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Delete user (profile will cascade if FK is set, otherwise handle manually).
  if (deleteUser($user_id)) {
    $message = "<div class='alert success'>User deleted successfully.</div>";
  } else {
    $message = "<div class='alert error'>Error: Failed to delete user.</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | Delete User</title>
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
      <h2>Delete User</h2>

      <!-- Feedback message -->
      <?php if ($message) echo $message; ?>

      <?php if ($user): ?>
        <div class="warning">
          <strong>Warning:</strong> You are about to permanently delete this user and their profile.
        </div>

        <form action="delete_user.php?id=<?php echo $user_id; ?>" method="POST" class="form-box">

          <!-- Account Information Card -->
          <div class="form-card">
            <h3>Account Information</h3>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
            <p><strong>Role Description:</strong> <?php echo htmlspecialchars($user['role_desc']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($user['status']); ?></p>
          </div>

          <!-- Profile Information Card -->
          <div class="form-card">
            <h3>Profile Information</h3>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['middle_name'] . ' ' . $user['last_name']); ?></p>
            <p><strong>Sex:</strong> <?php echo htmlspecialchars($user['sex']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Contact No:</strong> <?php echo htmlspecialchars($user['contact_no']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
          </div>

          <!-- Submit button aligned right -->
          <div class="form-actions">
            <button type="submit" onclick="return confirm('Are you sure you want to delete this user?');">
              Delete User
            </button>
          </div>
        </form>
      <?php else: ?>
        <div class="alert error">User not found.</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    <?php include '../includes/footer.php'; ?>
  </div>
</body>

</html>