<?php
require __DIR__ . '/../layouts/header.php';
?>

<div class="admin-dashboard">

    <div class="admin-welcome">
        <h1>Admin Dashboard</h1>
        <p>Welcome to Women Empowerment Courses Management System.</p>
    </div>

    <div class="admin-cards">

        <div class="admin-card">
            <h2>📚 Manage Courses</h2>
            <p>Add, edit and delete courses.</p>
            <a href="index.php?page=admin-courses" class="admin-btn">
                Manage Courses
            </a>
        </div>

        <div class="admin-card">
            <h2>➕ Add Course</h2>
            <p>Create a new learning course.</p>
            <a href="index.php?page=admin-create-course" class="admin-btn">
                Add New Course
            </a>
        </div>

        <div class="admin-card">
            <h2>🎓 Student Courses</h2>
            <p>Manage learning opportunities for women.</p>
            <a href="index.php?page=admin-courses" class="admin-btn">
                View Courses
            </a>
        </div>
<div class="admin-card">

    <h2>📝 Manage Course Notes</h2>

    <p>Add, edit and delete learning notes.</p>

    <a href="index.php?page=admin-notes" class="admin-btn">
        Manage Notes
    </a>

</div>
<div class="admin-cards">

    <div class="admin-card">
        <h2>👩‍🎓</h2>
        <h3>Total Students</h3>
        <h1><?= (int) $stats['students'] ?></h1>
    </div>

    <div class="admin-card">
        <h2>📚</h2>
        <h3>Total Courses</h3>
        <h1><?= (int) $stats['courses'] ?></h1>
    </div>

    <div class="admin-card">
        <h2>📝</h2>
        <h3>Total Enrollments</h3>
        <h1><?= (int) $stats['enrollments'] ?></h1>

        <a href="index.php?page=admin-enrollments"
           class="admin-btn">
            View Enrollments
        </a>
    </div>

    <div class="admin-card">
        <h2>🏆</h2>
        <h3>Total Certificates</h3>
        <h1><?= (int) $stats['certificates'] ?></h1>

        <a href="index.php?page=admin-certificates"
           class="admin-btn">
            View Certificates
        </a>
    </div>

</div>
    </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>