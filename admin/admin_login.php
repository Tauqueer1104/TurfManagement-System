<?php

require_once '../config.php';

$error = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $u = $_POST['username'];
    $p = $_POST['password'];

    // Get admin from database
    $stmt = $conn->prepare(
        'SELECT id, username, password 
         FROM admins 
         WHERE username = ?'
    );

    $stmt->bind_param('s', $u);

    $stmt->execute();

    $a = $stmt->get_result()->fetch_assoc();

    // Verify admin credentials
    if ($a && password_verify($p, $a['password'])) {

        $_SESSION['admin_id'] = $a['id'];
        $_SESSION['admin_name'] = $a['username'];

        header('Location: dashboard.php');
        exit;
    }

    $error = 'Invalid admin credentials.';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

    <div class="container">

        <h1>Admin Login</h1>

        <!-- Error Message -->
        <?php if ($error): ?>

            <div class="alert">
                <?= e($error) ?>
            </div>

        <?php endif; ?>


        <!-- Login Form -->
        <form method="post">

            <label for="username">
                Username
            </label>

            <input
                class="form-control"
                type="text"
                id="username"
                name="username"
                required
            >


            <label for="password">
                Password
            </label>

            <input
                class="form-control"
                type="password"
                id="password"
                name="password"
                required
            >


            <button class="btn" type="submit">
                Login
            </button>

        </form>



    </div>

</body>

</html>