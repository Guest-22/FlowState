<?php
require_once '../config/db_connect.php';

// Retrieve all payment records from the database in descending order.
function getAllPayments()
{
    global $conn;
    $sql = "SELECT * FROM tbl_payment ORDER BY payment_id DESC";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Retrieve payment info via payment_id.
function getPaymentById($payment_id)
{
    global $conn;
    $sql = "SELECT * FROM tbl_payment WHERE payment_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $payment_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// Adds an existing payment record in tbl_payments.
function addPayment($bill_id, $amount_paid, $method, $payment_datetime, $recorded_by)
{
    global $conn;
    $sql = "INSERT INTO tbl_payment (bill_id, amount_paid, method, payment_datetime, recorded_by)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "idssi", $bill_id, $amount_paid, $method, $payment_datetime, $recorded_by);
    return mysqli_stmt_execute($stmt);
}

// Deletes an existing payment and sets the bill status to unpaid.
function deletePayment($payment_id)
{
    global $conn;

    // First, find the bill linked to this payment
    $sql = "SELECT bill_id FROM tbl_payment WHERE payment_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $payment_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        return false; // Payment not found
    }

    $bill_id = $row['bill_id'];

    // Delete the payment record
    $sql = "DELETE FROM tbl_payment WHERE payment_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $payment_id);
    $deleted = mysqli_stmt_execute($stmt);

    if ($deleted) {
        // Reset the bill status to Unpaid
        $sql = "UPDATE tbl_bill SET status = 'Unpaid' WHERE bill_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $bill_id);
        mysqli_stmt_execute($stmt);
    }

    return $deleted;
}

// Retrieve all bills due.
function getBillAmountDue($bill_id)
{
    global $conn;
    $sql = "SELECT amount_due, status 
            FROM tbl_bill 
            WHERE bill_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $bill_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// After a successful transaction, mark the bill as paid.
function markBillAsPaid($bill_id)
{
    global $conn;
    $sql = "UPDATE tbl_bill SET status='Paid' WHERE bill_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $bill_id);
    return mysqli_stmt_execute($stmt);
}

// Retrieve payments history of one specific customer.
function getPaymentsByCustomer($profile_id)
{
    global $conn;
    $sql = "SELECT p.payment_id, p.bill_id, p.amount_paid, p.method, 
                   p.payment_datetime
            FROM tbl_payment p
            INNER JOIN tbl_bill b ON p.bill_id = b.bill_id
            INNER JOIN tbl_reading r ON b.reading_id = r.reading_id
            WHERE r.profile_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $profile_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// AJAX lookup.
if (isset($_GET['bill_lookup'])) {
    $bill_id = intval($_GET['bill_lookup']);
    $bill = getBillAmountDue($bill_id);

    header('Content-Type: application/json');
    echo json_encode($bill);
    exit;
}

// Sum of all payments received.
function getTotalPayments() {
    global $conn;
    $sql = "SELECT SUM(amount_paid) AS total FROM tbl_payment";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result)['total'] ?? 0;
}

// Count payments processed today by the logged-in staff
function getPaymentsTodayByStaff() {
    global $conn;
    $user_id = $_SESSION['user_id']; // staff/admin currently logged in

    $sql = "SELECT COUNT(*) AS total 
            FROM tbl_payment 
            WHERE DATE(payment_datetime) = CURDATE()
              AND recorded_by = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result)['total'];
}

// Get Payments by profile ID (Customer role).
function getTotalPaymentsByCustomer($profile_id) {
    global $conn;
    $sql = "SELECT SUM(p.amount_paid) AS total
            FROM tbl_payment p
            INNER JOIN tbl_bill b ON p.bill_id = b.bill_id
            INNER JOIN tbl_reading r ON b.reading_id = r.reading_id
            WHERE r.profile_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $profile_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['total'] ?? 0;
}
?>