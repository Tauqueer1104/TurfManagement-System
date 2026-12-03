<?php

require_once 'config.php';
require_login();

$booking_id = (int)($_GET['booking_id'] ?? 0);

$stmt = $conn->prepare("
    SELECT 
        b.*,
        t.name AS turf_name,
        t.location
    FROM bookings b
    JOIN turfs t ON t.id = b.turf_id
    WHERE b.id = ? 
      AND b.user_id = ?
");

$stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
$stmt->execute();

$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    die("Booking not found.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $method = trim($_POST["method"] ?? "");

    /*
    ------------------------------------
    GET TRANSACTION / UPI ID
    ------------------------------------
    */

    $upi_transaction = trim($_POST["upi_transaction"] ?? "");
    $card_transaction = trim($_POST["card_transaction"] ?? "");
    $qr_transaction = trim($_POST["qr_transaction"] ?? "");

    /*
    ------------------------------------
    ALLOWED PAYMENT METHODS
    ------------------------------------
    */

    $allowed_methods = [
        "UPI",
        "Card",
        "QR Code",
        "Cash on Delivery"
    ];

    if (!in_array($method, $allowed_methods, true)) {

        $error = "Please select a valid payment method.";

    } else {

        /*
        ------------------------------------
        UPI VALIDATION
        ------------------------------------
        */

        if ($method === "UPI") {

            if ($upi_transaction === "") {

                $error = "UPI ID / Transaction ID is mandatory.";

            }
        }


        /*
        ------------------------------------
        CARD VALIDATION
        ------------------------------------
        */

        if ($method === "Card") {

            $card = preg_replace(
                "/\D/",
                "",
                $_POST["card"] ?? ""
            );

            $expiry = trim(
                $_POST["expiry"] ?? ""
            );

            $cvv = preg_replace(
                "/\D/",
                "",
                $_POST["cvv"] ?? ""
            );


            if (strlen($card) < 13 || strlen($card) > 19) {

                $error = "Please enter a valid card number.";

            } elseif (
                !preg_match(
                    "/^(0[1-9]|1[0-2])\/[0-9]{2}$/",
                    $expiry
                )
            ) {

                $error = "Enter expiry date in MM/YY format.";

            } elseif (
                strlen($cvv) < 3 ||
                strlen($cvv) > 4
            ) {

                $error = "Please enter a valid CVV.";

            } elseif ($card_transaction === "") {

                $error = "Transaction ID is mandatory for card payment.";

            }
        }


        /*
        ------------------------------------
        QR PAYMENT VALIDATION
        ------------------------------------
        */

        if ($method === "QR Code") {

            if ($qr_transaction === "") {

                $error = "Transaction ID is mandatory for QR payment.";

            }
        }


        /*
        ------------------------------------
        CASH ON DELIVERY
        ------------------------------------
        */

        if ($method === "Cash on Delivery") {

            // No transaction ID required.

        }


        /*
        ------------------------------------
        SAVE PAYMENT
        ------------------------------------
        */

        if ($error === "") {

            /*
            Select transaction ID
            */

            if ($method === "UPI") {

                $transaction_id = $upi_transaction;

            } elseif ($method === "Card") {

                $transaction_id = $card_transaction;

            } elseif ($method === "QR Code") {

                $transaction_id = $qr_transaction;

            } else {

                $transaction_id = null;

            }


            /*
            Payment status
            */

            if ($method === "Cash on Delivery") {

                $payment_status = "pending";

            } else {

                $payment_status = "paid";

            }


            /*
            Insert payment
            */

            $stmt = $conn->prepare("
                INSERT INTO payments
                (
                    booking_id,
                    user_id,
                    amount,
                    method,
                    transaction_id,
                    status,
                    paid_at
                )
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");


            if ($payment_status === "paid") {

                $paid_at = date("Y-m-d H:i:s");

            } else {

                $paid_at = null;

            }


            $stmt->bind_param(
                "iidssss",
                $booking_id,
                $_SESSION["user_id"],
                $booking["amount"],
                $method,
                $transaction_id,
                $payment_status,
                $paid_at
            );


            if (!$stmt->execute()) {

                $error = "Payment could not be saved.";

            } else {

                /*
                ------------------------------------
                UPDATE BOOKING STATUS
                ------------------------------------
                */

           // Booking remains PENDING until admin approves it
$booking_status = "pending";

$stmt = $conn->prepare("
    UPDATE bookings
    SET status = ?
    WHERE id = ? AND user_id = ?
");

$stmt->bind_param(
    "sii",
    $booking_status,
    $booking_id,
    $_SESSION["user_id"]
);

$stmt->execute();


                /*
                ------------------------------------
                REDIRECT TO CONFIRMATION
                ------------------------------------
                */

                header(
                    "Location: user/booking_confirmation.php?id="
                    . $booking_id
                );

                exit;
            }
        }
    }
}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Payment Gateway</title>


    <link rel="stylesheet"
          href="assets/css/style.css">


    <style>

        body {
            background: #f4f4f4;
            font-family: Arial, sans-serif;
        }


        .payment-container {

            max-width: 650px;

            margin: 40px auto;

            background: #ffffff;

            padding: 30px;

            border-radius: 15px;

            box-shadow:
                0 5px 25px
                rgba(0, 0, 0, 0.15);

        }


        .payment-container h1 {

            text-align: center;

            margin-bottom: 25px;

        }


        .booking-info {

            background: #f7f7f7;

            padding: 18px;

            border-radius: 10px;

            margin-bottom: 20px;

        }


        .booking-info p {

            margin: 7px 0;

        }


        .amount {

            text-align: center;

            font-size: 30px;

            font-weight: bold;

            margin: 20px 0;

        }


        .methods {

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 12px;

            margin: 20px 0;

        }


        .method {

            border: 1px solid #ccc;

            padding: 16px;

            border-radius: 10px;

            cursor: pointer;

            text-align: center;

            transition: 0.2s;

        }


        .method:hover {

            background: #f1f1f1;

        }


        .method input {

            margin-right: 7px;

        }


        .payment-box {

            display: none;

            background: #f5f5f5;

            padding: 20px;

            border-radius: 10px;

            margin-bottom: 20px;

        }


        .payment-box.active {

            display: block;

        }


        .payment-box h3 {

            margin-top: 0;

        }


        .payment-box label {

            display: block;

            font-weight: bold;

            margin-top: 12px;

        }


        .payment-box input {

            width: 100%;

            box-sizing: border-box;

            padding: 12px;

            margin-top: 7px;

            border: 1px solid #ccc;

            border-radius: 7px;

            font-size: 15px;

        }


        .required {

            color: red;

        }


        .hint {

            display: block;

            margin-top: 7px;

            color: #666;

            font-size: 13px;

        }


        .qr-box {

            text-align: center;

            padding: 20px;

        }


        .qr-placeholder {

            width: 180px;

            height: 180px;

            margin: 15px auto;

            border: 3px dashed #333;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 80px;

            background: white;

        }


        .cash-message {

            background: #fff;

            padding: 15px;

            border-radius: 8px;

            line-height: 1.6;

        }


        .error {

            background: #fee2e2;

            color: #b91c1c;

            padding: 13px;

            margin-bottom: 20px;

            border-radius: 8px;

            border: 1px solid #fecaca;

        }


        .pay-btn {

            width: 100%;

            padding: 15px;

            background: #16a34a;

            color: white;

            border: none;

            border-radius: 8px;

            font-size: 17px;

            font-weight: bold;

            cursor: pointer;

        }


        .pay-btn:hover {

            background: #15803d;

        }


        @media (max-width: 600px) {

            .payment-container {

                margin: 20px;

                padding: 20px;

            }


            .methods {

                grid-template-columns: 1fr;

            }

        }

    </style>

</head>


<body>


<div class="payment-container">


    <h1>💳 Payment Gateway</h1>


    <!-- BOOKING INFORMATION -->

    <div class="booking-info">

        <p>
            <strong>Turf:</strong>
            <?= htmlspecialchars(
                $booking["turf_name"]
            ) ?>
        </p>


        <p>
            <strong>Location:</strong>
            <?= htmlspecialchars(
                $booking["location"]
            ) ?>
        </p>


        <p>
            <strong>Date:</strong>
            <?= htmlspecialchars(
                $booking["booking_date"]
            ) ?>
        </p>


        <p>
            <strong>Time:</strong>
            <?= htmlspecialchars(
                $booking["start_time"]
            ) ?>

            -

            <?= htmlspecialchars(
                $booking["end_time"]
            ) ?>
        </p>

    </div>


    <!-- AMOUNT -->

    <div class="amount">

        ₹<?= number_format(
            $booking["amount"],
            2
        ) ?>

    </div>


    <!-- ERROR -->

    <?php if ($error !== ""): ?>

        <div class="error">

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>


    <form method="POST">


        <h3>
            Select Payment Method
        </h3>


        <!-- PAYMENT METHODS -->

        <div class="methods">


            <label class="method">

                <input
                    type="radio"
                    name="method"
                    value="UPI"
                    checked
                    onclick="showPayment('upi')">

                📱 UPI

            </label>


           


            <label class="method">

                <input
                    type="radio"
                    name="method"
                    value="QR Code"
                    onclick="showPayment('qr')">

                ▣ QR Code

            </label>


            <label class="method">

                <input
                    type="radio"
                    name="method"
                    value="Cash on Delivery"
                    onclick="showPayment('cash')">

                💵 Cash

            </label>


        </div>


        <!-- ========================= -->
        <!-- UPI -->
        <!-- ========================= -->

        <div
            id="upi"
            class="payment-box active">


            <h3>
                📱 UPI Payment
            </h3>


            <label>

                UPI ID / Transaction ID

                <span class="required">
                    *
                </span>

            </label>


            <input
                type="text"
                name="upi_transaction"
                placeholder="example@upi / Transaction ID">


            <span class="hint">

                Enter the UPI ID or transaction ID
                after completing your payment.

            </span>


        </div>


 


        <!-- ========================= -->
        <!-- QR CODE -->
        <!-- ========================= -->

        <div
            id="qr"
            class="payment-box">


            <h3>
                ▣ QR Code Payment
            </h3>


            <div class="qr-box">


                <div class="qr-placeholder">

                    ▦

                </div>


                <p>

                    Scan the QR code and
                    complete the payment.

                </p>


            </div>


            <label>

                Transaction ID

                <span class="required">
                    *
                </span>

            </label>


            <input
                type="text"
                name="qr_transaction"
                placeholder="Enter transaction ID">


            <span class="hint">

                Enter the transaction ID
                received after payment.

            </span>


        </div>


        <!-- ========================= -->
        <!-- CASH -->
        <!-- ========================= -->

        <div
            id="cash"
            class="payment-box">


            <h3>
                💵 Cash
            </h3>


            <div class="cash-message">

                You can pay the turf operator
                at the venue.

                <br><br>

                <strong>
                    No transaction ID is required
                    for Cash on Delivery.
                </strong>

            </div>


        </div>


        <!-- PAY BUTTON -->

        <button
            type="submit"
            class="pay-btn">

            Pay ₹<?= number_format(
                $booking["amount"],
                2
            ) ?>

        </button>


    </form>


</div>


<script>

function showPayment(id) {

    /*
    Hide all payment sections
    */

    document
        .querySelectorAll(".payment-box")
        .forEach(function(box) {

            box.classList.remove("active");

        });


    /*
    Show selected payment section
    */

    document
        .getElementById(id)
        .classList.add("active");

}

</script>


</body>

</html>