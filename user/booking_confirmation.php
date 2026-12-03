<?php

require_once '../config.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);


/*
|--------------------------------------------------------------------------
| Get Booking Details
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    'SELECT
        b.*,
        t.name turf_name,
        t.location,
        p.method,
        p.transaction_id,
        p.status payment_status
     FROM bookings b
     JOIN turfs t ON t.id = b.turf_id
     LEFT JOIN payments p ON p.booking_id = b.id
     WHERE b.id = ?
       AND b.user_id = ?
     ORDER BY p.id DESC
     LIMIT 1'
);

$stmt->bind_param(
    'ii',
    $id,
    $_SESSION['user_id']
);

$stmt->execute();

$b = $stmt->get_result()->fetch_assoc();

if (!$b) {
    die('Booking not found.');
}

?>

<!doctype html>
<html>

<head>

    <title>
        Booking Confirmation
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

    </nav>


    <!-- Main Container -->
    <div class="container">

        <div class="card">

            <div class="card-body">

                <!-- Confirmation Heading -->
                <h1>
                    Booking Confirmed ✓
                </h1>


                <!-- Booking Code -->
                <h2>
                    <?= e($b['booking_code']) ?>
                </h2>


                <!-- Turf -->
                <p>
                    <b>Turf:</b>
                    <?= e($b['turf_name']) ?>
                </p>


                <!-- Location -->
                <p>
                    <b>Location:</b>
                    <?= e($b['location']) ?>
                </p>


                <!-- Booking Date -->
                <p>
                    <b>Date:</b>
                    <?= e($b['booking_date']) ?>
                </p>


                <!-- Booking Time -->
                <p>
                    <b>Time:</b>

                    <?= e($b['start_time']) ?>

                    -

                    <?= e($b['end_time']) ?>
                </p>


                <!-- Amount -->
                <p>
                    <b>Amount:</b>

                    ₹<?= number_format($b['amount'], 2) ?>
                </p>


                <!-- Payment Details -->
                <p>
                    <b>Payment:</b>

                    <?= e($b['method'] ?? 'Pending') ?>

                    /

                    <?= e($b['payment_status'] ?? 'pending') ?>
                </p>


                <!-- Dashboard Button -->
                <a
                    class="btn"
                    href="dashboard.php"
                >
                    My Bookings
                </a>

            </div>

        </div>

    </div>

</body>

</html>