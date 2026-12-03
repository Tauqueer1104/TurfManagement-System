<?php

require_once '../config.php';
require_admin();


// -----------------------------------------
// UPDATE BOOKING STATUS
// -----------------------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $booking_id = (int)($_POST['booking_id'] ?? 0);

    $status = $_POST['status'] ?? '';

    $allowed_status = [
        'confirmed',
        'rejected',
        'cancelled'
    ];

    if (
        $booking_id > 0 &&
        in_array($status, $allowed_status, true)
    ) {

        $stmt = $conn->prepare("
            UPDATE bookings
            SET status = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "si",
            $status,
            $booking_id
        );

        $stmt->execute();

        $message = "Booking status updated successfully.";

    } else {

        $error = "Invalid booking status.";

    }
}


// -----------------------------------------
// GET BOOKINGS
// -----------------------------------------

$sql = "
    SELECT
        b.*,

        u.name AS user_name,
        u.email AS user_email,
        u.mobile AS user_mobile,

        t.name AS turf_name,
        t.location,

        p.method AS payment_method,
        p.transaction_id,
        p.status AS payment_status

    FROM bookings b

    JOIN users u
        ON u.id = b.user_id

    JOIN turfs t
        ON t.id = b.turf_id

    LEFT JOIN payments p
        ON p.booking_id = b.id

    ORDER BY b.id DESC
";

$result = $conn->query($sql);

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Bookings</title>

    <style>

        body {

            font-family: Arial, sans-serif;

            background: #f4f4f4;

            margin: 0;

        }


        .container {

            width: 95%;

            margin: 30px auto;

        }


        h1 {

            text-align: center;

        }


        .message {

            background: #dcfce7;

            color: #166534;

            padding: 12px;

            margin-bottom: 20px;

            border-radius: 6px;

        }


        .error {

            background: #fee2e2;

            color: #991b1b;

            padding: 12px;

            margin-bottom: 20px;

            border-radius: 6px;

        }


        .table-container {

            background: white;

            padding: 15px;

            border-radius: 10px;

            overflow-x: auto;

            box-shadow:
                0 3px 15px
                rgba(0,0,0,.1);

        }


        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 1100px;

        }


        th {

            background: #111827;

            color: white;

            padding: 12px;

            text-align: left;

        }


        td {

            padding: 12px;

            border-bottom: 1px solid #ddd;

        }


        .pending {

            color: #d97706;

            font-weight: bold;

        }


        .confirmed {

            color: #16a34a;

            font-weight: bold;

        }


        .rejected {

            color: #dc2626;

            font-weight: bold;

        }


        .cancelled {

            color: #6b7280;

            font-weight: bold;

        }


        .btn {

            padding: 8px 12px;

            border: none;

            border-radius: 5px;

            cursor: pointer;

            color: white;

            margin: 2px;

        }


        .confirm {

            background: #16a34a;

        }


        .reject {

            background: #dc2626;

        }


        .cancel {

            background: #6b7280;

        }


        .payment {

            background: #eff6ff;

            padding: 8px;

            border-radius: 5px;

        }

    </style>

</head>


<body>


<div class="container">


    <h1>
        Manage Bookings
    </h1>


    <?php if (!empty($message)): ?>

        <div class="message">

            <?= htmlspecialchars($message) ?>

        </div>

    <?php endif; ?>


    <?php if (!empty($error)): ?>

        <div class="error">

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>


    <div class="table-container">


        <table>


            <tr>

                <th>Booking</th>

                <th>Customer</th>

                <th>Turf</th>

                <th>Date</th>

                <th>Time</th>

                <th>Amount</th>

                <th>Payment</th>

                <th>Booking Status</th>

                <th>Action</th>

            </tr>


            <?php while ($row = $result->fetch_assoc()): ?>


                <tr>


                    <!-- BOOKING -->

                    <td>

                        <strong>

                            <?= htmlspecialchars(
                                $row['booking_code']
                            ) ?>

                        </strong>

                    </td>


                    <!-- CUSTOMER -->

                    <td>

                        <?= htmlspecialchars(
                            $row['user_name']
                        ) ?>

                        <br>

                        <small>

                            <?= htmlspecialchars(
                                $row['user_email']
                            ) ?>

                        </small>

                        <br>

                        <small>

                            <?= htmlspecialchars(
                                $row['user_mobile']
                            ) ?>

                        </small>

                    </td>


                    <!-- TURF -->

                    <td>

                        <?= htmlspecialchars(
                            $row['turf_name']
                        ) ?>

                        <br>

                        <small>

                            <?= htmlspecialchars(
                                $row['location']
                            ) ?>

                        </small>

                    </td>


                    <!-- DATE -->

                    <td>

                        <?= htmlspecialchars(
                            $row['booking_date']
                        ) ?>

                    </td>


                    <!-- TIME -->

                    <td>

                        <?= htmlspecialchars(
                            $row['start_time']
                        ) ?>

                        -

                        <?= htmlspecialchars(
                            $row['end_time']
                        ) ?>

                    </td>


                    <!-- AMOUNT -->

                    <td>

                        ₹<?= number_format(
                            $row['amount'],
                            2
                        ) ?>

                    </td>


                    <!-- PAYMENT -->

                    <td>

                        <div class="payment">

                            <strong>

                                <?= htmlspecialchars(
                                    $row['payment_method']
                                    ?? 'N/A'
                                ) ?>

                            </strong>

                            <br>

                            Status:

                            <?= htmlspecialchars(
                                $row['payment_status']
                                ?? 'N/A'
                            ) ?>


                            <?php if (
                                !empty(
                                    $row['transaction_id']
                                )
                            ): ?>

                                <br>

                                TXN:

                                <?= htmlspecialchars(
                                    $row['transaction_id']
                                ) ?>

                            <?php endif; ?>


                        </div>

                    </td>


                    <!-- BOOKING STATUS -->

                    <td>

                        <span class="<?= htmlspecialchars(
                            strtolower($row['status'])
                        ) ?>">

                            <?= htmlspecialchars(
                                ucfirst($row['status'])
                            ) ?>

                        </span>

                    </td>


                    <!-- ACTION -->

                    <td>


                        <?php if (
                            strtolower($row['status'])
                            === 'pending'
                        ): ?>


                            <!-- CONFIRM -->

                            <form
                                method="POST"
                                style="display:inline;">

                                <input
                                    type="hidden"
                                    name="booking_id"
                                    value="<?= (int)$row['id'] ?>">

                                <input
                                    type="hidden"
                                    name="status"
                                    value="confirmed">

                                <button
                                    type="submit"
                                    class="btn confirm">

                                    ✓ Confirm

                                </button>

                            </form>


                            <!-- REJECT -->

                            <form
                                method="POST"
                                style="display:inline;">

                                <input
                                    type="hidden"
                                    name="booking_id"
                                    value="<?= (int)$row['id'] ?>">

                                <input
                                    type="hidden"
                                    name="status"
                                    value="rejected">

                                <button
                                    type="submit"
                                    class="btn reject">

                                    ✕ Reject

                                </button>

                            </form>


                        <?php elseif (
                            strtolower($row['status'])
                            === 'confirmed'
                        ): ?>


                            <span class="confirmed">

                                ✓ Confirmed

                            </span>


                        <?php elseif (
                            strtolower($row['status'])
                            === 'rejected'
                        ): ?>


                            <span class="rejected">

                                ✕ Rejected

                            </span>


                        <?php else: ?>


                            <span class="cancelled">

                                <?= htmlspecialchars(
                                    ucfirst($row['status'])
                                ) ?>

                            </span>


                        <?php endif; ?>


                    </td>


                </tr>


            <?php endwhile; ?>


        </table>


    </div>


</div>


</body>

</html>