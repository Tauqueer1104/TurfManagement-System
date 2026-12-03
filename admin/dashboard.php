<?php

require_once '../config.php';
require_admin();

// Count Users
$usersResult = $conn->query("SELECT COUNT(*) AS c FROM users");
$users = $usersResult->fetch_assoc()['c'];

// Count Turfs
$turfsResult = $conn->query("SELECT COUNT(*) AS c FROM turfs");
$turfs = $turfsResult->fetch_assoc()['c'];

// Count Bookings
$bookingsResult = $conn->query("SELECT COUNT(*) AS c FROM bookings");
$bookings = $bookingsResult->fetch_assoc()['c'];

// Calculate Revenue
$revenueResult = $conn->query("
    SELECT COALESCE(SUM(amount), 0) AS c
    FROM bookings
    WHERE status IN ('confirmed', 'completed')
");

$revenue = $revenueResult->fetch_assoc()['c'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar">

        <a class="brand" href="dashboard.php">
            ⚙ Admin Panel
        </a>

        <div class="navlinks">

            <a href="turfs.php">
                Manage Turfs
            </a>

            <a href="bookings.php">
                Bookings
            </a>

            <a href="users.php">
                Users
            </a>

            <a href="logout.php">
                Logout
            </a>

        </div>

    </nav>


    <!-- Main Container -->
    <div class="container">

        <h1>Dashboard</h1>


        <!-- Dashboard Statistics -->
        <div class="dashboard">

            <!-- Users -->
            <div class="stat">

                <div>Users</div>

                <h2>
                    <?= $users ?>
                </h2>

            </div>


            <!-- Turfs -->
            <div class="stat">

                <div>Turfs</div>

                <h2>
                    <?= $turfs ?>
                </h2>

            </div>


            <!-- Bookings -->
            <div class="stat">

                <div>Bookings</div>

                <h2>
                    <?= $bookings ?>
                </h2>

            </div>


            <!-- Revenue -->
            <div class="stat">

                <div>Revenue</div>

                <h2>
                    ₹<?= number_format($revenue, 2) ?>
                </h2>

            </div>

        </div>

    </div>

</body>

</html>