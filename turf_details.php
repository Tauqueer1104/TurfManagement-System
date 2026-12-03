<?php

require_once 'config.php';

$id = (int) ($_GET['id'] ?? 0);


/*
|--------------------------------------------------------------------------
| Get Turf Details
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT * FROM turfs 
     WHERE id=? AND status='active'"
);

$stmt->bind_param(
    'i',
    $id
);

$stmt->execute();

$t = $stmt->get_result()->fetch_assoc();

if (!$t) {
    die('Turf not found');
}

?>

<!doctype html>
<html>

<head>

    <title>
        <?= e($t['name']) ?>
    </title>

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

        <div class="navlinks">

            <a href="turfs.php">
                Back
            </a>

        </div>

    </nav>


    <!-- Main Container -->
    <div class="container">

        <div class="card">

            <!-- Turf Image -->
            <img
                src="assets/images/<?= e($t['image']) ?>"
                alt="Turf"
            >


            <div class="card-body">

                <!-- Turf Name -->
                <h1>
                    <?= e($t['name']) ?>
                </h1>


                <!-- Location -->
                <p>
                    <b>Location:</b>
                    <?= e($t['location']) ?>
                </p>


                <!-- Description -->
                <p>
                    <?= e($t['description']) ?>
                </p>


                <!-- Amenities -->
                <p>
                    <b>Amenities:</b>
                    <?= e($t['amenities']) ?>
                </p>


                <!-- Price -->
                <p class="price">

                    ₹<?= number_format($t['price_per_hour'], 2) ?>

                    / hour

                </p>


                <!-- Booking Button -->
                <?php if (!empty($_SESSION['user_id'])): ?>

                    <a
                        class="btn"
                        href="book_turf.php?turf_id=<?= $t['id'] ?>"
                    >
                        Book This Turf
                    </a>

                <?php else: ?>

                    <a
                        class="btn"
                        href="login.php"
                    >
                        Login to Book
                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</body>

</html>