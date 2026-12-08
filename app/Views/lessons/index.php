<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="page-heading">
    <h1>Course Lessons</h1>
    <p>Study each lesson and mark it as complete.</p>
</section>

<div class="lesson-list">

    <?php if (empty($lessons)): ?>

        <div class="card">
            <p>No lessons are available for this course.</p>
        </div>

    <?php else: ?>

        <?php foreach ($lessons as $lesson): ?>

            <div class="lesson-card">

                <h2>
                    <?= (int)$lesson['lesson_order'] ?>.
                    <?= e($lesson['title']) ?>
                </h2>

                <p><?= e($lesson['content']) ?></p>

                <?php if ((int)$lesson['completed'] === 1): ?>

                    <span class="completed">Completed ✓</span>

                <?php else: ?>

                    <form method="POST"
                          action="index.php?page=complete-lesson">

                        <input type="hidden" name="csrf_token"
                               value="<?= e(csrf_token()) ?>">

                        <input type="hidden" name="lesson_id"
                               value="<?= (int)$lesson['lesson_id'] ?>">

                        <button type="submit">Mark as Complete</button>
                    </form>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>