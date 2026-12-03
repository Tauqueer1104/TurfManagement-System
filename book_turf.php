<?php

require_once 'config.php';
require_login();

$turf_id = (int) ($_GET['turf_id'] ?? $_POST['turf_id'] ?? 0);

/*
|--------------------------------------------------------------------------
| Get Turf Details
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    'SELECT * FROM turfs WHERE id=? AND status="active"'
);

$stmt->bind_param('i', $turf_id);
$stmt->execute();

$t = $stmt->get_result()->fetch_assoc();

if (!$t) {
    die('Invalid turf.');
}

$error = '';

/*
|--------------------------------------------------------------------------
| Booking Form Submission
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $date = $_POST['booking_date'];
    $start = $_POST['start_time'];
    $end = $_POST['end_time'];

    $name = trim($_POST['customer_name']);
    $mobile = trim($_POST['customer_mobile']);
    $address = trim($_POST['customer_address']);

    $s = strtotime($start);
    $e = strtotime($end);

    $hours = ($e - $s) / 3600;

    /*
    |--------------------------------------------------------------------------
    | Validate Time
    |--------------------------------------------------------------------------
    */

    if ($hours <= 0 || $hours > 12) {

        $error = 'Invalid time range.';

    } elseif ($date < date('Y-m-d')) {

        $error = 'Booking date cannot be in the past.';

    } else {

        /*
        |--------------------------------------------------------------------------
        | Check Existing Booking
        |--------------------------------------------------------------------------
        */

        $stmt = $conn->prepare(
            "SELECT id 
             FROM bookings 
             WHERE turf_id=? 
             AND booking_date=? 
             AND status IN ('pending','confirmed') 
             AND start_time < ? 
             AND end_time > ?"
        );

        $stmt->bind_param(
            'isss',
            $turf_id,
            $date,
            $end,
            $start
        );

        $stmt->execute();

        if ($stmt->get_result()->num_rows) {

            $error = 'This time slot is already booked.';

        } else {

            /*
            |--------------------------------------------------------------------------
            | Calculate Amount & Create Booking
            |--------------------------------------------------------------------------
            */

            $amount = $hours * $t['price_per_hour'];

            $code = 'TB' . date('ymdHis') . rand(100, 999);

            $stmt = $conn->prepare(
                'INSERT INTO bookings
                (
                    booking_code,
                    user_id,
                    turf_id,
                    booking_date,
                    start_time,
                    end_time,
                    hours,
                    amount,
                    customer_name,
                    customer_mobile,
                    customer_address
                )
                VALUES (?,?,?,?,?,?,?,?,?,?,?)'
            );

            $stmt->bind_param(
                'siisssddsss',
                $code,
                $_SESSION['user_id'],
                $turf_id,
                $date,
                $start,
                $end,
                $hours,
                $amount,
                $name,
                $mobile,
                $address
            );

            $stmt->execute();

            $booking_id = $stmt->insert_id;

            /*
            |--------------------------------------------------------------------------
            | Redirect to Payment
            |--------------------------------------------------------------------------
            */

            header(
                'Location: payment.php?booking_id=' . $booking_id
            );

            exit;
        }
    }
}

?>

<!doctype html>
<html>

<head>

    <title>Book Turf</title>

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >

</head>

<body>

    <!-- Navigation -->
    <nav class="navbar">

        <a
            class="brand"
            href="index.php"
        >
            ⚽ TurfBook
        </a>

    </nav>


    <!-- Main Container -->
    <div class="container">

        <h1>
            Book <?= e($t['name']) ?>
        </h1>


        <!-- Error Message -->
        <?php if ($error): ?>

            <div class="alert">
                <?= e($error) ?>
            </div>

        <?php endif; ?>


        <!-- Booking Form -->
        <form method="post">

            <input
                type="hidden"
                name="turf_id"
                value="<?= $turf_id ?>"
            >


            <!-- Booking Date -->
            <label>
                Date
            </label>

            <input
                class="form-control"
                type="date"
                name="booking_date"
                required
            >


            <!-- Start Time -->
            <label>
                Start Time
            </label>

            <input
                class="form-control"
                type="time"
                name="start_time"
                required
            >


            <!-- End Time -->
            <label>
                End Time
            </label>

            <input
                class="form-control"
                type="time"
                name="end_time"
                required
            >


            <!-- Customer Name -->
            <label>
                Customer Name
            </label>

            <input
                class="form-control"
                name="customer_name"
                value="<?= e($_SESSION['user_name']) ?>"
                required
            >


            <!-- Mobile Number -->
            <label>
                Mobile
            </label>

            <input
                class="form-control"
                name="customer_mobile"
                pattern="[0-9]{10}"
                required
            >


            <!-- Address -->
            <label>
                Address
            </label>

            <textarea
                name="customer_address"
                required
            ></textarea>


            <!-- Submit -->
            <button class="btn">
                Continue to Payment
            </button>

        </form>

    </div>


    <!-- JavaScript -->
    <script src="assets/js/app.js"></script>

</body>

</html>