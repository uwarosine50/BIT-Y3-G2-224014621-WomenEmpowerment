
<?php require __DIR__ . '/../layouts/header.php'; ?>

<?php

$totalLessons = count($lessons);
$completedLessons = 0;

foreach ($lessons as $lesson) {
    if ((int)$lesson['completed'] === 1) {
        $completedLessons++;
    }
}

$progress = $totalLessons > 0
    ? round(($completedLessons / $totalLessons) * 100)
    : 0;

?>

<div class="lessons-page">

    <!-- PAGE HEADER -->

    <section class="lessons-header">
        <span class="header-icon">📚</span>
        <h1>My Course Lessons</h1>
        <p>Learn new skills, develop your knowledge and empower your future.</p>
    </section>

    <!-- COURSE PROGRESS -->

    <section class="progress-card">

        <div class="progress-heading">
            <div>
                <h2>Course Progress</h2>
                <p>Track your learning journey.</p>
            </div>

            <div class="progress-percentage">
                <?= $progress ?>%
            </div>
        </div>

        <div class="progress-bar">
            <div class="progress-fill"
                 style="width: <?= $progress ?>%;">
            </div>
        </div>

        <div class="progress-details">
            <span><?= $completedLessons ?> lessons completed</span>
            <span><?= $totalLessons ?> total lessons</span>
        </div>

    </section>

    <!-- LESSONS -->

    <section class="lessons-section">

        <h2 class="section-title">📖 Available Lessons</h2>

        <div class="lessons-grid">

            <?php if (empty($lessons)): ?>

                <div class="lesson-card">
                    <h2>No Lessons Available</h2>
                    <p>There are no lessons in this course yet.</p>
                </div>

            <?php else: ?>

                <?php foreach ($lessons as $index => $lesson): ?>

                    <div class="lesson-card">

                        <div class="lesson-number">
                            Lesson <?= $index + 1 ?>
                        </div>

                        <h3>
                            <?= htmlspecialchars($lesson['title']) ?>
                        </h3>

                        <div class="lesson-content">
                            <?= nl2br(htmlspecialchars($lesson['content'])) ?>
                        </div>

                        <div class="lesson-footer">

                            <?php if ((int)$lesson['completed'] === 1): ?>

                                <span class="completed-label">
                                    ✓ Completed
                                </span>

                            <?php else: ?>

                                <form method="POST"
                                      action="index.php?page=complete-lesson">

                                    <input
                                        type="hidden"
                                        name="lesson_id"
                                        value="<?= (int)$lesson['lesson_id'] ?>"
                                    >

                                    <button type="submit" class="complete-btn">
                                        Mark as Completed ✓
                                    </button>

                                </form>

                            <?php endif; ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </section>

    <!-- COURSE COMPLETION -->

    <?php if ($totalLessons > 0 && $completedLessons === $totalLessons): ?>

        <section class="congratulations-card">

            <div class="congratulations-icon">🎉</div>

            <h2>Congratulations!</h2>

            <p>
                You have successfully completed all lessons in this course.
            </p>

            <h3>Course Completed: 100%</h3>

            <p>Keep learning and continue empowering yourself!</p>

        </section>

    <?php endif; ?>

    <!-- ACTION BUTTONS -->

    <div class="course-actions">

        <a href="index.php?page=certificates"
           class="certificate-btn">
            🏆 View My Certificate
        </a>

        <a href="index.php?page=my-courses"
           class="back-btn">
            ← Back to My Courses
        </a>

    </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
