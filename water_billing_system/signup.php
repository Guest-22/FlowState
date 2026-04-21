<?php
include 'config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name  = trim($_POST['first_name']);
    $middle_name = trim($_POST['middle_name']);
    $last_name   = trim($_POST['last_name']);
    $sex         = $_POST['sex'];
    $email       = trim($_POST['email']);
    $contact_no  = trim($_POST['contact_no']);
    $address     = trim($_POST['address']);
    $username    = trim($_POST['username']);
    $password    = $_POST['password'];

    $sql_check = "SELECT user_id FROM tbl_user WHERE username = '$username'";
    $result_check = mysqli_query($conn, $sql_check);

    if (mysqli_num_rows($result_check) > 0) {
        echo "<script>alert('Username already exists.'); window.location='signup.php';</script>";
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql_user = "INSERT INTO tbl_user (username, password, role, status) 
                 VALUES ('$username', '$hashed_password', 'Customer', 'Pending')";

    if (mysqli_query($conn, $sql_user)) {
        $user_id = mysqli_insert_id($conn);
        $sql_profile = "INSERT INTO tbl_profile 
            (user_id, first_name, middle_name, last_name, sex, email, contact_no, address) 
            VALUES ('$user_id', '$first_name', '$middle_name', '$last_name', '$sex', '$email', '$contact_no', '$address')";
        if (mysqli_query($conn, $sql_profile)) {
            echo "<script>alert('Signup successful! Please wait for admin approval.'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Error saving profile.'); window.location='signup.php';</script>";
        }
    } else {
        echo "<script>alert('Error creating account.'); window.location='signup.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Flow State | Signup</title>
  <link rel="stylesheet" href="assets/css/auth.css">
  <link rel="icon" type="image/ico" href="assets/images/favicon.ico?v=1">
</head>
<body>
    <div class="container-signup">
    <h2>Signup</h2>
    <form action="signup.php" method="POST">
        <div class="form-group">
        <label>First Name</label>
        <input type="text" name="first_name" required>
        </div>

        <div class="form-group">
        <label>Middle Name</label>
        <input type="text" name="middle_name">
        </div>

        <div class="form-group">
        <label>Last Name</label>
        <input type="text" name="last_name" required>
        </div>

        <div class="form-group">
        <label>Sex</label>
        <select name="sex" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        </div>

        <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required>
        </div>

        <div class="form-group">
        <label>Contact No</label>
        <input type="text" name="contact_no" required>
        </div>

        <div class="form-group">
        <label>Address</label>
        <input type="text" name="address" required>
        </div>

         <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" required>
        </div>

        <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
        </div>

        <button type="submit">Sign Up</button>
    </form>
    <p>Already have an account? <a href="index.php">Login here</a></p>
</div>

</body>
</html>