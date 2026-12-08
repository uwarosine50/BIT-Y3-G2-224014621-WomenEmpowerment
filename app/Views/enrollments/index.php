<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="courses-section">

    <div class="section-header">
        <h1>My Enrolled Courses</h1>
        <p>Continue learning and developing your skills.</p>
    </div>

    <?php if (!empty($enrollments)): ?>

        <div class="courses-grid">

            <?php foreach ($enrollments as $enrollment): ?>

                <div class="course-card">

                    <h2><?= e($enrollment['title']) ?></h2>

                    <p>
                        <?= e($enrollment['description'] ?? '') ?>
                    </p>

                    <p>
                        <strong>Progress:</strong>
                        <?= (int)($enrollment['progress'] ?? 0) ?>%
                    </p>

                    <a class="btn"
                       href="index.php?page=lessons&course_id=<?= (int)$enrollment['course_id'] ?>">
                        Continue Learning
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty-message">
            <h2>You have not enrolled in any course yet.</h2>
            <p>Explore our courses and start learning today.</p>

            <a href="index.php?page=courses" class="btn">
                Browse Courses
            </a>
        </div>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>