<?php
require_once '../config/db_connect.php';

// Retrieve all bills
// Retrieve all bills
function getAllBills()
{
    global $conn;
    $sql = "SELECT b.*, 
                   r.units_consumed, 
                   p.first_name, 
                   p.last_name, 
                   p.address, 
                   p.contact_no, 
                   rt.rate_per_unit
            FROM tbl_bill b
            LEFT JOIN tbl_reading r ON b.reading_id = r.reading_id
            LEFT JOIN tbl_profile p ON r.profile_id = p.profile_id
            LEFT JOIN tbl_rate rt ON b.rate_id = rt.rate_id
            ORDER BY b.bill_id DESC";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getBillById($bill_id)
{
    global $conn;
    $sql = "SELECT * FROM tbl_bill WHERE bill_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $bill_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

function addBill($reading_id, $rate_id, $billing_datetime, $due_date, $amount_due, $status = 'Unpaid')
{
    global $conn;
    $sql = "INSERT INTO tbl_bill (reading_id, rate_id, billing_datetime, due_date, amount_due, status) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iissds", $reading_id, $rate_id, $billing_datetime, $due_date, $amount_due, $status);
    return mysqli_stmt_execute($stmt);
}

function updateBill($bill_id, $rate_id, $due_date, $amount_due, $status)
{
    global $conn;
    $sql = "UPDATE tbl_bill SET rate_id=?, due_date=?, amount_due=?, status=? WHERE bill_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isdsi", $rate_id, $due_date, $amount_due, $status, $bill_id);
    return mysqli_stmt_execute($stmt);
}

function deleteBill($bill_id)
{
    global $conn;
    $sql = "DELETE FROM tbl_bill WHERE bill_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $bill_id);
    return mysqli_stmt_execute($stmt);
}

/* Check if a bill already exists for a reading */
function billExistsForReading($reading_id)
{
    global $conn;
    $sql = "SELECT bill_id FROM tbl_bill WHERE reading_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $reading_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result) ? true : false;
}

function getBillsByCustomer($profile_id)
{
    global $conn;
    $sql = "SELECT b.bill_id,
                   b.billing_datetime,
                   b.due_date,
                   b.amount_due,
                   b.status,
                   r.units_consumed,
                   r.reading_datetime,
                   rt.rate_per_unit
            FROM tbl_bill b
            INNER JOIN tbl_reading r ON b.reading_id = r.reading_id
            INNER JOIN tbl_rate rt ON b.rate_id = rt.rate_id
            WHERE r.profile_id = ? 
            ORDER BY b.billing_datetime DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $profile_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Count all bills.
function getTotalBills() {
    global $conn;
    $sql = "SELECT COUNT(*) AS total FROM tbl_bill";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result)['total'];
}

// Count unpaid or overdue bills.
function getUnpaidOverdueBills() {
    global $conn;
    $sql = "SELECT COUNT(*) AS total FROM tbl_bill WHERE status IN ('Unpaid','Overdue')";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result)['total'];
}

// Count unpaid bills
function getUnpaidBills() {
    global $conn;
    $sql = "SELECT COUNT(*) AS total FROM tbl_bill WHERE status='Unpaid'";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result)['total'];
}

// Count overdue bills
function getOverdueBills() {
    global $conn;
    $sql = "SELECT COUNT(*) AS total FROM tbl_bill WHERE status='Overdue'";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result)['total'];
}

// Count unpaid bills for a customer
function getUnpaidBillsByCustomer($profile_id) {
    global $conn;
    $sql = "SELECT COUNT(*) AS total
            FROM tbl_bill b
            INNER JOIN tbl_reading r ON b.reading_id = r.reading_id
            WHERE r.profile_id = ? AND b.status = 'Unpaid'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $profile_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['total'];
}

// Count paid bills for a customer
function getPaidBillsByCustomer($profile_id) {
    global $conn;
    $sql = "SELECT COUNT(*) AS total
            FROM tbl_bill b
            INNER JOIN tbl_reading r ON b.reading_id = r.reading_id
            WHERE r.profile_id = ? AND b.status = 'Paid'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $profile_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['total'];
}

// Count overdue bills for a customer
function getOverdueBillsByCustomer($profile_id) {
    global $conn;
    $sql = "SELECT COUNT(*) AS total
            FROM tbl_bill b
            INNER JOIN tbl_reading r ON b.reading_id = r.reading_id
            WHERE r.profile_id = ? AND b.status = 'Overdue'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $profile_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['total'];
}

// Determine overall payment status for a customer.
function getPaymentStatusByCustomer($profile_id) {
    global $conn;
    $sql = "SELECT b.status
            FROM tbl_bill b
            INNER JOIN tbl_reading r ON b.reading_id = r.reading_id
            WHERE r.profile_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $profile_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $statuses = [];
    while ($row = $result->fetch_assoc()) {
        $statuses[] = $row['status'];
    }

    if (empty($statuses)) {
        return "No Bills";
    }
    if (in_array('Overdue', $statuses)) {
        return "Overdue";
    }
    if (in_array('Unpaid', $statuses)) {
        return "Unpaid";
    }
    return "Paid";
}

// Mark bill as overdue and update amount due (fee: 5%)
function markBillOverdue($bill_id, $new_amount) {
    global $conn;
    $sql = "UPDATE tbl_bill 
            SET status='Overdue', amount_due=? 
            WHERE bill_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("di", $new_amount, $bill_id);
    return $stmt->execute();
}
?>