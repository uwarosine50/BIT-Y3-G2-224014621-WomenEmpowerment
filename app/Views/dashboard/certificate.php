<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="container">

    <h2>My Certificates</h2>

    <?php if (empty($certificates)): ?>

        <div class="card">
            <h3>No Certificates Yet</h3>
            <p>Complete a course to receive your certificate.</p>

            <a href="index.php?page=my-courses" class="button">
                View My Courses
            </a>
        </div>

    <?php else: ?>

        <div class="course-grid">

            <?php foreach ($certificates as $certificate): ?>

                <div class="card">
                    <h3>Certificate of Completion</h3>

                    <p>
                        Certificate Number:
                        <?= e($certificate['certificate_number']) ?>
                    </p>

                    <p>
                        Issued Date:
                        <?= e($certificate['issued_at']) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

