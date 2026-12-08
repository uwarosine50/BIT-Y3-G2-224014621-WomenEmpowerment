<?php
session_start();

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->connect();



function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirectAdmin($page = 'dashboard')
{
    header("Location: admin.php?page=" . urlencode($page));
    exit;
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf()
{
    $token = $_POST['csrf_token'] ?? '';

    if (
        empty($token) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        die("Invalid CSRF token.");
    }
}

function setFlash($message, $type = 'success')
{
    $_SESSION['admin_flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

function showFlash()
{
    if (!empty($_SESSION['admin_flash'])) {
        $flash = $_SESSION['admin_flash'];
        unset($_SESSION['admin_flash']);

        echo '<div class="alert ' . e($flash['type']) . '">'
            . e($flash['message']) .
            '</div>';
    }
}


if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: index.php?page=login");
    exit;
}

$page = $_GET['page'] ?? 'dashboard';


function createCertificate($conn, $enrolmentId)
{
    $stmt = $conn->prepare("
        SELECT certificate_id
        FROM certificates
        WHERE enrolment_id = ?
        LIMIT 1
    ");

    $stmt->execute([$enrolmentId]);

    if ($stmt->fetch()) {
        return false;
    }

    do {
        $certificateNo =
            "WEC-" . date("Y") . "-" .
            strtoupper(bin2hex(random_bytes(4)));

        $stmt = $conn->prepare("
            SELECT certificate_id
            FROM certificates
            WHERE certificate_no = ?
            LIMIT 1
        ");

        $stmt->execute([$certificateNo]);

    } while ($stmt->fetch());

    $stmt = $conn->prepare("
        INSERT INTO certificates
        (enrolment_id, issued_at, certificate_no)
        VALUES (?, NOW(), ?)
    ");

    $stmt->execute([
        $enrolmentId,
        $certificateNo
    ]);

    return true;
}


/* CREATE USER */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'users' &&
    isset($_POST['add_user'])
) {
    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'woman';

    if (
        strlen($username) < 3 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 6 ||
        !in_array($role, ['woman', 'instructor', 'admin'], true)
    ) {
        setFlash("Please enter valid user information. Password must have at least 6 characters.", "error");
        redirectAdmin("users");
    }

    $stmt = $conn->prepare("
        SELECT user_id
        FROM users
        WHERE email = ?
        LIMIT 1
    ");

    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        setFlash("This email is already registered.", "error");
        redirectAdmin("users");
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO users
        (username, email, password_hash, role, created_at)
        VALUES (?, ?, ?, ?, NOW())
    ");

    $stmt->execute([
        $username,
        $email,
        $passwordHash,
        $role
    ]);

    setFlash("User created successfully.");
    redirectAdmin("users");
}

/* UPDATE USER */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'users' &&
    isset($_POST['update_user'])
) {
    verify_csrf();

    $userId = filter_var(
        $_POST['user_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? '';
    $newPassword = $_POST['password'] ?? '';

    if (
        !$userId ||
        strlen($username) < 3 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !in_array($role, ['woman', 'instructor', 'admin'], true)
    ) {
        setFlash("Invalid user information.", "error");
        redirectAdmin("users");
    }

    // Prevent changing the current admin's role.
    if (
        $userId == $_SESSION['user_id'] &&
        $role !== 'admin'
    ) {
        setFlash("You cannot remove your own administrator role.", "error");
        redirectAdmin("users");
    }

    // Check duplicate email.
    $stmt = $conn->prepare("
        SELECT user_id
        FROM users
        WHERE email = ?
          AND user_id != ?
        LIMIT 1
    ");

    $stmt->execute([$email, $userId]);

    if ($stmt->fetch()) {
        setFlash("This email belongs to another user.", "error");
        redirectAdmin("users");
    }

    if ($newPassword !== '') {

        if (strlen($newPassword) < 6) {
            setFlash("New password must have at least 6 characters.", "error");
            redirectAdmin("users");
        }

        $passwordHash = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );

        $stmt = $conn->prepare("
            UPDATE users
            SET username = ?,
                email = ?,
                role = ?,
                password_hash = ?
            WHERE user_id = ?
        ");

        $stmt->execute([
            $username,
            $email,
            $role,
            $passwordHash,
            $userId
        ]);

    } else {

        $stmt = $conn->prepare("
            UPDATE users
            SET username = ?,
                email = ?,
                role = ?
            WHERE user_id = ?
        ");

        $stmt->execute([
            $username,
            $email,
            $role,
            $userId
        ]);
    }

    setFlash("User updated successfully.");
    redirectAdmin("users");
}

/* DELETE USER */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'users' &&
    isset($_POST['delete_user'])
) {
    verify_csrf();

    $userId = filter_var(
        $_POST['user_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    if (!$userId) {
        setFlash("Invalid user ID.", "error");
        redirectAdmin("users");
    }

    // Prevent deleting the currently logged-in admin.
    if ($userId == $_SESSION['user_id']) {
        setFlash("You cannot delete your own account while logged in.", "error");
        redirectAdmin("users");
    }

    // Prevent deleting users connected to enrolments.
    $stmt = $conn->prepare("
        SELECT enrolment_id
        FROM enrolments
        WHERE user_id = ?
        LIMIT 1
    ");

    $stmt->execute([$userId]);

    if ($stmt->fetch()) {
        setFlash("Cannot delete this user because they have course enrolments.", "error");
        redirectAdmin("users");
    }

    // Prevent deleting instructors assigned to courses.
    $stmt = $conn->prepare("
        SELECT course_id
        FROM courses
        WHERE instructor_id = ?
        LIMIT 1
    ");

    $stmt->execute([$userId]);

    if ($stmt->fetch()) {
        setFlash("Cannot delete this user because they are assigned to courses.", "error");
        redirectAdmin("users");
    }

    $stmt = $conn->prepare("
        DELETE FROM users
        WHERE user_id = ?
    ");

    $stmt->execute([$userId]);

    setFlash("User deleted successfully.");
    redirectAdmin("users");
}


/* ADD COURSE */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'courses' &&
    isset($_POST['add_course'])
) {
    verify_csrf();

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $duration = filter_var(
        $_POST['duration_weeks'] ?? '',
        FILTER_VALIDATE_INT
    );

    if (
        strlen($title) < 3 ||
        $description === '' ||
        !$duration ||
        $duration < 1
    ) {
        setFlash("Invalid course information.", "error");
        redirectAdmin("courses");
    }

    $stmt = $conn->prepare("
        INSERT INTO courses
        (title, description, instructor_id, created_at, duration_weeks)
        VALUES (?, ?, ?, NOW(), ?)
    ");

    $stmt->execute([
        $title,
        $description,
        $_SESSION['user_id'],
        $duration
    ]);

    setFlash("Course added successfully.");
    redirectAdmin("courses");
}

/* UPDATE COURSE */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'courses' &&
    isset($_POST['update_course'])
) {
    verify_csrf();

    $id = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $duration = filter_var(
        $_POST['duration_weeks'] ?? '',
        FILTER_VALIDATE_INT
    );

    if (
        !$id ||
        strlen($title) < 3 ||
        $description === '' ||
        !$duration ||
        $duration < 1
    ) {
        setFlash("Invalid course information.", "error");
        redirectAdmin("courses");
    }

    $stmt = $conn->prepare("
        UPDATE courses
        SET title = ?,
            description = ?,
            duration_weeks = ?
        WHERE course_id = ?
    ");

    $stmt->execute([
        $title,
        $description,
        $duration,
        $id
    ]);

    setFlash("Course updated successfully.");
    redirectAdmin("courses");
}

/* DELETE COURSE */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'courses' &&
    isset($_POST['delete_course'])
) {
    verify_csrf();

    $id = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);

    if (!$id) {
        setFlash("Invalid course ID.", "error");
        redirectAdmin("courses");
    }

    $stmt = $conn->prepare("
        DELETE FROM courses
        WHERE course_id = ?
    ");

    $stmt->execute([$id]);

    setFlash("Course deleted successfully.");
    redirectAdmin("courses");
}



/* ADD LESSON */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'lessons' &&
    isset($_POST['add_lesson'])
) {
    verify_csrf();

    $courseId = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $order = filter_var($_POST['lesson_order'] ?? '', FILTER_VALIDATE_INT);

    if (!$courseId || $title === '' || $content === '' || !$order || $order < 1) {
        setFlash("Invalid lesson information.", "error");
        redirectAdmin("lessons");
    }

    $stmt = $conn->prepare("
        INSERT INTO lessons
        (course_id, title, content, lesson_order)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        $courseId,
        $title,
        $content,
        $order
    ]);

    setFlash("Lesson added successfully.");
    redirectAdmin("lessons");
}

/* UPDATE LESSON */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'lessons' &&
    isset($_POST['update_lesson'])
) {
    verify_csrf();

    $id = filter_var($_POST['lesson_id'] ?? '', FILTER_VALIDATE_INT);
    $courseId = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $order = filter_var($_POST['lesson_order'] ?? '', FILTER_VALIDATE_INT);

    if (!$id || !$courseId || $title === '' || $content === '' || !$order || $order < 1) {
        setFlash("Invalid lesson information.", "error");
        redirectAdmin("lessons");
    }

    $stmt = $conn->prepare("
        UPDATE lessons
        SET course_id = ?,
            title = ?,
            content = ?,
            lesson_order = ?
        WHERE lesson_id = ?
    ");

    $stmt->execute([
        $courseId,
        $title,
        $content,
        $order,
        $id
    ]);

    setFlash("Lesson updated successfully.");
    redirectAdmin("lessons");
}

/* DELETE LESSON */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'lessons' &&
    isset($_POST['delete_lesson'])
) {
    verify_csrf();

    $id = filter_var($_POST['lesson_id'] ?? '', FILTER_VALIDATE_INT);

    if (!$id) {
        setFlash("Invalid lesson ID.", "error");
        redirectAdmin("lessons");
    }

    $stmt = $conn->prepare("
        DELETE FROM lessons
        WHERE lesson_id = ?
    ");

    $stmt->execute([$id]);

    setFlash("Lesson deleted successfully.");
    redirectAdmin("lessons");
}


/* CREATE ENROLMENT */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'enrolments' &&
    isset($_POST['add_enrolment'])
) {
    verify_csrf();

    $userId = filter_var($_POST['user_id'] ?? '', FILTER_VALIDATE_INT);
    $courseId = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);

    if (!$userId || !$courseId) {
        setFlash("Select a student and course.", "error");
        redirectAdmin("enrolments");
    }

    $stmt = $conn->prepare("
        SELECT user_id
        FROM users
        WHERE user_id = ?
          AND role = 'woman'
    ");

    $stmt->execute([$userId]);

    if (!$stmt->fetch()) {
        setFlash("Student does not exist.", "error");
        redirectAdmin("enrolments");
    }

    $stmt = $conn->prepare("
        SELECT course_id
        FROM courses
        WHERE course_id = ?
    ");

    $stmt->execute([$courseId]);

    if (!$stmt->fetch()) {
        setFlash("Course does not exist.", "error");
        redirectAdmin("enrolments");
    }

    $stmt = $conn->prepare("
        SELECT enrolment_id
        FROM enrolments
        WHERE user_id = ?
          AND course_id = ?
    ");

    $stmt->execute([$userId, $courseId]);

    if ($stmt->fetch()) {
        setFlash("Student is already enrolled in this course.", "error");
        redirectAdmin("enrolments");
    }

    $stmt = $conn->prepare("
        INSERT INTO enrolments
        (user_id, course_id, enrolled_at, progress_pct)
        VALUES (?, ?, NOW(), 0)
    ");

    $stmt->execute([$userId, $courseId]);

    setFlash("Student enrolled successfully.");
    redirectAdmin("enrolments");
}

/* UPDATE ENROLMENT */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'enrolments' &&
    isset($_POST['update_enrolment'])
) {
    verify_csrf();

    $id = filter_var($_POST['enrolment_id'] ?? '', FILTER_VALIDATE_INT);
    $progress = filter_var($_POST['progress_pct'] ?? '', FILTER_VALIDATE_FLOAT);

    if (
        !$id ||
        $progress === false ||
        $progress < 0 ||
        $progress > 100
    ) {
        setFlash("Progress must be between 0 and 100.", "error");
        redirectAdmin("enrolments");
    }

    try {
        $conn->beginTransaction();

        $stmt = $conn->prepare("
            SELECT enrolment_id
            FROM enrolments
            WHERE enrolment_id = ?
        ");

        $stmt->execute([$id]);

        if (!$stmt->fetch()) {
            throw new Exception("Enrolment not found.");
        }

        $stmt = $conn->prepare("
            UPDATE enrolments
            SET progress_pct = ?
            WHERE enrolment_id = ?
        ");

        $stmt->execute([$progress, $id]);

        if ($progress >= 100) {
            createCertificate($conn, $id);
        }

        $conn->commit();

        setFlash("Enrolment updated successfully.");

    } catch (Throwable $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        setFlash("Unable to update enrolment.", "error");
    }

    redirectAdmin("enrolments");
}

/* DELETE ENROLMENT */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'enrolments' &&
    isset($_POST['delete_enrolment'])
) {
    verify_csrf();

    $id = filter_var($_POST['enrolment_id'] ?? '', FILTER_VALIDATE_INT);

    if (!$id) {
        setFlash("Invalid enrolment ID.", "error");
        redirectAdmin("enrolments");
    }

    $stmt = $conn->prepare("
        DELETE FROM enrolments
        WHERE enrolment_id = ?
    ");

    $stmt->execute([$id]);

    setFlash("Enrolment deleted successfully.");
    redirectAdmin("enrolments");
}


/* CREATE CERTIFICATE */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'certificates' &&
    isset($_POST['create_certificate'])
) {
    verify_csrf();

    $id = filter_var($_POST['enrolment_id'] ?? '', FILTER_VALIDATE_INT);

    if (!$id) {
        setFlash("Invalid enrolment.", "error");
        redirectAdmin("certificates");
    }

    $stmt = $conn->prepare("
        SELECT progress_pct
        FROM enrolments
        WHERE enrolment_id = ?
    ");

    $stmt->execute([$id]);

    $enrolment = $stmt->fetch();

    if (!$enrolment || $enrolment['progress_pct'] < 100) {
        setFlash("Only completed courses can receive certificates.", "error");
        redirectAdmin("certificates");
    }

    try {
        createCertificate($conn, $id);
        setFlash("Certificate created successfully.");
    } catch (PDOException $e) {
        setFlash("Unable to create certificate.", "error");
    }

    redirectAdmin("certificates");
}

/* UPDATE CERTIFICATE */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'certificates' &&
    isset($_POST['update_certificate'])
) {
    verify_csrf();

    $id = filter_var($_POST['certificate_id'] ?? '', FILTER_VALIDATE_INT);
    $number = trim($_POST['certificate_no'] ?? '');
    $date = trim($_POST['issued_at'] ?? '');

    if (!$id || strlen($number) < 5 || $date === '') {
        setFlash("Invalid certificate information.", "error");
        redirectAdmin("certificates");
    }

    $stmt = $conn->prepare("
        SELECT certificate_id
        FROM certificates
        WHERE certificate_no = ?
          AND certificate_id != ?
    ");

    $stmt->execute([$number, $id]);

    if ($stmt->fetch()) {
        setFlash("Certificate number already exists.", "error");
        redirectAdmin("certificates");
    }

    $stmt = $conn->prepare("
        UPDATE certificates
        SET certificate_no = ?,
            issued_at = ?
        WHERE certificate_id = ?
    ");

    $stmt->execute([$number, $date, $id]);

    setFlash("Certificate updated successfully.");
    redirectAdmin("certificates");
}

/* DELETE CERTIFICATE */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    $page === 'certificates' &&
    isset($_POST['delete_certificate'])
) {
    verify_csrf();

    $id = filter_var($_POST['certificate_id'] ?? '', FILTER_VALIDATE_INT);

    if (!$id) {
        setFlash("Invalid certificate ID.", "error");
        redirectAdmin("certificates");
    }

    $stmt = $conn->prepare("
        DELETE FROM certificates
        WHERE certificate_id = ?
    ");

    $stmt->execute([$id]);

    setFlash("Certificate deleted successfully.");
    redirectAdmin("certificates");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin - Women Empowerment Courses</title>

<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    color: #222;
    line-height: 1.6;
}

.navbar {
    background: #7b2cbf;
    color: white;
    padding: 16px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.logo {
    color: white;
    font-size: 21px;
    font-weight: bold;
    text-decoration: none;
}

.nav-links {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.nav-links a {
    color: white;
    text-decoration: none;
    padding: 8px 12px;
    border-radius: 6px;
}

.nav-links a:hover {
    background: rgba(255,255,255,.15);
}

.container {
    width: 92%;
    max-width: 1200px;
    margin: 30px auto;
}

h1, h2 {
    margin-bottom: 15px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
    box-shadow: 0 3px 12px rgba(0,0,0,.08);
}

.alert {
    padding: 14px;
    border-radius: 7px;
    margin-bottom: 20px;
}

.alert.success {
    background: #d1e7dd;
    color: #0f5132;
}

.alert.error {
    background: #f8d7da;
    color: #842029;
}

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat {
    background: white;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 3px 12px rgba(0,0,0,.08);
}

.stat h2 {
    color: #7b2cbf;
    font-size: 34px;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 6px;
}

input, textarea, select {
    width: 100%;
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
}

textarea {
    min-height: 100px;
    resize: vertical;
}

.btn {
    display: inline-block;
    background: #7b2cbf;
    color: white;
    border: none;
    padding: 9px 15px;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
    margin: 3px;
}

.btn:hover {
    background: #5a189a;
}

.btn-danger {
    background: #d00000;
}

.btn-success {
    background: #198754;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: white;
}

th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
    vertical-align: top;
}

th {
    background: #7b2cbf;
    color: white;
}

tr:nth-child(even) {
    background: #f9f9f9;
}

details {
    margin: 5px 0;
}

summary {
    cursor: pointer;
}

@media(max-width:768px) {

    .navbar {
        flex-direction: column;
        align-items: flex-start;
    }

    .nav-links {
        width: 100%;
    }

    .container {
        width: 95%;
    }

    table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }

}

</style>

</head>

<body>

<nav class="navbar">

    <a href="admin.php?page=dashboard" class="logo">
        Women Empowerment Admin
    </a>

    <div class="nav-links">

        <a href="admin.php?page=dashboard">Dashboard</a>

        <a href="index.php?page=home">Home</a>

        <a href="admin.php?page=users">Users</a>

        <a href="admin.php?page=courses">Courses</a>

        <a href="admin.php?page=lessons">Notes</a>

        <a href="admin.php?page=enrolments">Enrolments</a>

        <a href="admin.php?page=certificates">Certificates</a>

        <a href="index.php?page=logout">Logout</a>

    </div>

</nav>

<main class="container">

<?php showFlash(); ?>


<?php if ($page === 'dashboard'): ?>

    <?php

    $userCount = $conn->query("
        SELECT COUNT(*) FROM users
    ")->fetchColumn();

    $courseCount = $conn->query("
        SELECT COUNT(*) FROM courses
    ")->fetchColumn();

    $enrolmentCount = $conn->query("
        SELECT COUNT(*) FROM enrolments
    ")->fetchColumn();

    $certificateCount = $conn->query("
        SELECT COUNT(*) FROM certificates
    ")->fetchColumn();

    ?>

    <h1>Admin Dashboard</h1>

    <div class="stats">

        <div class="stat">
            <h2><?= e($userCount) ?></h2>
            <p>Users</p>
        </div>

        <div class="stat">
            <h2><?= e($courseCount) ?></h2>
            <p>Courses</p>
        </div>

        <div class="stat">
            <h2><?= e($enrolmentCount) ?></h2>
            <p>Enrolments</p>
        </div>

        <div class="stat">
            <h2><?= e($certificateCount) ?></h2>
            <p>Certificates</p>
        </div>

    </div>

    <div class="card">

        <h2>
            Welcome, <?= e($_SESSION['username'] ?? 'Admin') ?>
        </h2>

        <p>
            Manage users, courses, lessons, enrolments and certificates.
        </p>

    </div>




<?php elseif ($page === 'users'): ?>

    <h1>Manage Users</h1>

    <div class="card">

        <h2>Add New User</h2>

        <form method="POST" action="admin.php?page=users">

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
                <label>Role</label>

                <select name="role" required>

                    <option value="woman">Student</option>

                    <option value="instructor">Instructor</option>

                    <option value="admin">Admin</option>

                </select>
            </div>

            <button
                type="submit"
                name="add_user"
                class="btn btn-success"
            >
                Add User
            </button>

        </form>

    </div>

    <?php

    $users = $conn->query("
        SELECT user_id, username, email, role, created_at
        FROM users
        ORDER BY user_id DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    ?>

    <div class="card">

        <h2>All Users</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($users as $user): ?>

                <tr>

                    <td><?= e($user['user_id']) ?></td>

                    <td><?= e($user['username']) ?></td>

                    <td><?= e($user['email']) ?></td>

                    <td><?= e($user['role']) ?></td>

                    <td><?= e($user['created_at']) ?></td>

                    <td>

                        <details>

                            <summary class="btn">Edit User</summary>

                            <form
                                method="POST"
                                action="admin.php?page=users"
                            >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= e(csrf_token()) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="user_id"
                                    value="<?= e($user['user_id']) ?>"
                                >

                                <div class="form-group">

                                    <label>Username</label>

                                    <input
                                        type="text"
                                        name="username"
                                        value="<?= e($user['username']) ?>"
                                        minlength="3"
                                        required
                                    >

                                </div>

                                <div class="form-group">

                                    <label>Email</label>

                                    <input
                                        type="email"
                                        name="email"
                                        value="<?= e($user['email']) ?>"
                                        required
                                    >

                                </div>

                                <div class="form-group">

                                    <label>New Password</label>

                                    <input
                                        type="password"
                                        name="password"
                                        minlength="6"
                                        placeholder="Leave empty to keep current password"
                                    >

                                </div>

                                <div class="form-group">

                                    <label>Role</label>

                                    <select name="role" required>

                                        <option
                                            value="woman"
                                            <?= $user['role'] === 'woman' ? 'selected' : '' ?>
                                        >
                                            Student
                                        </option>

                                        <option
                                            value="instructor"
                                            <?= $user['role'] === 'instructor' ? 'selected' : '' ?>
                                        >
                                            Instructor
                                        </option>

                                        <option
                                            value="admin"
                                            <?= $user['role'] === 'admin' ? 'selected' : '' ?>
                                        >
                                            Admin
                                        </option>

                                    </select>

                                </div>

                                <button
                                    type="submit"
                                    name="update_user"
                                    class="btn"
                                >
                                    Update User
                                </button>

                            </form>

                        </details>

                        <?php if ($user['user_id'] != $_SESSION['user_id']): ?>

                            <form
                                method="POST"
                                action="admin.php?page=users"
                            >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= e(csrf_token()) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="user_id"
                                    value="<?= e($user['user_id']) ?>"
                                >

                                <button
                                    type="submit"
                                    name="delete_user"
                                    class="btn btn-danger delete-btn"
                                >
                                    Delete User
                                </button>

                            </form>

                        <?php else: ?>

                            <p><strong>Current account</strong></p>

                        <?php endif; ?>

                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

    </div>



<?php elseif ($page === 'courses'): ?>

    <h1>Manage Courses</h1>

    <div class="card">

        <h2>Add New Course</h2>

        <form method="POST" action="admin.php?page=courses">

            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <div class="form-group">
                <label>Course Title</label>
                <input type="text" name="title" minlength="3" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" required></textarea>
            </div>

            <div class="form-group">
                <label>Duration in Weeks</label>
                <input type="number" name="duration_weeks" min="1" required>
            </div>

            <button class="btn btn-success" type="submit" name="add_course">
                Add Course
            </button>

        </form>

    </div>

    <?php

    $courses = $conn->query("
        SELECT c.*, u.username AS instructor_name
        FROM courses c
        LEFT JOIN users u ON c.instructor_id = u.user_id
        ORDER BY c.course_id DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    ?>

    <div class="card">

        <h2>Existing Courses</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Duration</th>
                <th>Instructor</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($courses as $course): ?>

                <tr>

                    <td><?= e($course['course_id']) ?></td>

                    <td><?= e($course['title']) ?></td>

                    <td><?= e($course['description']) ?></td>

                    <td><?= e($course['duration_weeks']) ?> weeks</td>

                    <td><?= e($course['instructor_name'] ?? 'Not assigned') ?></td>

                    <td>

                        <details>

                            <summary class="btn">Edit</summary>

                            <form method="POST" action="admin.php?page=courses">

                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                                <input type="hidden" name="course_id" value="<?= e($course['course_id']) ?>">

                                <div class="form-group">
                                    <label>Title</label>
                                    <input type="text" name="title" value="<?= e($course['title']) ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="description" required><?= e($course['description']) ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Duration</label>
                                    <input type="number" name="duration_weeks" min="1" value="<?= e($course['duration_weeks']) ?>" required>
                                </div>

                                <button class="btn" type="submit" name="update_course">
                                    Update Course
                                </button>

                            </form>

                        </details>

                        <form method="POST" action="admin.php?page=courses">

                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                            <input type="hidden" name="course_id" value="<?= e($course['course_id']) ?>">

                            <button class="btn btn-danger delete-btn" type="submit" name="delete_course">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

    </div>




<?php elseif ($page === 'lessons'): ?>

    <h1>Manage Notes / Lessons</h1>

    <?php

    $courseList = $conn->query("
        SELECT course_id, title
        FROM courses
        ORDER BY title
    ")->fetchAll(PDO::FETCH_ASSOC);

    ?>

    <div class="card">

        <h2>Add Lesson</h2>

        <form method="POST" action="admin.php?page=lessons">

            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <div class="form-group">
                <label>Course</label>

                <select name="course_id" required>

                    <option value="">Select Course</option>

                    <?php foreach ($courseList as $course): ?>

                        <option value="<?= e($course['course_id']) ?>">
                            <?= e($course['title']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label>Lesson Title</label>
                <input type="text" name="title" required>
            </div>

            <div class="form-group">
                <label>Content</label>
                <textarea name="content" required></textarea>
            </div>

            <div class="form-group">
                <label>Lesson Order</label>
                <input type="number" name="lesson_order" min="1" required>
            </div>

            <button class="btn btn-success" type="submit" name="add_lesson">
                Add Lesson
            </button>

        </form>

    </div>

    <?php

    $lessons = $conn->query("
        SELECT l.*, c.title AS course_title
        FROM lessons l
        INNER JOIN courses c ON l.course_id = c.course_id
        ORDER BY c.title, l.lesson_order
    ")->fetchAll(PDO::FETCH_ASSOC);

    ?>

    <div class="card">

        <h2>Existing Lessons</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Course</th>
                <th>Title</th>
                <th>Order</th>
                <th>Content</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($lessons as $lesson): ?>

                <tr>

                    <td><?= e($lesson['lesson_id']) ?></td>

                    <td><?= e($lesson['course_title']) ?></td>

                    <td><?= e($lesson['title']) ?></td>

                    <td><?= e($lesson['lesson_order']) ?></td>

                    <td><?= e($lesson['content']) ?></td>

                    <td>

                        <details>

                            <summary class="btn">Edit</summary>

                            <form method="POST" action="admin.php?page=lessons">

                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                                <input type="hidden" name="lesson_id" value="<?= e($lesson['lesson_id']) ?>">

                                <div class="form-group">
                                    <label>Course</label>

                                    <select name="course_id" required>

                                        <?php foreach ($courseList as $course): ?>

                                            <option
                                                value="<?= e($course['course_id']) ?>"
                                                <?= $course['course_id'] == $lesson['course_id'] ? 'selected' : '' ?>
                                            >
                                                <?= e($course['title']) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Title</label>
                                    <input type="text" name="title" value="<?= e($lesson['title']) ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Content</label>
                                    <textarea name="content" required><?= e($lesson['content']) ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Order</label>
                                    <input type="number" name="lesson_order" min="1" value="<?= e($lesson['lesson_order']) ?>" required>
                                </div>

                                <button class="btn" type="submit" name="update_lesson">
                                    Update Lesson
                                </button>

                            </form>

                        </details>

                        <form method="POST" action="admin.php?page=lessons">

                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                            <input type="hidden" name="lesson_id" value="<?= e($lesson['lesson_id']) ?>">

                            <button class="btn btn-danger delete-btn" type="submit" name="delete_lesson">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

    </div>



<?php elseif ($page === 'enrolments'): ?>

    <h1>Manage Enrolments</h1>

    <?php

    $students = $conn->query("
        SELECT user_id, username, email
        FROM users
        WHERE role = 'woman'
        ORDER BY username
    ")->fetchAll(PDO::FETCH_ASSOC);

    $courseList = $conn->query("
        SELECT course_id, title
        FROM courses
        ORDER BY title
    ")->fetchAll(PDO::FETCH_ASSOC);

    ?>

    <div class="card">

        <h2>Register Student in a Course</h2>

        <form method="POST" action="admin.php?page=enrolments">

            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <div class="form-group">
                <label>Select Student</label>

                <select name="user_id" required>

                    <option value="">Choose Student</option>

                    <?php foreach ($students as $student): ?>

                        <option value="<?= e($student['user_id']) ?>">
                            <?= e($student['username']) ?> - <?= e($student['email']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label>Select Course</label>

                <select name="course_id" required>

                    <option value="">Choose Course</option>

                    <?php foreach ($courseList as $course): ?>

                        <option value="<?= e($course['course_id']) ?>">
                            <?= e($course['title']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <button class="btn btn-success" type="submit" name="add_enrolment">
                Enrol Student
            </button>

        </form>

    </div>

    <?php

    $enrolments = $conn->query("
        SELECT
            e.enrolment_id,
            e.enrolled_at,
            e.progress_pct,
            u.username,
            u.email,
            c.title
        FROM enrolments e
        INNER JOIN users u ON e.user_id = u.user_id
        INNER JOIN courses c ON e.course_id = c.course_id
        ORDER BY e.enrolment_id DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    ?>

    <div class="card">

        <h2>All Student Enrolments</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Email</th>
                <th>Course</th>
                <th>Enrolled At</th>
                <th>Progress</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($enrolments as $enrolment): ?>

                <tr>

                    <td><?= e($enrolment['enrolment_id']) ?></td>

                    <td><?= e($enrolment['username']) ?></td>

                    <td><?= e($enrolment['email']) ?></td>

                    <td><?= e($enrolment['title']) ?></td>

                    <td><?= e($enrolment['enrolled_at']) ?></td>

                    <td><?= e($enrolment['progress_pct']) ?>%</td>

                    <td>

                        <details>

                            <summary class="btn">Update Progress</summary>

                            <form method="POST" action="admin.php?page=enrolments">

                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                                <input type="hidden" name="enrolment_id" value="<?= e($enrolment['enrolment_id']) ?>">

                                <div class="form-group">

                                    <label>Progress (%)</label>

                                    <input
                                        type="number"
                                        name="progress_pct"
                                        min="0"
                                        max="100"
                                        step="0.01"
                                        value="<?= e($enrolment['progress_pct']) ?>"
                                        required
                                    >

                                </div>

                                <button class="btn btn-success" type="submit" name="update_enrolment">
                                    Save Progress
                                </button>

                            </form>

                        </details>

                        <form method="POST" action="admin.php?page=enrolments">

                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                            <input type="hidden" name="enrolment_id" value="<?= e($enrolment['enrolment_id']) ?>">

                            <button class="btn btn-danger delete-btn" type="submit" name="delete_enrolment">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

    </div>



<?php elseif ($page === 'certificates'): ?>

    <h1>Manage Certificates</h1>

    <?php

    $completedEnrolments = $conn->query("
        SELECT
            e.enrolment_id,
            u.username,
            c.title,
            e.progress_pct
        FROM enrolments e
        INNER JOIN users u ON e.user_id = u.user_id
        INNER JOIN courses c ON e.course_id = c.course_id
        LEFT JOIN certificates cert ON e.enrolment_id = cert.enrolment_id
        WHERE e.progress_pct >= 100
          AND cert.certificate_id IS NULL
        ORDER BY e.enrolment_id DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    ?>

    <div class="card">

        <h2>Create Certificate</h2>

        <?php if (empty($completedEnrolments)): ?>

            <p>No completed enrolments waiting for certificates.</p>

        <?php else: ?>

            <form method="POST" action="admin.php?page=certificates">

                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                <div class="form-group">

                    <label>Completed Enrolment</label>

                    <select name="enrolment_id" required>

                        <option value="">Select enrolment</option>

                        <?php foreach ($completedEnrolments as $item): ?>

                            <option value="<?= e($item['enrolment_id']) ?>">
                                <?= e($item['username']) ?> -
                                <?= e($item['title']) ?> -
                                <?= e($item['progress_pct']) ?>%
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <button class="btn btn-success" type="submit" name="create_certificate">
                    Create Certificate
                </button>

            </form>

        <?php endif; ?>

    </div>

    <?php

    $certificates = $conn->query("
        SELECT
            cert.certificate_id,
            cert.enrolment_id,
            cert.certificate_no,
            cert.issued_at,
            u.username,
            u.email,
            c.title,
            e.progress_pct
        FROM certificates cert
        INNER JOIN enrolments e ON cert.enrolment_id = e.enrolment_id
        INNER JOIN users u ON e.user_id = u.user_id
        INNER JOIN courses c ON e.course_id = c.course_id
        ORDER BY cert.certificate_id DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    ?>

    <div class="card">

        <h2>All Certificates</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Email</th>
                <th>Course</th>
                <th>Progress</th>
                <th>Certificate No</th>
                <th>Issued At</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($certificates as $certificate): ?>

                <tr>

                    <td><?= e($certificate['certificate_id']) ?></td>

                    <td><?= e($certificate['username']) ?></td>

                    <td><?= e($certificate['email']) ?></td>

                    <td><?= e($certificate['title']) ?></td>

                    <td><?= e($certificate['progress_pct']) ?>%</td>

                    <td><?= e($certificate['certificate_no']) ?></td>

                    <td><?= e($certificate['issued_at']) ?></td>

                    <td>

                        <details>

                            <summary class="btn">Edit</summary>

                            <form method="POST" action="admin.php?page=certificates">

                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                                <input type="hidden" name="certificate_id" value="<?= e($certificate['certificate_id']) ?>">

                                <div class="form-group">

                                    <label>Certificate Number</label>

                                    <input
                                        type="text"
                                        name="certificate_no"
                                        value="<?= e($certificate['certificate_no']) ?>"
                                        required
                                        minlength="5"
                                    >

                                </div>

                                <div class="form-group">

                                    <label>Issue Date</label>

                                    <input
                                        type="datetime-local"
                                        name="issued_at"
                                        value="<?= e(date('Y-m-d\TH:i', strtotime($certificate['issued_at']))) ?>"
                                        required
                                    >

                                </div>

                                <button class="btn" type="submit" name="update_certificate">
                                    Update Certificate
                                </button>

                            </form>

                        </details>

                        <form method="POST" action="admin.php?page=certificates">

                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                            <input type="hidden" name="certificate_id" value="<?= e($certificate['certificate_id']) ?>">

                            <button class="btn btn-danger delete-btn" type="submit" name="delete_certificate">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

    </div>


<?php else: ?>

    <div class="card">

        <h2>Page Not Found</h2>

        <a href="admin.php?page=dashboard" class="btn">
            Back to Dashboard
        </a>

    </div>

<?php endif; ?>

</main>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const deleteButtons = document.querySelectorAll(".delete-btn");

    deleteButtons.forEach(function (button) {

        button.addEventListener("click", function (event) {

            const confirmed = confirm(
                "Are you sure you want to delete this item?"
            );

            if (!confirmed) {
                event.preventDefault();
            }

        });

    });

});

</script>

</body>
</html>