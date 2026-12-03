<?php

require_once 'config.php';

$q = trim($_GET['q'] ?? '');


/*
|--------------------------------------------------------------------------
| Search Turfs
|--------------------------------------------------------------------------
*/

if ($q !== '') {

    $stmt = $conn->prepare(
        "SELECT * FROM turfs
         WHERE status='active'
         AND (name LIKE ? OR location LIKE ?)
         ORDER BY id DESC"
    );

    $like = "%$q%";

    $stmt->bind_param(
        'ss',
        $like,
        $like
    );

    $stmt->execute();

    $turfs = $stmt->get_result();

} else {

    /*
    |--------------------------------------------------------------------------
    | Get All Active Turfs
    |--------------------------------------------------------------------------
    */

    $turfs = $conn->query(
        "SELECT * FROM turfs
         WHERE status='active'
         ORDER BY id DESC"
    );
}

?>

<!doctype html>
<html>

<head>

    <title>Turfs</title>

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

            <a href="index.php">
                Home
            </a>

            <a href="login.php">
                Login
            </a>

        </div>

    </nav>


    <!-- Main Container -->
    <div class="container">

        <h1>
            Available Turfs
        </h1>


        <!-- Search Form -->
        <form
            method="get"
            style="max-width:none"
        >

            <input
                class="form-control"
                name="q"
                placeholder="Search turf or location"
                value="<?= e($q) ?>"
            >

            <button class="btn">
                Search
            </button>

        </form>

        <br>


        <!-- Turf Grid -->
        <div class="grid">

            <?php while ($t = $turfs->fetch_assoc()): ?>

                <article class="card">

                    <!-- Turf Image -->
                    <img
                        src="assets/images/<?= e($t['image']) ?>"
                        alt="Turf"
                    >


                    <div class="card-body">

                        <!-- Turf Name -->
                        <h3>
                            <?= e($t['name']) ?>
                        </h3>


                        <!-- Location -->
                        <p>
                            <?= e($t['location']) ?>
                        </p>


                        <!-- Description -->
                        <p>
                            <?= e($t['description']) ?>
                        </p>


                        <!-- Price -->
                        <p class="price">

                            ₹<?= number_format($t['price_per_hour'], 2) ?>

                            / hour

                        </p>


                        <!-- View Details -->
                        <a
                            class="btn"
                            href="turf_details.php?id=<?= $t['id'] ?>"
                        >
                            View Details
                        </a>

                    </div>

                </article>

            <?php endwhile; ?>

        </div>

    </div>

</body>

</html>