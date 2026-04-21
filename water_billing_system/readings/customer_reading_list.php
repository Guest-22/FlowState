<?php
include '../session.php';
checkRole(['Staff', 'Admin']);
require_once 'reading_service.php';

$customers = getCustomersNeedingReading();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Flow State | Customer Reading List</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/tables.css">
    <link rel="icon" type="image/ico" href="../assets/images/favicon.ico?v=1">
</head>

<body>
    <div class="header"><?php include '../includes/header.php'; ?></div>
    <div class="main-layout">
        <div class="sidebar"><?php include '../includes/navbar.php'; ?></div>
        <div class="content">
            <h2>Pending Meter Readings</h2>

            <table class="default-table">
                <thead>
                    <tr>
                        <th>Profile ID</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Contact No</th>
                        <th>Last Reading Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['profile_id']) ?></td>
                            <td><?= htmlspecialchars($c['last_name'] . ', ' . $c['first_name']) ?></td>
                            <td><?= htmlspecialchars($c['address']) ?></td>
                            <td><?= htmlspecialchars($c['contact_no']) ?></td>
                            <td><?= $c['last_reading'] ? date("F j, Y", strtotime($c['last_reading'])) : "No reading yet" ?></td>
                            <td>
                                <a href="add_reading.php?profile_id=<?= $c['profile_id'] ?>">Add</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>
    </div>
    <div class="footer"><?php include '../includes/footer.php'; ?></div>
</body>

</html>