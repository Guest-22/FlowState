<?php
require_once '../config/db_connect.php';

// Retrieve all readings with joined profile info.
function getAllReadings()
{
    global $conn;
    $sql =
        "SELECT r.*, 
        CONCAT(p.last_name, ', ', p.first_name, ' ', COALESCE(p.middle_name,'')) AS full_name
        FROM tbl_reading r
        LEFT JOIN tbl_profile p ON r.profile_id = p.profile_id
        ORDER BY r.reading_id DESC";

    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Insert new reading.
function addReading($profile_id, $reading_datetime, $previous_reading, $current_reading, $units_consumed, $recorded_by)
{
    global $conn;
    $sql =
        "INSERT INTO tbl_reading (profile_id, reading_datetime, previous_reading, current_reading, units_consumed, recorded_by, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, NOW())";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isdddi", $profile_id, $reading_datetime, $previous_reading, $current_reading, $units_consumed, $recorded_by);
    return mysqli_stmt_execute($stmt);
}

// Update existing reading.
function updateReading($reading_id, $profile_id, $reading_datetime, $previous_reading, $current_reading, $units_consumed, $recorded_by)
{
    global $conn;
    $sql =
        "UPDATE tbl_reading 
        SET profile_id=?, reading_datetime=?, previous_reading=?, current_reading=?, units_consumed=?, recorded_by=? 
        WHERE reading_id=?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isdddii", $profile_id, $reading_datetime, $previous_reading, $current_reading, $units_consumed, $recorded_by, $reading_id);
    return mysqli_stmt_execute($stmt);
}

// Delete reading.
function deleteReading($reading_id)
{
    global $conn;
    $sql = "DELETE FROM tbl_reading WHERE reading_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $reading_id);
    return mysqli_stmt_execute($stmt);
}

// Get single reading with joined profile info.
function getReadingById($reading_id)
{
    global $conn;
    $sql =
        "SELECT r.*, 
        CONCAT(p.last_name, ', ', p.first_name, ' ', COALESCE(p.middle_name,'')) AS full_name
        FROM tbl_reading r
        LEFT JOIN tbl_profile p ON r.profile_id = p.profile_id
        WHERE r.reading_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $reading_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// AJAX autocomplete.
// Only run this block if the file is accessed directly (not included).
if (basename($_SERVER['PHP_SELF']) === 'reading_service.php') {

    if (isset($_GET['q'])) {
        $q = $_GET['q'];
        $sql = "SELECT p.profile_id, 
                CONCAT(p.last_name, ', ', p.first_name, ' ', COALESCE(p.middle_name,'')) AS full_name
                FROM tbl_profile p
                INNER JOIN tbl_user u ON p.user_id = u.user_id
                WHERE (p.last_name LIKE ? OR p.first_name LIKE ? OR p.middle_name LIKE ?)
                AND u.role = 'Customer'
                LIMIT 10";

        $stmt = mysqli_prepare($conn, $sql);
        $like = "%$q%";
        mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $profiles = mysqli_fetch_all($result, MYSQLI_ASSOC);

        header('Content-Type: application/json');
        echo json_encode($profiles);
        exit;
    }

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "SELECT p.profile_id, 
                CONCAT(p.last_name, ', ', p.first_name, ' ', COALESCE(p.middle_name,'')) AS full_name
                FROM tbl_profile p
                INNER JOIN tbl_user u ON p.user_id = u.user_id
                WHERE p.profile_id = ? AND u.role = 'Customer'";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $profile = mysqli_fetch_assoc($result);

        header('Content-Type: application/json');
        echo json_encode($profile);
        exit;
    }
}

// Get customers who need a new reading (no reading yet or the reading exceeds past 1 month.
function getCustomersNeedingReading()
{
    global $conn;
    $sql = "SELECT p.profile_id,
                   p.first_name,
                   p.last_name,
                   p.address,
                   p.contact_no,
                   MAX(r.reading_datetime) AS last_reading
            FROM tbl_profile p
            INNER JOIN tbl_user u ON p.user_id = u.user_id
            LEFT JOIN tbl_reading r ON p.profile_id = r.profile_id
            WHERE u.role = 'Customer' AND u.status = 'Approved'
            GROUP BY p.profile_id, p.first_name, p.last_name, p.address, p.contact_no
            HAVING last_reading IS NULL 
            OR MONTH(last_reading) < MONTH(CURDATE())
            OR YEAR(last_reading) < YEAR(CURDATE())
            ORDER BY p.last_name";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Count customers needing a new reading this cycle.
function getPendingReadings() {
    global $conn;
    $sql = "SELECT p.profile_id
            FROM tbl_profile p
            INNER JOIN tbl_user u ON p.user_id = u.user_id
            LEFT JOIN tbl_reading r ON p.profile_id = r.profile_id
            WHERE u.role='Customer' AND u.status='Approved'
            GROUP BY p.profile_id
            HAVING MAX(r.reading_datetime) IS NULL 
               OR MONTH(MAX(r.reading_datetime)) < MONTH(CURDATE())
               OR YEAR(MAX(r.reading_datetime)) < YEAR(CURDATE())";
    $result = mysqli_query($conn, $sql);
    return mysqli_num_rows($result);
}

// Get latest units consumed for a customer
function getLatestUnitsConsumed($profile_id) {
    global $conn;
    $sql = "SELECT units_consumed
            FROM tbl_reading
            WHERE profile_id = ?
            ORDER BY reading_datetime DESC
            LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $profile_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['units_consumed'] ?? 0;
}

// Fetch all readings for a specific customer profile
function getReadingsByCustomer($profile_id) {
    global $conn;
    $sql = "SELECT r.reading_id,
                   r.reading_datetime,
                   r.previous_reading,
                   r.current_reading,
                   r.units_consumed
            FROM tbl_reading r
            WHERE r.profile_id = ?
            ORDER BY r.reading_datetime DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $profile_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $readings = [];
    while ($row = $result->fetch_assoc()) {
        $readings[] = $row;
    }
    return $readings;
}
?>