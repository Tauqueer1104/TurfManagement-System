<?php

require_once 'config.php';

$error = '';

/*
|--------------------------------------------------------------------------
| Registration Form Submission
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = $_POST['password'];
    $address = trim($_POST['address']);


    /*
    |--------------------------------------------------------------------------
    | Validate Email
    |--------------------------------------------------------------------------
    */

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = 'Enter a valid email.';


    /*
    |--------------------------------------------------------------------------
    | Validate Password
    |--------------------------------------------------------------------------
    */

    } elseif (strlen($password) < 6) {

        $error = 'Password must be at least 6 characters.';


    /*
    |--------------------------------------------------------------------------
    | Insert User
    |--------------------------------------------------------------------------
    */

    } else {

        $hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = $conn->prepare(
            'INSERT INTO users
            (
                name,
                email,
                mobile,
                password,
                address
            )
            VALUES (?,?,?,?,?)'
        );

        $stmt->bind_param(
            'sssss',
            $name,
            $email,
            $mobile,
            $hash,
            $address
        );


        /*
        |--------------------------------------------------------------------------
        | Registration Result
        |--------------------------------------------------------------------------
        */

        if ($stmt->execute()) {

            header(
                'Location: login.php?registered=1'
            );

            exit;
        }

        $error = $stmt->errno === 1062
            ? 'Email already registered.'
            : 'Registration failed.';
    }
}

?>

<!doctype html>
<html>

<head>

    <title>Register</title>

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


    <!-- Registration Container -->
    <div class="container">

        <h1>
            Create Account
        </h1>


        <!-- Error Message -->
        <?php if ($error): ?>

            <div class="alert">
                <?= e($error) ?>
            </div>

        <?php endif; ?>


        <!-- Registration Form -->
        <form method="post">

            <!-- Name -->
            <label>
                Name
            </label>

            <input
                class="form-control"
                name="name"
                required
            >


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


            <!-- Mobile -->
            <label>
                Mobile
            </label>

            <input
                class="form-control"
                name="mobile"
                pattern="[0-9]{10}"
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
                minlength="6"
                required
            >


            <!-- Address -->
            <label>
                Address
            </label>

            <textarea
                name="address"
                required
            ></textarea>


            <!-- Register Button -->
            <button class="btn">
                Register
            </button>

        </form>

    </div>

</body>

</html>