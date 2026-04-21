<?php
include '../session.php';
checkRole(['Staff', 'Admin']);
require_once 'reading_service.php';

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $profile_id = $_POST['profile_id'];
    $full_name = $_POST['full_name'];
    $reading_datetime = $_POST['reading_datetime'];
    $previous_reading = $_POST['previous_reading'];
    $current_reading = $_POST['current_reading'];
    // Calculate units consumed automatically.
    $units_consumed = $current_reading - $previous_reading;
    $recorded_by = $_SESSION['user_id'];

    if (addReading($profile_id, $reading_datetime, $previous_reading, $current_reading, $units_consumed, $recorded_by)) {
        $message = "<div class='alert success'>Reading added successfully.</div>";
    } else {
        $message = "<div class='alert error'>Error: Failed to add reading.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Flow State | Add Reading</title>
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

        #suggestions {
            position: relative;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 4px;
            max-height: 150px;
            width: 100%;
            z-index: 1;
        }

        #suggestions div {
            padding: 8px;
            cursor: pointer;
        }

        #suggestions div:hover {
            background: #f0f0f0;
        }
    </style>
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
            <h2>Add New Reading</h2>

            <?php if ($message) echo $message; ?>

            <form action="add_reading.php" method="POST" class="form-box">
                <div class="form-card">
                    <h3>Reading Information</h3>

                    <label for="profile_id">Profile ID</label>
                    <input type="text" id="profile_id" name="profile_id" readonly>

                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" placeholder="Surname, First Name Middle Name" required>
                    <div id="suggestions" class="suggestions-box"></div>

                    <label for="reading_datetime">Reading Date/Time</label>
                    <input type="datetime-local" id="reading_datetime" name="reading_datetime" required>

                    <label for="previous_reading">Previous Reading</label>
                    <input type="number" step="0.01" id="previous_reading" name="previous_reading" required>

                    <label for="current_reading">Current Reading</label>
                    <input type="number" step="0.01" id="current_reading" name="current_reading" required>

                    <label for="units_consumed">Units Consumed</label>
                    <input type="number" step="0.01" id="units_consumed" name="units_consumed" readonly>
                    <div class="form-actions">
                        <button type="submit">Add Reading</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="footer">
        <?php include '../includes/footer.php'; ?>
    </div>
</body>

</html>

<script>
    // Autocomplete for Full Name.
    document.getElementById('full_name').addEventListener('input', function() {
        const query = this.value;
        if (query.length < 2) {
            document.getElementById('suggestions').innerHTML = '';
            return;
        }

        fetch('reading_service.php?q=' + encodeURIComponent(query))
            .then(res => res.json())
            .then(data => {
                const box = document.getElementById('suggestions');
                box.innerHTML = '';
                data.forEach(item => {
                    const div = document.createElement('div');
                    div.textContent = item.full_name;
                    div.onclick = () => {
                        document.getElementById('full_name').value = item.full_name;
                        document.getElementById('profile_id').value = item.profile_id; // fix: set profile ID
                        box.innerHTML = '';
                    };
                    box.appendChild(div);
                });
            });
    });

    // Autocomplete for Profile ID.
    document.getElementById('profile_id').addEventListener('input', function() {
        const id = this.value;
        if (!id) return;

        fetch('reading_service.php?id=' + encodeURIComponent(id))
            .then(res => res.json())
            .then(data => {
                if (data && data.full_name) {
                    document.getElementById('full_name').value = data.full_name;
                }
            });
    });

    // Live calculation of Units Consumed.
    function updateUnitsConsumed() {
        const prev = parseFloat(document.getElementById('previous_reading').value) || 0;
        const curr = parseFloat(document.getElementById('current_reading').value) || 0;
        const units = curr - prev;
        document.getElementById('units_consumed').value = units >= 0 ? units.toFixed(2) : '';
    }

    document.getElementById('previous_reading').addEventListener('input', updateUnitsConsumed);
    document.getElementById('current_reading').addEventListener('input', updateUnitsConsumed);
</script>