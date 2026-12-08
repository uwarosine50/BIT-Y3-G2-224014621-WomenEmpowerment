<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container">

    <h2>Manage Courses</h2>

    <a href="index.php?page=admin-create-course" class="button">
        Add New Course
    </a>

    <div class="course-grid">

        <?php foreach ($courses as $course): ?>

            <div class="card">

                <h3><?= e($course['title']) ?></h3>

                <p><?= e($course['description']) ?></p>

                <p>
                    Duration:
                    <?= e($course['duration_weeks']) ?> weeks
                </p>

                <a
                    href="index.php?page=admin-edit-course&id=<?= (int)$course['course_id'] ?>"
                    class="button">
                    Edit
                </a>

                <form method="POST" action="index.php?page=admin-delete-course"
                      onsubmit="return confirm('Are you sure you want to delete this course?');">

                    <input type="hidden" name="csrf_token"
                           value="<?= e(csrf_token()) ?>">

                    <input type="hidden" name="course_id"
                           value="<?= (int)$course['course_id'] ?>">

                    <button type="submit" class="button">
                        Delete
                    </button>

                </form>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>