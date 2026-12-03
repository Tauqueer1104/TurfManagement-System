<?php

require_once '../config.php';
require_admin();


/*
|--------------------------------------------------------------------------
| Get Registered Users
|--------------------------------------------------------------------------
*/

$rows = $conn->query(
    'SELECT
        id,
        name,
        email,
        mobile,
        address,
        created_at
     FROM users
     ORDER BY id DESC'
);

?>

<!doctype html>
<html>

<head>

    <title>Users</title>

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

    </nav>


    <!-- Main Container -->
    <div class="container">

        <h1>
            Registered Users
        </h1>


        <!-- Users Table -->
        <div class="table-wrap">

            <table class="table">

                <tr>

                    <th>
                        Name
                    </th>

                    <th>
                        Email
                    </th>

                    <th>
                        Mobile
                    </th>

                    <th>
                        Address
                    </th>

                    <th>
                        Joined
                    </th>

                </tr>


                <?php while ($r = $rows->fetch_assoc()): ?>

                    <tr>

                        <!-- Name -->
                        <td>
                            <?= e($r['name']) ?>
                        </td>


                        <!-- Email -->
                        <td>
                            <?= e($r['email']) ?>
                        </td>


                        <!-- Mobile -->
                        <td>
                            <?= e($r['mobile']) ?>
                        </td>


                        <!-- Address -->
                        <td>
                            <?= e($r['address']) ?>
                        </td>


                        <!-- Joined Date -->
                        <td>
                            <?= e($r['created_at']) ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

            </table>

        </div>

    </div>

</body>

</html>