<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women Empowerment Courses</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php?page=home" class="logo">
        WOMEN <span>EMPOWERMENT</span>
    </a>

    <nav>
        <a href="index.php?page=home">Home</a>
        <a href="index.php?page=courses">Courses</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="index.php?page=dashboard">Dashboard</a>
            <a href="index.php?page=mycourses">My Courses</a>
            <a href="index.php?page=certificates">Certificates</a>
            <a href="index.php?page=logout">Logout</a>
        <?php else: ?>
            <a href="index.php?page=login">Login</a>
            <a href="index.php?page=register">Register</a>
        <?php endif; ?>
    </nav>
</header>

<main>