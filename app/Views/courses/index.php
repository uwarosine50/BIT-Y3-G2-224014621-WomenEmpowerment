<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="courses-section">

    <div class="section-header">
        <h1>Women Empowerment Courses</h1>
        <p>Choose a course and start learning today.</p>
    </div>

    <div class="courses-grid">

        <?php if (!empty($courses)): ?>

            <?php foreach ($courses as $course): ?>

                <div class="course-card">

                    <h2><?= e($course['title']) ?></h2>

                    <p><?= e($course['description']) ?></p>

                    <p>
                        <strong>Duration:</strong>
                        <?= e($course['duration_weeks']) ?> weeks
                    </p>

                    <div class="course-actions">

                        <?php if (!is_logged_in()): ?>

                            <a href="index.php?page=login" class="btn">
                                Login to Enroll
                            </a>

                        <?php elseif ($_SESSION['user']['role'] === 'admin'): ?>

                            <a href="index.php?page=lessons&course_id=<?= (int)$course['course_id'] ?>"
                               class="btn">
                                View Lessons
                            </a>

                            <a href="index.php?page=course-edit&id=<?= (int)$course['course_id'] ?>"
                               class="btn edit">
                                Edit
                            </a>

                        <?php else: ?>

                            <?php if (in_array(
                                (int)$course['course_id'],
                                $enrolledCourseIds ?? [],
                                true
                            )): ?>

                                <button class="btn enrolled-btn" disabled>
                                    ENROLLED ✓
                                </button>

                                <a href="index.php?page=lessons&course_id=<?= (int)$course['course_id'] ?>"
                                   class="btn">
                                    Continue Learning
                                </a>

                            <?php else: ?>

                                <form method="POST" action="index.php?page=enroll">

                                    <input type="hidden" name="csrf_token"
                                           value="<?= e(csrf_token()) ?>">

                                    <input type="hidden" name="course_id"
                                           value="<?= (int)$course['course_id'] ?>">

                                    <button type="submit" class="btn enroll-btn">
                                        ENROLL NOW
                                    </button>

                                </form>

                            <?php endif; ?>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No courses available.</p>

        <?php endif; ?>

    </div>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>