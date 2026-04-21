<?php
include '../session.php';
checkRole(['Admin']);
require_once 'user_service.php';

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Account info.
  $username = $_POST['username'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role = $_POST['role'];
  $role_desc = $_POST['role_desc'];
  $status = $_POST['status'];

  // Profile info.
  $first_name = $_POST['first_name'];
  $middle_name = $_POST['middle_name'];
  $last_name = $_POST['last_name'];
  $sex = $_POST['sex'];
  $email = $_POST['email'];
  $contact_no = $_POST['contact_no'];
  $address = $_POST['address'];

  // Insert into tbl_user
  $user_id = addUser($username, $password, $role, $role_desc, $status);

  if ($user_id) {
    // Insert into tbl_profile.
    if (addProfile($user_id, $first_name, $middle_name, 
    $last_name, $sex, $email, $contact_no, $address)) {
    $message = "<div class='alert success'>User and profile added successfully.</div>";
    } else {
      $message = "<div class='alert error'>Error: Failed to insert profile.</div>";
    }
  } else {
    $message = "<div class='alert error'>Error: Failed to insert user.</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Flow State | Add User</title>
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
      <h2>Add New User</h2>

      <!-- Feedback message -->
      <?php if ($message) echo $message; ?>

      <form action="add_user.php" method="POST" class="form-box">

        <!-- Account Information Card -->
        <div class="form-card">
          <h3>Account Information</h3>

          <label for="username">Username</label>
          <input type="text" id="username" name="username" required>

          <label for="password">Password</label>
          <input type="password" id="password" name="password" required>

          <label for="role">Role</label>
          <select id="role" name="role" required>
            <option value="Customer">Customer</option>
            <option value="Admin">Admin</option>
            <option value="Staff">Staff</option>
          </select>

          <label for="role_desc">Role Description</label>
          <input type="text" id="role_desc" name="role_desc">

          <label for="status">Status</label>
          <select id="status" name="status" required>
            <option value="Pending">Pending</option>
            <option value="Approved">Approved</option>
            <option value="Rejected">Rejected</option>
            <option value="Suspended">Suspended</option>
          </select>
        </div>

        <!-- Profile Information Card -->
        <div class="form-card">
          <h3>Profile Information</h3>

          <label for="first_name">First Name</label>
          <input type="text" id="first_name" name="first_name" required>

          <label for="middle_name">Middle Name</label>
          <input type="text" id="middle_name" name="middle_name">

          <label for="last_name">Last Name</label>
          <input type="text" id="last_name" name="last_name" required>

          <label for="sex">Sex</label>
          <select id="sex" name="sex" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
          </select>

          <label for="email">Email</label>
          <input type="email" id="email" name="email" required>

          <label for="contact_no">Contact Number</label>
          <input type="text" id="contact_no" name="contact_no" required>

          <label for="address">Address</label>
          <textarea id="address" name="address" rows="3" required></textarea>
        </div>
        <!-- Submit button aligned right -->
        <div class="form-actions">
          <button type="submit">Add User</button>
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