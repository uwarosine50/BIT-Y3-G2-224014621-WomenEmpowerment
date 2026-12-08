<div class="certificate-page">

    <div class="certificate-heading">
        <h1>My Certificates</h1>
        <p>Celebrate your learning achievements!</p>
    </div>

    <?php if (empty($certificates)): ?>

        <div class="no-certificate">
            <h2>No Certificate Yet</h2>
            <p>Complete all lessons in your course to receive your certificate.</p>
            <a href="index.php?page=mycourses" class="back-courses">
                Back to My Courses
            </a>
        </div>

    <?php else: ?>

        <?php foreach ($certificates as $certificate): ?>

            <div class="certificate">

                <div class="certificate-inner">

                    <div class="certificate-top">
                        <h2>WOMEN EMPOWERMENT COURSES</h2>
                        <p>LEARN • GROW • SUCCEED</p>
                    </div>

                    <div class="trophy">🏆</div>

                    <h1>CERTIFICATE</h1>
                    <h3>OF COURSE COMPLETION</h3>

                    <p class="presented-text">
                        This certificate is proudly presented to
                    </p>

                    <h2 class="student-name">
                        <?= htmlspecialchars($certificate['full_name']) ?>
                    </h2>

                    <p>For successfully completing the course</p>

                    <h2 class="course-title">
                        <?= htmlspecialchars($certificate['course_title']) ?>
                    </h2>

                    <p class="completed-message">
                        HAS SUCCESSFULLY COMPLETED THIS COURSE
                    </p>

                    <p class="congratulations">
                        Congratulations on your achievement!
                        Your dedication and hard work are appreciated.
                    </p>

                    <div class="certificate-info">

                        <div>
                            <strong>Certificate Number</strong>
                            <p><?= htmlspecialchars($certificate['certificate_number']) ?></p>
                        </div>

                        <div>
                            <strong>Date Issued</strong>
                            <p>
                                <?= date('d F Y', strtotime($certificate['issued_at'])) ?>
                            </p>
                        </div>

                    </div>

                    <div class="signature">
                        __________________________
                        <p>Authorized Signature</p>
                        <strong>Women Empowerment Courses</strong>
                    </div>

                </div>

            </div>

            <div class="certificate-buttons">

                <button onclick="window.print()" class="print-certificate">
                    🖨 Print Certificate
                </button>

                <a href="index.php?page=mycourses" class="back-courses">
                    ← Back to My Courses
                </a>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>
