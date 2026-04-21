<?php
session_start();
include 'config/db_connect.php';

// Retrieve request method.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT user_id, password, role, status
        FROM tbl_user WHERE username = '$username'";

    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            if ($row['status'] !== 'Approved') {
                echo "<script>alert('Account not approved yet.'); window.location='index.php';</script>";
                exit;
            }
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']    = $row['role'];

            // Store profile_id if role == 'Customer'.
            if ($row['role'] === 'Customer') {
                $uid = $row['user_id'];
                $profile_sql = "SELECT profile_id FROM tbl_profile WHERE user_id = '$uid'";
                $profile_res = mysqli_query($conn, $profile_sql);
                if ($profile_row = mysqli_fetch_assoc($profile_res)) {
                    $_SESSION['profile_id'] = $profile_row['profile_id'];
                }
            }

            // Redirect user through their own respective dashboards.
            switch ($row['role']) {
                case 'Admin':
                    header("Location: dashboard/admin.php");
                    break;
                case 'Staff':
                    header("Location: dashboard/staff.php");
                    break;
                default:
                    header("Location: dashboard/customer.php");
            }
            exit;
        } else {
            echo "<script>alert('Invalid password.'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('User not found.'); window.location='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flow State | Login</title>
    <link rel="stylesheet" href="assets/css/auth.css">
    <link rel="icon" type="image/ico" href="assets/images/favicon.ico?v=1">
</head>

<body>
    <div class="container-login">
        <h2>Login</h2>
        <!-- Passing credentials securely -->
        <form action="index.php" method="POST">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>
        <p>Don’t have an account yet? <a href="signup.php">Sign up here</a></p>
    </div>
</body>

</html>