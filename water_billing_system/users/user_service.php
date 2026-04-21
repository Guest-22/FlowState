<?php
require_once '../config/db_connect.php';

// Retrieve all users from tbl_user.
function getAllUsers()
{
    global $conn;
    $sql =
        "SELECT * FROM tbl_user 
        ORDER BY user_id DESC";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Insert into tbl_user and return new user_id (to be used on tbl_profile insertion).
function addUser($username, $password, $role = 'Customer', $role_desc = null, $status = 'Pending')
{
    global $conn;
    $sql =
        "INSERT INTO tbl_user (username, 
        password, role, role_desc, status) 
        VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $username, $password, $role, $role_desc, $status);
    if (mysqli_stmt_execute($stmt)) {
        return mysqli_insert_id($conn); // Return the new user_id.
    }
    return false;
}

// Insert into tbl_profile.
function addProfile($user_id, $first_name, $middle_name, $last_name, $sex, $email, $contact_no, $address)
{
    global $conn;
    $sql = 
        "INSERT INTO tbl_profile (user_id, first_name, 
        middle_name, last_name, sex, email, contact_no, address) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isssssss", $user_id, $first_name, $middle_name, $last_name, $sex, $email, $contact_no, $address);
    return mysqli_stmt_execute($stmt);
}

function updateUser($user_id, $username, $role, $role_desc, $status)
{
    global $conn;
    $sql = 
        "UPDATE tbl_user 
        SET username=?, role=?, role_desc=?, status=? 
        WHERE user_id=?";
        
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $username, $role, $role_desc, $status, $user_id);
    return mysqli_stmt_execute($stmt);
}

function deleteUser($user_id)
{
    global $conn;
    $sql = 
        "DELETE FROM tbl_user WHERE user_id=?";
        
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    return mysqli_stmt_execute($stmt);
}

// Count approved customers
function getTotalCustomers() {
    global $conn;
    $sql = "SELECT COUNT(*) AS total FROM tbl_user WHERE role='Customer' AND status='Approved'";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result)['total'];
}

// Count pending accounts
function getPendingAccounts() {
    global $conn;
    $sql = "SELECT COUNT(*) AS total FROM tbl_user WHERE status='Pending'";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result)['total'];
}
?>