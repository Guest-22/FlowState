<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Storing some necessary informations for validation and record purposes.
function checkRole($allowed_roles = [])
{
    if (!isset($_SESSION['role'])) {
        header("Location: index.php");
        exit;
    }
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        switch ($_SESSION['role']) {
            case 'Admin':
                header("Location: dashboard/admin.php");
                break;
            case 'Staff':
                header("Location: dashboard/staff.php");
                break;
            case 'Customer':
                header("Location: dashboard/customer.php");
                break;
            default:
                header("Location: index.php");
        }
        exit;
    }
}
?>