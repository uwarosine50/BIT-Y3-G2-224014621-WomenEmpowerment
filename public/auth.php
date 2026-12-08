<?php

session_start();

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->connect();

$error = '';
$success = '';

$page = $_GET['page'] ?? 'login';


if (isset($_SESSION['role']) && $_SESSION['role'] === 'student') {
    $_SESSION['role'] = 'woman';
}



function e($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function redirectTo($url)
{
    header("Location: " . $url);
    exit;
}



if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {

    $role = strtolower(trim((string)$_SESSION['role']));

    if ($role === 'admin') {
        redirectTo('index.php?page=admin');
    }

    if ($role === 'instructor') {
        redirectTo('index.php?page=instructor');
    }

    if ($role === 'woman') {
        redirectTo('index.php?page=dashboard');
    }

    // Invalid session
    session_unset();
    session_destroy();

    session_start();
}



if ($_SERVER['REQUEST_METHOD'] === 'POST' && $page === 'register') {

    $username = trim($_POST['username'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    

    if (
        $username === '' ||
        $email === '' ||
        $password === '' ||
        $confirm_password === ''
    ) {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif ($password !== $confirm_password) {

        $error = "Passwords do not match.";

    } elseif (strlen($password) < 6) {

        $error = "Password must contain at least 6 characters.";

    } else {

      

        $check = $conn->prepare("
            SELECT user_id
            FROM users
            WHERE email = ?
            LIMIT 1
        ");

        $check->execute([$email]);

        if ($check->fetch()) {

            $error = "This email is already registered.";

        } else {


            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            

            $insert = $conn->prepare("
                INSERT INTO users
                (
                    username,
                    email,
                    password_hash,
                    role
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    'woman'
                )
            ");

            $insert->execute([
                $username,
                $email,
                $hashed_password
            ]);

          

            $success = "Registration successful! You can now login.";


            $page = 'login';
        }
    }
}



if ($_SERVER['REQUEST_METHOD'] === 'POST' && $page === 'login') {

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

   

    if ($email === '' || $password === '') {

        $error = "Please enter your email and password.";

    } else {

       

        $stmt = $conn->prepare("
            SELECT
                user_id,
                username,
                email,
                password_hash,
                role
            FROM users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

       

        if (!$user) {

            $error = "Incorrect email or password.";

        } elseif (!password_verify($password, $user['password_hash'])) {

            $error = "Incorrect email or password.";

        } else {

          

            $role = strtolower(trim((string)$user['role']));

            

            if (
                $role === '' ||
                !in_array(
                    $role,
                    ['admin', 'instructor', 'woman'],
                    true
                )
            ) {

                $role = 'woman';

                $updateRole = $conn->prepare("
                    UPDATE users
                    SET role = 'woman'
                    WHERE user_id = ?
                ");

                $updateRole->execute([
                    $user['user_id']
                ]);
            }


            session_regenerate_id(true);

            

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $role;

            

            if ($role === 'admin') {

                redirectTo('index.php?page=admin');

            } elseif ($role === 'instructor') {

                redirectTo('index.php?page=instructor');

            } else {

                redirectTo('index.php?page=dashboard');
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?php
        echo $page === 'register'
            ? 'Register - Women Empowerment Courses'
            : 'Login - Women Empowerment Courses';
        ?>
    </title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            background:
                linear-gradient(
                    135deg,
                    #fce4ec,
                    #f3e5f5,
                    #e8eaf6
                );

            padding: 20px;
        }

        .auth-container {

            width: 100%;

            max-width: 430px;

            background: white;

            padding: 35px;

            border-radius: 15px;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .logo {

            text-align: center;

            margin-bottom: 10px;
        }

        .logo h1 {

            color: #8e24aa;

            font-size: 28px;

            margin-bottom: 8px;
        }

        .logo p {

            color: #666;

            font-size: 14px;

            margin-bottom: 25px;
        }

        .form-title {

            text-align: center;

            color: #333;

            font-size: 23px;

            margin-bottom: 25px;
        }

        .form-group {

            margin-bottom: 18px;
        }

        label {

            display: block;

            margin-bottom: 7px;

            color: #333;

            font-weight: 600;

            font-size: 14px;
        }

        input {

            width: 100%;

            padding: 13px 14px;

            border: 1px solid #ccc;

            border-radius: 8px;

            font-size: 15px;

            outline: none;
        }

        input:focus {

            border-color: #8e24aa;

            box-shadow:
                0 0 0 3px rgba(142, 36, 170, 0.1);
        }

        button {

            width: 100%;

            padding: 13px;

            border: none;

            border-radius: 8px;

            background: #8e24aa;

            color: white;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

            margin-top: 5px;
        }

        button:hover {

            background: #7b1fa2;
        }

        .error {

            background: #ffebee;

            color: #c62828;

            border-left: 4px solid #c62828;

            padding: 12px;

            border-radius: 6px;

            margin-bottom: 20px;

            font-size: 14px;
        }

        .success {

            background: #e8f5e9;

            color: #2e7d32;

            border-left: 4px solid #2e7d32;

            padding: 12px;

            border-radius: 6px;

            margin-bottom: 20px;

            font-size: 14px;
        }

        .switch-page {

            text-align: center;

            margin-top: 22px;

            font-size: 14px;

            color: #666;
        }

        .switch-page a {

            color: #8e24aa;

            text-decoration: none;

            font-weight: bold;
        }

        .switch-page a:hover {

            text-decoration: underline;
        }

        .back-home {

            text-align: center;

            margin-top: 18px;
        }

        .back-home a {

            color: #555;

            text-decoration: none;

            font-size: 14px;
        }

        .back-home a:hover {

            color: #8e24aa;
        }

        .password-note {

            font-size: 12px;

            color: #777;

            margin-top: 5px;
        }

    </style>

</head>

<body>

<div class="auth-container">

    <div class="logo">

        <h1>Women Empowerment</h1>

        <p>Women Empowerment Courses</p>

    </div>


    <?php if ($error !== ''): ?>

        <div class="error">
            <?php echo e($error); ?>
        </div>

    <?php endif; ?>


    <?php if ($success !== ''): ?>

        <div class="success">
            <?php echo e($success); ?>
        </div>

    <?php endif; ?>


    <?php if ($page === 'register'): ?>

        <!-- REGISTER -->

        <h2 class="form-title">
            Create Account
        </h2>

        <form method="POST"
              action="auth.php?page=register">

            <div class="form-group">

                <label for="username">
                    Full Name
                </label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your full name"
                    required
                    value="<?php echo e($_POST['username'] ?? ''); ?>"
                >

            </div>


            <div class="form-group">

                <label for="email">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                    value="<?php echo e($_POST['email'] ?? ''); ?>"
                >

            </div>


            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter password"
                    required
                >

                <div class="password-note">
                    Password must contain at least 6 characters.
                </div>

            </div>


            <div class="form-group">

                <label for="confirm_password">
                    Confirm Password
                </label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Confirm your password"
                    required
                >

            </div>


            <button type="submit">
                Register
            </button>

        </form>


        <div class="switch-page">

            Already have an account?

            <a href="auth.php?page=login">
                Login here
            </a>

        </div>


    <?php else: ?>

        <!-- LOGIN -->

        <h2 class="form-title">
            Login
        </h2>

        <form method="POST"
              action="auth.php?page=login">

            <div class="form-group">

                <label for="email">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                    value="<?php echo e($_POST['email'] ?? ''); ?>"
                >

            </div>


            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

            </div>


            <button type="submit">
                Login
            </button>

        </form>


        <div class="switch-page">

            Don't have an account?

            <a href="auth.php?page=register">
                Create account
            </a>

        </div>

    <?php endif; ?>


    <div class="back-home">

        <a href="index.php">
            ← Back to Home
        </a>

    </div>

</div>

</body>

</html>