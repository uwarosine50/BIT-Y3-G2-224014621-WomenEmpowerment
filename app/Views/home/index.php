
<?php require __DIR__ . '/../layouts/header.php'; ?>

<?php $courses = $courses ?? []; ?>

<section class="courses-home">

    <div class="courses-home-heading">
        <h1>Discover Our Courses</h1>
        <p>Choose a course and start learning today.</p>
    </div>

    <div class="home-course-grid">

        <?php if (!empty($courses)): ?>

            <?php foreach ($courses as $course): ?>

                <div class="home-course-card">

                    <div class="home-course-image">
                        🎓
                    </div>

                    <div class="home-course-info">

                        <span class="course-category">
                            WOMEN EMPOWERMENT
                        </span>

                        <h3><?= e($course['title']) ?></h3>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="no-home-courses">
                <h2>No Courses Available</h2>
            </div>

        <?php endif; ?>

    </div>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
