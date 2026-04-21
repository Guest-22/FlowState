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
$sql = "SELECT u.*, p.* 
        FROM tbl_user u 
        LEFT JOIN tbl_profile p ON u.user_id = p.user_id 
        WHERE u.user_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Account info.
  $username = $_POST['username'];
  $role = $_POST['role'];
  $role_desc = $_POST['role_desc'];
  $status = $_POST['status'];

  // Optional password update.
  $password = !empty($_POST['password'])
    ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

  // Profile info.
  $first_name = $_POST['first_name'];
  $middle_name = $_POST['middle_name'];
  $last_name = $_POST['last_name'];
  $sex = $_POST['sex'];
  $email = $_POST['email'];
  $contact_no = $_POST['contact_no'];
  $address = $_POST['address'];

  // Update tbl_user.
  if ($password) {
    $sql = 
      "UPDATE tbl_user 
      SET username=?, password=?, role=?, role_desc=?, status=? 
      WHERE user_id=?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssi", $username, $password, $role, $role_desc, $status, $user_id);
  } else {
    $sql = 
      "UPDATE tbl_user 
      SET username=?, role=?, role_desc=?, status=? 
      WHERE user_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $username, $role, $role_desc, $status, $user_id);
  }
  $user_updated = mysqli_stmt_execute($stmt);

  if ($user_updated) {
    // Update tbl_profile
    $sql = "UPDATE tbl_profile 
                SET first_name=?, middle_name=?, last_name=?, sex=?, email=?, contact_no=?, address=? 
                WHERE user_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssi", $first_name, $middle_name, $last_name, $sex, $email, $contact_no, $address, $user_id);
    if (mysqli_stmt_execute($stmt)) {
      $message = "<div class='alert success'>User and profile updated successfully.</div>";
    } else {
      $message = "<div class='alert error'>Error: Failed to update profile.</div>";
    }
  } else {
    $message = "<div class='alert error'>Error: Failed to update user.</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | Edit User</title>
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
      <h2>Edit User</h2>

      <!-- Feedback message -->
      <?php if ($message) echo $message; ?>

      <form action="edit_user.php?id=<?php echo $user_id; ?>" method="POST" class="form-box">

        <!-- Account Information Card -->
        <div class="form-card">
          <h3>Account Information</h3>

          <label for="username">Username</label>
          <input type="text" id="username" name="username"
            value="<?php echo htmlspecialchars($user['username']); ?>" required>

          <label for="password">New Password</label>
          <input type="password" id="password" name="password">

          <label for="role">Role</label>
          <select id="role" name="role" required>
            <option value="Customer" <?php if ($user['role'] == 'Customer') echo 'selected'; ?>>Customer</option>
            <option value="Admin" <?php if ($user['role'] == 'Admin') echo 'selected'; ?>>Admin</option>
            <option value="Staff" <?php if ($user['role'] == 'Staff') echo 'selected'; ?>>Staff</option>
          </select>

          <label for="role_desc">Role Description</label>
          <input type="text" id="role_desc" name="role_desc"
            value="<?php echo htmlspecialchars($user['role_desc']); ?>">

          <label for="status">Status</label>
          <select id="status" name="status" required>
            <option value="Pending" <?php if ($user['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
            <option value="Approved" <?php if ($user['status'] == 'Approved') echo 'selected'; ?>>Approved</option>
            <option value="Rejected" <?php if ($user['status'] == 'Rejected') echo 'selected'; ?>>Rejected</option>
            <option value="Suspended" <?php if ($user['status'] == 'Suspended') echo 'selected'; ?>>Suspended</option>
          </select>
        </div>

        <!-- Profile Information Card -->
        <div class="form-card">
          <h3>Profile Information</h3>

          <label for="first_name">First Name</label>
          <input type="text" id="first_name" name="first_name"
            value="<?php echo htmlspecialchars($user['first_name']); ?>" required>

          <label for="middle_name">Middle Name</label>
          <input type="text" id="middle_name" name="middle_name"
            value="<?php echo htmlspecialchars($user['middle_name']); ?>">

          <label for="last_name">Last Name</label>
          <input type="text" id="last_name" name="last_name"
            value="<?php echo htmlspecialchars($user['last_name']); ?>" required>

          <label for="sex">Sex</label>
          <select id="sex" name="sex" required>
            <option value="Male" <?php if ($user['sex'] == 'Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if ($user['sex'] == 'Female') echo 'selected'; ?>>Female</option>
          </select>

          <label for="email">Email</label>
          <input type="email" id="email" name="email"
            value="<?php echo htmlspecialchars($user['email']); ?>" required>

          <label for="contact_no">Contact Number</label>
          <input type="text" id="contact_no" name="contact_no"
            value="<?php echo htmlspecialchars($user['contact_no']); ?>" required>

          <label for="address">Address</label>
          <textarea id="address" name="address" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
        </div>

        <!-- Submit button aligned right -->
        <div class="form-actions">
          <button type="submit">Update User</button>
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