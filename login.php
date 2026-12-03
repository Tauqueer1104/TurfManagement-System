<?php

require_once 'config.php';

$error = '';

/*
|--------------------------------------------------------------------------
| Login Form Submission
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    /*
    |--------------------------------------------------------------------------
    | Find User
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare(
        'SELECT id, name, password FROM users WHERE email=?'
    );

    $stmt->bind_param(
        's',
        $email
    );

    $stmt->execute();

    $u = $stmt->get_result()->fetch_assoc();


    /*
    |--------------------------------------------------------------------------
    | Verify Login
    |--------------------------------------------------------------------------
    */

    if ($u && password_verify($password, $u['password'])) {

        $_SESSION['user_id'] = $u['id'];
        $_SESSION['user_name'] = $u['name'];

        header(
            'Location: user/dashboard.php'
        );

        exit;
    }

    $error = 'Invalid email or password.';
}

?>

<!doctype html>
<html>

<head>

    <title>Login</title>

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


    <!-- Login Container -->
    <div class="container">

        <h1>
            User Login
        </h1>


        <!-- Registration Success Message -->
        <?php if (isset($_GET['registered'])): ?>

            <div class="alert success">
                Registration successful. Please login.
            </div>

        <?php endif; ?>


        <!-- Login Error -->
        <?php if ($error): ?>

            <div class="alert">
                <?= e($error) ?>
            </div>

        <?php endif; ?>


        <!-- Login Form -->
        <form method="post">

            <!-- Email -->
            <label>
                Email
            </label>

            <input
                class="form-control"
                type="email"
                name="email"
                required
            >


            <!-- Password -->
            <label>
                Password
            </label>

            <input
                class="form-control"
                type="password"
                name="password"
                required
            >


            <!-- Login Button -->
            <button class="btn">
                Login
            </button>


            <!-- Register Link -->
            <p>
                New user?
                <a href="register.php">
                    Register
                </a>
            </p>

        </form>

    </div>

</body>

</html>