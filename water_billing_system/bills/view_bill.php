<?php
include '../session.php';
checkRole(['Customer']); // Only Customers can access.
require_once 'bill_service.php';

// Fetch only the logged-in customer's bills.
// Using the stored profile_id from session.
$profile_id = $_SESSION['profile_id'];
$bills = getBillsByCustomer($profile_id);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Flow State | View Bills</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/tables.css">
    <link rel="icon" type="image/ico" href="assets/images/favicon.ico?v=1">
</head>

<body>
    <div class="header">
        <?php include '../includes/header.php'; ?>
    </div>

    <div class="main-layout">
        <div class="sidebar">
            <?php include '../includes/navbar.php'; ?>
        </div>

        <div class="content">
            <h2>My Bills</h2>
            <table class="default-table">
                <thead>
                    <tr>
                        <th>Bill ID</th>
                        <th>Billing Date</th>
                        <th>Due Date</th>
                        <th>Units Consumed</th>
                        <th>Rate per Unit</th>
                        <th>Amount Due</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bills as $b): ?>
                        <tr>
                            <td><?= htmlspecialchars($b['bill_id']) ?></td>
                            <td><?= date("F j, Y", strtotime($b['billing_datetime'])) ?></td> 
                            <td><?= date("F j, Y", strtotime($b['due_date'])) ?></td> 
                            <td><?= htmlspecialchars($b['units_consumed']) ?></td>
                            <td><?= htmlspecialchars($b['rate_per_unit']) ?></td>
                            <td><?= htmlspecialchars($b['amount_due']) ?></td>
                            <td><?= htmlspecialchars($b['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="footer">
        <?php include '../includes/footer.php'; ?>
    </div>
</body>

</html>