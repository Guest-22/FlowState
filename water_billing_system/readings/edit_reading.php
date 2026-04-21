<?php
include '../session.php';
checkRole(['Admin']);
require_once 'reading_service.php';

$message = null;

if (!isset($_GET['id'])) {
    die("Reading ID not provided.");
}
$reading_id = intval($_GET['id']);
$reading = getReadingById($reading_id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $profile_id = $_POST['profile_id'];
    $reading_datetime = $_POST['reading_datetime'];
    $previous_reading = $_POST['previous_reading'];
    $current_reading = $_POST['current_reading'];
    $units_consumed = $current_reading - $previous_reading;
    $recorded_by = $_SESSION['user_id'];

    if (updateReading($reading_id, $profile_id, $reading_datetime, $previous_reading, $current_reading, $units_consumed, $recorded_by)) {
        $message = "<div class='alert success'>Reading updated successfully.</div>";
        $reading = getReadingById($reading_id); // refresh with updated data.
    } else {
        $message = "<div class='alert error'>Error: Failed to update reading.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Flow State | Edit Reading</title>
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
    <div class="header"><?php include '../includes/header.php'; ?></div>
    <div class="main-layout">
        <div class="sidebar"><?php include '../includes/navbar.php'; ?></div>
        <div class="content">
            <h2>Edit Reading</h2>
            <?php if ($message) echo $message; ?>
            <form action="edit_reading.php?id=<?php echo $reading_id; ?>" method="POST" class="form-box">
                <div class="form-card">
                    <h3>Reading Information</h3>
                    <label for="profile_id">Profile ID</label>
                    <input type="text" id="profile_id" name="profile_id" value="<?php echo htmlspecialchars($reading['profile_id']); ?>" readonly>
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($reading['full_name']); ?>" disabled>
                    <label for="reading_datetime">Reading Date/Time</label>
                    <input type="datetime-local" id="reading_datetime" name="reading_datetime" value="<?php echo htmlspecialchars(date('Y-m-d\TH:i', strtotime($reading['reading_datetime']))); ?>" required>
                    <label for="previous_reading">Previous Reading</label>
                    <input type="number" step="0.01" id="previous_reading" name="previous_reading" value="<?php echo htmlspecialchars($reading['previous_reading']); ?>" required>
                    <label for="current_reading">Current Reading</label>
                    <input type="number" step="0.01" id="current_reading" name="current_reading" value="<?php echo htmlspecialchars($reading['current_reading']); ?>" required>
                    <label for="units_consumed">Units Consumed</label>
                    <input type="number" step="0.01" id="units_consumed" name="units_consumed" value="<?php echo htmlspecialchars($reading['units_consumed']); ?>" readonly>
                </div>
                <div class="form-card">
                    <h3>Metadata</h3>
                    <label for="recorded_by">Recorded By (User ID)</label>
                    <input type="text" id="recorded_by" name="recorded_by" value="<?php echo htmlspecialchars($reading['recorded_by']); ?>" disabled>
                    <label for="created_at">Created At</label>
                    <input type="text" id="created_at" name="created_at" value="<?php echo htmlspecialchars($reading['created_at']); ?>" disabled>
                </div>
                <div class="form-actions">
                    <button type="submit">Update Reading</button>
                </div>
            </form>
        </div>
    </div>
    <div class="footer"><?php include '../includes/footer.php'; ?></div>
</body>

</html>

<script>
    function updateUnitsConsumed() {
        const prev = parseFloat(document.getElementById('previous_reading').value) || 0;
        const curr = parseFloat(document.getElementById('current_reading').value) || 0;
        const units = curr - prev;
        document.getElementById('units_consumed').value = units >= 0 ? units.toFixed(2) : '';
    }

    document.getElementById('previous_reading').addEventListener('input', updateUnitsConsumed);
    document.getElementById('current_reading').addEventListener('input', updateUnitsConsumed);
</script>