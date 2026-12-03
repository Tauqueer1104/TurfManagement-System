<?php

require_once '../config.php';
require_admin();


/*
|--------------------------------------------------------------------------
| Delete Turf
|--------------------------------------------------------------------------
*/

if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare(
        'DELETE FROM turfs WHERE id=?'
    );

    $stmt->bind_param(
        'i',
        $id
    );

    $stmt->execute();

    header(
        'Location: turfs.php'
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Add Turf
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $description = trim($_POST['description']);
    $price = (float) $_POST['price'];
    $amenities = trim($_POST['amenities']);

    $image = trim($_POST['image'])
        ?: 'default-turf.jpg.svg';


    $stmt = $conn->prepare(
        'INSERT INTO turfs
        (
            name,
            location,
            description,
            price_per_hour,
            image,
            amenities
        )
        VALUES (?,?,?,?,?,?)'
    );

    $stmt->bind_param(
        'sssdss',
        $name,
        $location,
        $description,
        $price,
        $image,
        $amenities
    );

    $stmt->execute();


    header(
        'Location: turfs.php'
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Get All Turfs
|--------------------------------------------------------------------------
*/

$rows = $conn->query(
    'SELECT * FROM turfs ORDER BY id DESC'
);

?>

<!doctype html>
<html>

<head>

    <title>Manage Turfs</title>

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
            href="dashboard.php"
        >
            Admin
        </a>

        <div class="navlinks">

            <a href="dashboard.php">
                Dashboard
            </a>

            <a href="bookings.php">
                Bookings
            </a>

        </div>

    </nav>


    <!-- Main Container -->
    <div class="container">

        <h1>
            Manage Turfs
        </h1>


        <!-- Add Turf Form -->
        <form method="post">

            <h3>
                Add Turf
            </h3>


            <!-- Turf Name -->
            <input
                class="form-control"
                name="name"
                placeholder="Turf name"
                required
            >


            <!-- Location -->
            <input
                class="form-control"
                name="location"
                placeholder="Location"
                required
            >


            <!-- Description -->
            <textarea
                name="description"
                placeholder="Description"
            ></textarea>


            <!-- Price -->
            <input
                class="form-control"
                type="number"
                step="0.01"
                name="price"
                placeholder="Price/hour"
                required
            >


            <!-- Image -->
            <input
                class="form-control"
                name="image"
                placeholder="Image filename (e.g. turf1.jpg)"
            >


            <!-- Amenities -->
            <input
                class="form-control"
                name="amenities"
                placeholder="Amenities"
            >


            <!-- Add Turf Button -->
            <button class="btn">
                Add Turf
            </button>

        </form>

        <br>


        <!-- Turf List -->
        <div class="table-wrap">

            <table class="table">

                <tr>

                    <th>
                        Name
                    </th>

                    <th>
                        Location
                    </th>

                    <th>
                        Price
                    </th>

                    <th>
                        Action
                    </th>

                </tr>


                <?php while ($r = $rows->fetch_assoc()): ?>

                    <tr>

                        <!-- Turf Name -->
                        <td>
                            <?= e($r['name']) ?>
                        </td>


                        <!-- Location -->
                        <td>
                            <?= e($r['location']) ?>
                        </td>


                        <!-- Price -->
                        <td>
                            ₹<?= number_format($r['price_per_hour'], 2) ?>
                        </td>


                        <!-- Delete Action -->
                        <td>

                            <a
                                class="btn btn-danger"
                                onclick="return confirm('Delete this turf?')"
                                href="?delete=<?= $r['id'] ?>"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php endwhile; ?>

            </table>

        </div>

    </div>

</body>

</html>