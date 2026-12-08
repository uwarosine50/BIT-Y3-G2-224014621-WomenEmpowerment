
<?php require __DIR__ . '/../layouts/header.php'; ?>

<?php
$courses = $courses ?? [];
?>

<section class="dashboard-page">

    <!-- HERO SECTION -->
    <div class="dashboard-hero">

        <div class="dashboard-hero-content">

            <span class="dashboard-label">
                LEARN • GROW • EMPOWER
            </span>

            <h1>
                Empowering Women Through
                <span>Education and Skills</span>
            </h1>

            <p>
                Welcome to Women Empowerment Courses.
                Develop your digital, business, financial and leadership
                skills to build a brighter future.
            </p>

            <div class="dashboard-buttons">

                <a href="index.php?page=courses" class="btn-primary">
                    Explore Courses
                </a>

                <?php if (is_logged_in()): ?>

                    <a href="index.php?page=my-courses" class="btn-secondary">
                        My Courses
                    </a>

                <?php else: ?>

                    <a href="index.php?page=register" class="btn-secondary">
                        Join Us Today
                    </a>

                <?php endif; ?>

            </div>

        </div>

        <div class="dashboard-hero-icon">

            <div class="hero-circle">
                <span>👩‍🎓</span>
                <h3>Learn Today</h3>
                <p>Lead Tomorrow</p>
            </div>

        </div>

    </div>


    <!-- WELCOME SECTION -->
    <div class="dashboard-welcome">

        <div>

            <h2>
                <?php if (is_logged_in()): ?>

                    Welcome back,
                    <?= e($_SESSION['user']['full_name']) ?>!

                <?php else: ?>

                    Welcome to Your Learning Community!

                <?php endif; ?>
            </h2>

            <p>
                Discover opportunities, gain knowledge and build skills
                that can transform your future.
            </p>

        </div>

        <?php if (!is_logged_in()): ?>

            <a href="index.php?page=register" class="join-button">
                Create Free Account
            </a>

        <?php endif; ?>

    </div>


    <!-- STATISTICS -->
    <div class="dashboard-stats">

        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <h2><?= count($courses) ?></h2>
            <p>Available Courses</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">💻</div>
            <h2>Digital</h2>
            <p>Technology Skills</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <h2>Financial</h2>
            <p>Money Management</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🌟</div>
            <h2>Growth</h2>
            <p>Personal Development</p>
        </div>

    </div>


    <!-- COURSES SECTION -->
    <section class="dashboard-courses">

        <div class="section-heading">

            <div>
                <span>START LEARNING</span>
                <h2>Explore Our Courses</h2>
                <p>
                    Choose a course and start developing your skills.
                </p>
            </div>

            <a href="index.php?page=courses">
                View All Courses →
            </a>

        </div>


        <div class="dashboard-course-grid">

            <?php if (!empty($courses)): ?>

                <?php foreach (array_slice($courses, 0, 4) as $course): ?>

                    <div class="dashboard-course-card">

                        <div class="course-icon">🎓</div>

                        <h3><?= e($course['title']) ?></h3>

                        <p>
                            <?= e(substr(
                                $course['description'] ?? 'Develop useful knowledge and practical skills.',
                                0,
                                120
                            )) ?>
                        </p>

                        <a href="index.php?page=courses">
                            Explore Course →
                        </a>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No courses are available yet.</p>

            <?php endif; ?>

        </div>

    </section>


    <!-- WHY CHOOSE US -->
    <section class="why-choose-us">

        <div class="section-heading">

            <div>
                <span>OUR PURPOSE</span>
                <h2>Why Choose Women Empowerment?</h2>
            </div>

        </div>


        <div class="benefits-grid">

            <div class="benefit-card">
                <span>📖</span>
                <h3>Learn New Skills</h3>
                <p>
                    Develop important skills for education,
                    business and everyday life.
                </p>
            </div>

            <div class="benefit-card">
                <span>🌍</span>
                <h3>Learn Anywhere</h3>
                <p>
                    Access learning materials online whenever
                    you have time.
                </p>
            </div>

            <div class="benefit-card">
                <span>🏆</span>
                <h3>Earn Certificates</h3>
                <p>
                    Complete your learning and receive
                    certificates when eligible.
                </p>
            </div>

            <div class="benefit-card">
                <span>🚀</span>
                <h3>Build Your Future</h3>
                <p>
                    Improve your confidence and prepare
                    for new opportunities.
                </p>
            </div>

        </div>

    </section>


    <!-- CALL TO ACTION -->
    <?php if (!is_logged_in()): ?>

        <section class="dashboard-cta">

            <h2>Your Future Starts Here!</h2>

            <p>
                Join our learning community and take the first step
                towards becoming a skilled and confident woman.
            </p>

            <a href="index.php?page=register">
                Register Now
            </a>

        </section>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
