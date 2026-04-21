<?php
require_once '../config/db_connect.php';

// Retrieve all rates from tbl_rate.
function getAllRates()
{
    global $conn;
    $sql = "SELECT * FROM tbl_rate ORDER BY rate_id DESC";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Insert new rate.
function addRate($effective_date, $rate_per_unit)
{
    global $conn;
    $sql = "INSERT INTO tbl_rate (effective_date, rate_per_unit, created_at) 
            VALUES (?, ?, NOW())";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sd", $effective_date, $rate_per_unit);
    return mysqli_stmt_execute($stmt);
}

// Update existing rate.
function updateRate($rate_id, $effective_date, $rate_per_unit)
{
    global $conn;
    $sql = "UPDATE tbl_rate 
            SET effective_date=?, rate_per_unit=? 
            WHERE rate_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sdi", $effective_date, $rate_per_unit, $rate_id);
    return mysqli_stmt_execute($stmt);
}

// Delete rate.
function deleteRate($rate_id)
{
    global $conn;
    $sql = "DELETE FROM tbl_rate WHERE rate_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $rate_id);
    return mysqli_stmt_execute($stmt);
}

// Retrieve single rate by ID.
function getRateById($rate_id)
{
    global $conn;
    $sql = "SELECT * FROM tbl_rate WHERE rate_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $rate_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// Retrieve the latest previous rate.
function getActiveRate()
{
    global $conn;
    $sql = "SELECT * FROM tbl_rate 
            WHERE effective_date <= CURDATE()
            ORDER BY effective_date DESC 
            LIMIT 1";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}
?>