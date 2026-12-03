<?php

require_once '../config.php';
require_login();


/*
|--------------------------------------------------------------------------
| Get User Bookings
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT
        b.*,
        t.name turf_name,
        t.location
     FROM bookings b
     JOIN turfs t ON t.id = b.turf_id
     WHERE b.user_id = ?
     ORDER BY b.id DESC"
);

$stmt->bind_param(
    'i',
    $_SESSION['user_id']
);

$stmt->execute();

$rows = $stmt->get_result();

?>

<!doctype html>
<html>

<head>

    <title>
        User Dashboard
    </title>

    <link
        rel="stylesheet"
        href="../assets/css/style.css"
    >

</head>

<body>

    <!-- Navigation -->
    <nav class="navbar">

        <a
            class="brand"
            href="../index.php"
        >
            ⚽ TurfBook
        </a>

        <div class="navlinks">

            <a href="../turfs.php">
                Book Turf
            </a>

            <a href="../logout.php">
                Logout
            </a>

        </div>

    </nav>


    <!-- Main Container -->
    <div class="container">

        <!-- Welcome Message -->
        <h1>
            Welcome, <?= e($_SESSION['user_name']) ?>
        </h1>


        <h2>
            My Bookings
        </h2>


        <!-- Bookings Table -->
        <div class="table-wrap">

            <table class="table">

                <tr>

                    <th>
                        Code
                    </th>

                    <th>
                        Turf
                    </th>

                    <th>
                        Date
                    </th>

                    <th>
                        Time
                    </th>

                    <th>
                        Amount
                    </th>

                    <th>
                        Status
                    </th>

                    <th>
                    </th>

                </tr>


                <?php while ($r = $rows->fetch_assoc()): ?>

                    <tr>

                        <!-- Booking Code -->
                        <td>
                            <?= e($r['booking_code']) ?>
                        </td>


                        <!-- Turf -->
                        <td>
                            <?= e($r['turf_name']) ?>
                        </td>


                        <!-- Booking Date -->
                        <td>
                            <?= e($r['booking_date']) ?>
                        </td>


                        <!-- Booking Time -->
                        <td>

                            <?= e($r['start_time']) ?>

                            -

                            <?= e($r['end_time']) ?>

                        </td>


                        <!-- Amount -->
                        <td>
                            ₹<?= number_format($r['amount'], 2) ?>
                        </td>


                        <!-- Status -->
                        <td>
                            <?= e($r['status']) ?>
                        </td>


                        <!-- View Booking -->
                        <td>

                            <a
                                class="btn"
                                href="booking_confirmation.php?id=<?= $r['id'] ?>"
                            >
                                View
                            </a>

                        </td>

                    </tr>

                <?php endwhile; ?>

            </table>

        </div>

    </div>

</body>

</html>