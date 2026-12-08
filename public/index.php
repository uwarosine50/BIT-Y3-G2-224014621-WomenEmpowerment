<?php
session_start();

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->connect();



function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect($page) {
    header("Location: index.php?page=" . urlencode($page));
    exit;
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf() {
    $token = $_POST['csrf_token'] ?? '';

    if (
        empty($token) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        die("Invalid CSRF token. Refresh the page and try again.");
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login');
    }
}


$page = $_GET['page'] ?? 'home';


if (isset($_SESSION['role']) && $_SESSION['role'] === 'student') {
    $_SESSION['role'] = 'woman';
}

if ($page === 'my-courses') {
    $page = 'mycourses';
}



if ($_SERVER['REQUEST_METHOD'] === 'POST' && $page === 'register') {

    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (
        strlen($username) < 3 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 6
    ) {
        $_SESSION['error'] = "Enter valid registration information.";
        redirect('register');
    }

    if ($password !== $confirm) {
        $_SESSION['error'] = "Passwords do not match.";
        redirect('register');
    }

    $stmt = $conn->prepare("
        SELECT user_id
        FROM users
        WHERE LOWER(TRIM(email)) = LOWER(TRIM(?))
        LIMIT 1
    ");

    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        $_SESSION['error'] = "Email already registered.";
        redirect('register');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO users
        (username, email, password_hash, role, created_at)
        VALUES (?, ?, ?, 'woman', NOW())
    ");

    $stmt->execute([$username, $email, $hash]);

    $_SESSION['success'] = "Registration successful. Please login.";

    redirect('login');
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && $page === 'login') {

    verify_csrf();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $password === ''
    ) {
        $_SESSION['error'] = "Enter a valid email and password.";
        redirect('login');
    }

    try {

        $stmt = $conn->prepare("
            SELECT
                user_id,
                username,
                email,
                password_hash,
                role
            FROM users
            WHERE LOWER(TRIM(email)) = LOWER(TRIM(?))
            LIMIT 1
        ");

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $_SESSION['error'] = "Incorrect email or password.";
            redirect('login');
        }

        if (!password_verify($password, $user['password_hash'])) {
            $_SESSION['error'] = "Incorrect email or password.";
            redirect('login');
        }

        /*
         * Normalize role:
         * ADMIN     -> admin
         * Instructor -> instructor
         * WOMAN     -> student
         */

        $role = strtolower(trim((string)$user['role']));

        if ($role === 'woman') {
            $role = 'woman';
        }

        $allowedRoles = [
            'admin',
            'instructor',
            'woman'
        ];

        if (!in_array($role, $allowedRoles, true)) {

            error_log(
                "Unknown account role. User ID: " .
                $user['user_id'] .
                ", Role: [" . $role . "]"
            );

            $_SESSION['error'] =
                "Your account role is not configured correctly. Contact administrator.";

            redirect('login');
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $role;

        if ($role === 'admin') {
            header("Location: admin.php?page=dashboard");
            exit;
        }

        if ($role === 'instructor') {
            header("Location: index.php?page=dashboard");
            exit;
        }

        if ($role === 'woman') {
            header("Location: index.php?page=dashboard");
            exit;
        }

    } catch (PDOException $e) {

        error_log("Login error: " . $e->getMessage());

        $_SESSION['error'] = "Database error. Please try again.";
        redirect('login');
    }
}



if ($page === 'logout') {

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();

    header("Location: index.php?page=login");
    exit;
}


if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'courses' &&
    isset($_POST['enrol_course'])
) {

    requireLogin();
    verify_csrf();

    if ($_SESSION['role'] !== 'woman') {
        redirect('dashboard');
    }

    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    if (!$courseId) {
        $_SESSION['error'] = "Invalid course.";
        redirect('courses');
    }

    $stmt = $conn->prepare("
        SELECT course_id
        FROM courses
        WHERE course_id = ?
    ");

    $stmt->execute([$courseId]);

    if (!$stmt->fetch()) {
        $_SESSION['error'] = "Course not found.";
        redirect('courses');
    }

    $stmt = $conn->prepare("
        SELECT enrolment_id
        FROM enrolments
        WHERE user_id = ? AND course_id = ?
    ");

    $stmt->execute([$_SESSION['user_id'], $courseId]);

    if ($stmt->fetch()) {
        $_SESSION['error'] = "You already joined this course.";
        redirect('mycourses');
    }

    $stmt = $conn->prepare("
        INSERT INTO enrolments
        (user_id, course_id, enrolled_at, progress_pct)
        VALUES (?, ?, NOW(), 0)
    ");

    $stmt->execute([$_SESSION['user_id'], $courseId]);

    $_SESSION['success'] = "You enrolled successfully.";

    redirect('mycourses');
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && $page === 'finish') {

    requireLogin();
    verify_csrf();

    if ($_SESSION['role'] !== 'woman') {
        redirect('dashboard');
    }

    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    if (!$courseId) {
        $_SESSION['error'] = "Invalid course.";
        redirect('mycourses');
    }

    try {

        $conn->beginTransaction();

        $stmt = $conn->prepare("
            SELECT enrolment_id
            FROM enrolments
            WHERE user_id = ? AND course_id = ?
            LIMIT 1
        ");

        $stmt->execute([$_SESSION['user_id'], $courseId]);

        $enrolment = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$enrolment) {
            throw new Exception("Enrolment not found.");
        }

        $enrolmentId = $enrolment['enrolment_id'];

        $stmt = $conn->prepare("
            UPDATE enrolments
            SET progress_pct = 100
            WHERE enrolment_id = ?
        ");

        $stmt->execute([$enrolmentId]);

        $stmt = $conn->prepare("
            SELECT certificate_id
            FROM certificates
            WHERE enrolment_id = ?
            LIMIT 1
        ");

        $stmt->execute([$enrolmentId]);

        if (!$stmt->fetch()) {

            $certificateNo =
                "WEC-" . date("Y") . "-" .
                strtoupper(bin2hex(random_bytes(4)));

            $stmt = $conn->prepare("
                INSERT INTO certificates
                (enrolment_id, issued_at, certificate_no)
                VALUES (?, NOW(), ?)
            ");

            $stmt->execute([
                $enrolmentId,
                $certificateNo
            ]);
        }

        $conn->commit();

        $_SESSION['success'] =
            "Course completed! Your certificate is ready.";

        redirect('certificates');

    } catch (Throwable $e) {

        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        error_log($e->getMessage());

        $_SESSION['error'] = "Unable to complete course.";
        redirect('mycourses');
    }
}


if ($page === 'dashboard') {

    requireLogin();

    if ($_SESSION['role'] === 'admin') {
        header("Location: admin.php?page=dashboard");
        exit;
    }
}

$studentPages = [
    'mycourses',
    'certificates',
    'notes'
];

if (in_array($page, $studentPages, true)) {

    requireLogin();

    if ($_SESSION['role'] !== 'woman') {
        redirect('dashboard');
    }
}


$courses = [];

if (in_array($page, ['home', 'courses'], true)) {

    $stmt = $conn->query("
        SELECT
            c.course_id,
            c.title,
            c.description,
            c.duration_weeks,
            u.username AS instructor_name
        FROM courses c
        LEFT JOIN users u
            ON c.instructor_id = u.user_id
        ORDER BY c.course_id DESC
    ");

    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


$myCourses = [];

if (
    isLoggedIn() &&
    $_SESSION['role'] === 'woman' &&
    in_array($page, ['dashboard', 'mycourses'], true)
) {

    $stmt = $conn->prepare("
        SELECT
            e.enrolment_id,
            e.course_id,
            e.enrolled_at,
            e.progress_pct,
            c.title,
            c.description,
            c.duration_weeks
        FROM enrolments e
        INNER JOIN courses c
            ON e.course_id = c.course_id
        WHERE e.user_id = ?
        ORDER BY e.enrolment_id DESC
    ");

    $stmt->execute([$_SESSION['user_id']]);

    $myCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


$certificates = [];

if (
    isLoggedIn() &&
    $_SESSION['role'] === 'woman' &&
    $page === 'certificates'
) {

    $stmt = $conn->prepare("
        SELECT
            cert.certificate_id,
            cert.certificate_no AS certificate_number,
            cert.issued_at,
            c.title AS course_title,
            u.username AS full_name
        FROM certificates cert
        INNER JOIN enrolments e
            ON cert.enrolment_id = e.enrolment_id
        INNER JOIN courses c
            ON e.course_id = c.course_id
        INNER JOIN users u
            ON e.user_id = u.user_id
        WHERE e.user_id = ?
        ORDER BY cert.issued_at DESC
    ");

    $stmt->execute([$_SESSION['user_id']]);

    $certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


$lessons = [];

if (
    isLoggedIn() &&
    $_SESSION['role'] === 'woman' &&
    $page === 'notes'
) {

    $stmt = $conn->prepare("
        SELECT
            l.lesson_id,
            l.title,
            l.content,
            l.lesson_order,
            c.title AS course_title
        FROM lessons l
        INNER JOIN courses c
            ON l.course_id = c.course_id
        INNER JOIN enrolments e
            ON e.course_id = c.course_id
        WHERE e.user_id = ?
        ORDER BY c.title, l.lesson_order
    ");

    $stmt->execute([$_SESSION['user_id']]);

    $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Women Empowerment Courses</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f7f4fa;
    color: #333;
    line-height: 1.6;
}

header {
    background: #7b2cbf;
    padding: 15px 5%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
}

.logo {
    color: white;
    font-size: 21px;
    font-weight: bold;
    text-decoration: none;
}

nav {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

nav a {
    color: white;
    text-decoration: none;
    padding: 8px 12px;
    border-radius: 5px;
}

nav a:hover {
    background: rgba(255,255,255,.15);
}

.container {
    width: 90%;
    max-width: 1150px;
    margin: 30px auto;
}

.hero {
    background: linear-gradient(120deg,#7b2cbf,#c77dff);
    color: white;
    padding: 65px 30px;
    border-radius: 12px;
    text-align: center;
    margin-bottom: 30px;
}

.hero h1 {
    font-size: 36px;
    margin-bottom: 15px;
}

.hero p {
    margin-bottom: 20px;
}

.btn {
    display: inline-block;
    background: #7b2cbf;
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
    font-size: 15px;
}

.btn:hover {
    background: #5a189a;
}

.btn-white {
    background: white;
    color: #7b2cbf;
}

.btn-success {
    background: #198754;
}

.card {
    background: white;
    padding: 22px;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,.07);
    margin-bottom: 20px;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(230px,1fr));
    gap: 20px;
}

.course-card h3 {
    color: #7b2cbf;
    margin-bottom: 10px;
}

.course-card p {
    margin-bottom: 10px;
}

.dashboard-title {
    margin-bottom: 20px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(180px,1fr));
    gap: 18px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    border-radius: 10px;
    padding: 22px;
    text-align: center;
}

.stat-card h2 {
    color: #7b2cbf;
    font-size: 32px;
}

.dashboard-menu {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(190px,1fr));
    gap: 15px;
    margin: 25px 0;
}

.menu-card {
    background: white;
    padding: 22px;
    text-decoration: none;
    color: #333;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,.07);
}

.menu-card h3 {
    color: #7b2cbf;
    margin-bottom: 8px;
}

.progress {
    width: 100%;
    background: #e9ecef;
    height: 12px;
    border-radius: 10px;
    overflow: hidden;
    margin: 10px 0;
}

.progress-bar {
    height: 100%;
    background: #7b2cbf;
}

.form-card {
    max-width: 500px;
    margin: 30px auto;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 6px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.alert {
    padding: 13px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.success {
    background: #d1e7dd;
    color: #0f5132;
}

.error {
    background: #f8d7da;
    color: #842029;
}

.lesson {
    border-left: 4px solid #7b2cbf;
    padding: 18px;
    margin-bottom: 15px;
    background: white;
    border-radius: 7px;
}

.empty {
    background: white;
    padding: 25px;
    border-radius: 8px;
    text-align: center;
}

footer {
    background: #3c096c;
    color: white;
    padding: 25px;
    text-align: center;
    margin-top: 50px;
}

@media(max-width:700px) {

    header {
        flex-direction: column;
        align-items: flex-start;
    }

    nav {
        width: 100%;
    }

    .container {
        width: 94%;
    }

    .hero h1 {
        font-size: 27px;
    }
}

@media print {

    header, footer, .btn {
        display: none;
    }

    body {
        background: white;
    }

    .card {
        box-shadow: none;
        border: 1px solid #ddd;
    }
}

</style>

<link rel="stylesheet" href="../css/style.css?v=20261128">

</head>

<body>

<header>

    <a href="index.php?page=home" class="logo">
        Women Empowerment Courses
    </a>

    <nav>

        <a href="index.php?page=home">Home</a>

        <a href="index.php?page=courses">Courses</a>

        <?php if (
            isLoggedIn() &&
            $_SESSION['role'] === 'woman'
        ): ?>

            <a href="index.php?page=dashboard">Dashboard</a>
            <a href="index.php?page=mycourses">My Courses</a>
            <a href="index.php?page=notes">Notes</a>
            <a href="index.php?page=certificates">Certificates</a>

        <?php endif; ?>

        <?php if (
            isLoggedIn() &&
            $_SESSION['role'] === 'admin'
        ): ?>

            <a href="admin.php?page=dashboard">
                Admin Dashboard
            </a>

        <?php endif; ?>

        <?php if (
            isLoggedIn() &&
            $_SESSION['role'] === 'instructor'
        ): ?>

            <a href="index.php?page=dashboard">
                Instructor Dashboard
            </a>

        <?php endif; ?>

        <?php if (!isLoggedIn()): ?>

            <a href="index.php?page=login">Login</a>
            <a href="index.php?page=register">Register</a>

        <?php else: ?>

            <a href="index.php?page=logout">Logout</a>

        <?php endif; ?>

    </nav>

</header>

<main class="container">

<?php

if (!empty($_SESSION['success'])) {

    echo '<div class="alert success">'
        . e($_SESSION['success']) .
        '</div>';

    unset($_SESSION['success']);
}

if (!empty($_SESSION['error'])) {

    echo '<div class="alert error">'
        . e($_SESSION['error']) .
        '</div>';

    unset($_SESSION['error']);
}

?>

<?php if ($page === 'home'): ?>

    <section class="hero">

        <h1>Welcome to Women Empowerment Courses</h1>

        <p>
            Learn new skills, build confidence, develop leadership
            and create opportunities for a better future.
        </p>

        <a href="index.php?page=courses" class="btn btn-white">
            Explore Courses
        </a>

        <?php if (!isLoggedIn()): ?>

            <a href="index.php?page=register" class="btn">
                Join Us
            </a>

        <?php endif; ?>

    </section>

    <h2>Available Courses</h2>

    <br>

    <div class="grid">

        <?php foreach ($courses as $course): ?>

            <div class="card course-card">

                <h3><?= e($course['title']) ?></h3>

                <p><?= e($course['description']) ?></p>

                <p>
                    Duration:
                    <?= e($course['duration_weeks']) ?> weeks
                </p>

                <a href="index.php?page=courses" class="btn">
                    View Course
                </a>

            </div>

        <?php endforeach; ?>

    </div>

<?php elseif ($page === 'register'): ?>

    <div class="card form-card">

        <h2>Create Student Account</h2>

        <br>

        <form method="POST" action="index.php?page=register">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <div class="form-group">

                <label>Username</label>

                <input
                    type="text"
                    name="username"
                    minlength="3"
                    required
                >

            </div>

            <div class="form-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    required
                >

            </div>

            <div class="form-group">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    minlength="6"
                    required
                >

            </div>

            <div class="form-group">

                <label>Confirm Password</label>

                <input
                    type="password"
                    name="confirm_password"
                    minlength="6"
                    required
                >

            </div>

            <button type="submit" class="btn">
                Register
            </button>

        </form>

        <br>

        <p>
            Already have an account?
            <a href="index.php?page=login">Login</a>
        </p>

    </div>

<?php elseif ($page === 'login'): ?>

    <div class="card form-card">

        <h2>Login</h2>

        <p>Access your Women Empowerment account.</p>

        <br>

        <form method="POST" action="index.php?page=login">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <div class="form-group">

                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

            </div>

            <button
                type="submit"
                name="login"
                value="1"
                class="btn"
                style="width:100%;"
            >
                Login
            </button>

        </form>

        <br>

        <p>
            Don't have an account?
            <a href="index.php?page=register">Register here</a>
        </p>

    </div>

<?php elseif ($page === 'courses'): ?>

    <h1 class="dashboard-title">Available Courses</h1>

    <div class="card">

        <input
            type="text"
            id="courseSearch"
            placeholder="Search courses..."
        >

        <p id="searchMessage"></p>

    </div>

    <div class="grid" id="courseResults">

        <?php foreach ($courses as $course): ?>

            <div class="card course-card">

                <h3><?= e($course['title']) ?></h3>

                <p><?= e($course['description']) ?></p>

                <p>
                    Duration:
                    <?= e($course['duration_weeks']) ?> weeks
                </p>

                <p>
                    Instructor:
                    <?= e($course['instructor_name'] ?? 'Not assigned') ?>
                </p>

                <?php if (
                    isLoggedIn() &&
                    $_SESSION['role'] === 'woman'
                ): ?>

                    <form method="POST" action="index.php?page=courses">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e(csrf_token()) ?>"
                        >

                        <input
                            type="hidden"
                            name="course_id"
                            value="<?= e($course['course_id']) ?>"
                        >

                        <button
                            type="submit"
                            name="enrol_course"
                            class="btn"
                        >
                            Enrol Now
                        </button>

                    </form>

                <?php elseif (!isLoggedIn()): ?>

                    <a href="index.php?page=login" class="btn">
                        Login to Enrol
                    </a>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    </div>

<?php elseif ($page === 'dashboard'): ?>

    <?php if ($_SESSION['role'] === 'instructor'): ?>

        <h1 class="dashboard-title">Instructor Dashboard</h1>

        <div class="card">

            <h2>
                Welcome, <?= e($_SESSION['username']) ?>!
            </h2>

            <p>
                Welcome to Women Empowerment Courses.
                You are logged in as an instructor.
            </p>

        </div>

        <?php
        $stmt = $conn->prepare("
            SELECT course_id, title, description, duration_weeks
            FROM courses
            WHERE instructor_id = ?
            ORDER BY course_id DESC
        ");

        $stmt->execute([$_SESSION['user_id']]);

        $instructorCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <h2>My Assigned Courses</h2>

        <br>

        <div class="grid">

            <?php foreach ($instructorCourses as $course): ?>

                <div class="card">

                    <h3><?= e($course['title']) ?></h3>

                    <p><?= e($course['description']) ?></p>

                    <p>
                        Duration:
                        <?= e($course['duration_weeks']) ?> weeks
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

        <?php if (empty($instructorCourses)): ?>

            <div class="empty">
                No courses have been assigned to you yet.
            </div>

        <?php endif; ?>

    <?php else: ?>

        <?php

        $totalCourses = count($myCourses);
        $completedCourses = 0;
        $totalProgress = 0;

        foreach ($myCourses as $item) {

            $totalProgress += (float)$item['progress_pct'];

            if ($item['progress_pct'] >= 100) {
                $completedCourses++;
            }
        }

        $averageProgress = $totalCourses > 0
            ? round($totalProgress / $totalCourses)
            : 0;

        $stmt = $conn->prepare("
            SELECT COUNT(*)
            FROM certificates cert
            INNER JOIN enrolments e
                ON cert.enrolment_id = e.enrolment_id
            WHERE e.user_id = ?
        ");

        $stmt->execute([$_SESSION['user_id']]);

        $totalCertificates = $stmt->fetchColumn();

        ?>

        <h1 class="dashboard-title">Student Dashboard</h1>

        <div class="card">

            <h2>
                Welcome, <?= e($_SESSION['username']) ?>!
            </h2>

            <p>
                Continue learning and developing your skills.
            </p>

        </div>

        <div class="stats">

            <div class="stat-card">
                <h2><?= e($totalCourses) ?></h2>
                <p>My Courses</p>
            </div>

            <div class="stat-card">
                <h2><?= e($completedCourses) ?></h2>
                <p>Completed Courses</p>
            </div>

            <div class="stat-card">
                <h2><?= e($averageProgress) ?>%</h2>
                <p>Average Progress</p>
            </div>

            <div class="stat-card">
                <h2><?= e($totalCertificates) ?></h2>
                <p>Certificates</p>
            </div>

        </div>

        <h2>Student Features</h2>

        <div class="dashboard-menu">

            <a href="index.php?page=home" class="menu-card">
                <h3>Home</h3>
                <p>Return to home.</p>
            </a>

            <a href="index.php?page=courses" class="menu-card">
                <h3>Courses</h3>
                <p>Explore available courses.</p>
            </a>

            <a href="index.php?page=mycourses" class="menu-card">
                <h3>My Courses</h3>
                <p>View your enrolled courses.</p>
            </a>

            <a href="index.php?page=notes" class="menu-card">
                <h3>Notes</h3>
                <p>Read learning materials.</p>
            </a>

            <a href="index.php?page=certificates" class="menu-card">
                <h3>Certificates</h3>
                <p>View earned certificates.</p>
            </a>

        </div>

        <h2>My Learning Progress</h2>

        <br>

        <?php if (empty($myCourses)): ?>

            <div class="empty">

                <p>You have not enrolled in any course yet.</p>

                <a href="index.php?page=courses" class="btn">
                    Explore Courses
                </a>

            </div>

        <?php else: ?>

            <?php foreach ($myCourses as $item): ?>

                <div class="card">

                    <h3><?= e($item['title']) ?></h3>

                    <p>
                        Progress:
                        <?= e($item['progress_pct']) ?>%
                    </p>

                    <div class="progress">

                        <div
                            class="progress-bar"
                            style="width:<?= max(0,min(100,(float)$item['progress_pct'])) ?>%"
                        ></div>

                    </div>

                    <a href="index.php?page=mycourses" class="btn">
                        View Course
                    </a>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    <?php endif; ?>

<?php elseif ($page === 'mycourses'): ?>

    <h1 class="dashboard-title">My Courses</h1>

    <?php if (empty($myCourses)): ?>

        <div class="empty">

            <h3>You have not joined any course.</h3>

            <a href="index.php?page=courses" class="btn">
                Explore Courses
            </a>

        </div>

    <?php else: ?>

        <div class="grid">

            <?php foreach ($myCourses as $item): ?>

                <div class="card course-card">

                    <h3><?= e($item['title']) ?></h3>

                    <p><?= e($item['description']) ?></p>

                    <p>
                        Duration:
                        <?= e($item['duration_weeks']) ?> weeks
                    </p>

                    <p>
                        Progress:
                        <?= e($item['progress_pct']) ?>%
                    </p>

                    <div class="progress">

                        <div
                            class="progress-bar"
                            style="width:<?= max(0,min(100,(float)$item['progress_pct'])) ?>%"
                        ></div>

                    </div>

                    <a href="index.php?page=notes" class="btn">
                        Study Notes
                    </a>

                    <?php if ($item['progress_pct'] < 100): ?>

                        <form
                            method="POST"
                            action="index.php?page=finish"
                            style="margin-top:12px;"
                        >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= e(csrf_token()) ?>"
                            >

                            <input
                                type="hidden"
                                name="course_id"
                                value="<?= e($item['course_id']) ?>"
                            >

                            <button
                                type="submit"
                                class="btn btn-success"
                                onclick="return confirm('Have you completed this course?')"
                            >
                                Mark Course Complete
                            </button>

                        </form>

                    <?php else: ?>

                        <p style="color:green;font-weight:bold;">
                            Course Completed!
                        </p>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

<?php elseif ($page === 'notes'): ?>

    <h1 class="dashboard-title">My Learning Notes</h1>

    <?php if (empty($lessons)): ?>

        <div class="empty">

            <p>
                No lessons are available for your enrolled courses.
            </p>

            <a href="index.php?page=courses" class="btn">
                Explore Courses
            </a>

        </div>

    <?php else: ?>

        <?php foreach ($lessons as $lesson): ?>

            <div class="lesson">

                <h3><?= e($lesson['title']) ?></h3>

                <p>
                    Course:
                    <?= e($lesson['course_title']) ?>
                </p>

                <p>
                    <?= nl2br(e($lesson['content'])) ?>
                </p>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

<?php elseif ($page === 'certificates'): ?>

    <?php

    require __DIR__ . '/../app/Views/student/certificates.php';
    ?>

<?php else: ?>

    <div class="empty">

        <h2>Page Not Found</h2>

        <a href="index.php?page=home" class="btn">
            Go Home
        </a>

    </div>

<?php endif; ?>

</main>

<footer>

    <p>
        &copy; <?= date('Y') ?>
        Women Empowerment Courses. All Rights Reserved.
    </p>

</footer>

<script>


document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("courseSearch");
    const courseResults = document.getElementById("courseResults");
    const searchMessage = document.getElementById("searchMessage");

    if (!searchInput || !courseResults) {
        return;
    }

    searchInput.addEventListener("input", async function () {

        const search = searchInput.value.trim();

        try {

            const response = await fetch(
                "api/search_courses.php?search=" +
                encodeURIComponent(search)
            );

            if (!response.ok) {
                throw new Error("Search request failed.");
            }

            const data = await response.json();

            courseResults.replaceChildren();

            if (!data.success || data.courses.length === 0) {

                searchMessage.textContent = "No courses found.";
                return;
            }

            searchMessage.textContent =
                data.count + " course(s) found.";

            data.courses.forEach(function (course) {

                const card = document.createElement("div");
                card.className = "card course-card";

                const title = document.createElement("h3");
                title.textContent = course.title;

                const description = document.createElement("p");
                description.textContent = course.description;

                const duration = document.createElement("p");

                duration.textContent =
                    "Duration: " + course.duration_weeks + " weeks";

                card.appendChild(title);
                card.appendChild(description);
                card.appendChild(duration);

                courseResults.appendChild(card);

            });

        } catch (error) {

            searchMessage.textContent =
                "Unable to search courses. Please try again.";

        }

    });

});

</script>

</body>
</html>