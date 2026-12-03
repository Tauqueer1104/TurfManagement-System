<?php
require_once 'config.php';

$turfs = $conn->query(
    "SELECT * FROM turfs 
     WHERE status='active' 
     ORDER BY id DESC 
     LIMIT 6"
);
?>

<!doctype html>
<html>

<head>
    <title>TurfBook - Turf Booking</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar">

        <a class="brand" href="index.php">
            ⚽ TurfBook
        </a>

        <div class="navlinks">

            <a href="index.php">Home</a>

            <a href="turfs.php">Turfs</a>

            <?php if (!empty($_SESSION['user_id'])): ?>

                <a href="user/dashboard.php">
                    Dashboard
                </a>

                <a href="logout.php">
                    Logout
                </a>

            <?php else: ?>

                <a href="login.php">
                    Login
                </a>

                <a href="register.php">
                    Register
                </a>

            <?php endif; ?>

        </div>

    </nav>


    <!-- Main Container -->
    <div class="container">

        <!-- Hero Section -->
        <section class="hero">

            <h1>
                Book Your Turf. Play Your Game.
            </h1>

            <p>
                Find premium cricket turfs, check prices and reserve
                your preferred time slot.
            </p>

            <a class="btn" href="turfs.php">
                Explore Turfs
            </a>

        </section>


        <!-- Popular Turfs -->
        <div class="top-space">

            <h2>
                Popular Turfs
            </h2>

            <div class="grid">

                <?php while ($t = $turfs->fetch_assoc()): ?>

                    <article class="card">

                        <img
                            src="assets/images/<?= e($t['image']) ?>"
                            alt="Turf"
                        >

                        <div class="card-body">

                            <h3>
                                <?= e($t['name']) ?>
                            </h3>

                            <p>
                                <?= e($t['location']) ?>
                            </p>

                            <p class="price">
                                ₹<?= number_format($t['price_per_hour'], 2) ?>
                                / hour
                            </p>

                            <a
                                class="btn"
                                href="turf_details.php?id=<?= $t['id'] ?>"
                            >
                                View & Book
                            </a>

                        </div>

                    </article>

                <?php endwhile; ?>

            </div>

        </div>

    </div>


    <!-- Footer -->
    <div class="footer">
    
    </div>


    <!-- JavaScript -->
    <script src="assets/js/app.js"></script>

</body>

</html>