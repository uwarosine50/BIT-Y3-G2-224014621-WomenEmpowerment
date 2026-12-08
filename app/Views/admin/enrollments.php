<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="container">

    <h1>Student Enrollments</h1>

    <div class="admin-card">
        <h3>Total Enrollments</h3>
        <h2><?= count($enrollments) ?></h2>
    </div>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Student Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Progress</th>
                    <th>Enrollment Date</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($enrollments)): ?>

                    <?php foreach ($enrollments as $index => $enrollment): ?>

                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($enrollment['full_name']) ?></td>
                            <td><?= htmlspecialchars($enrollment['email']) ?></td>
                            <td><?= htmlspecialchars($enrollment['title']) ?></td>
                            <td><?= (int)$enrollment['progress'] ?>%</td>
                            <td><?= htmlspecialchars($enrollment['enrolled_at']) ?></td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">No students have enrolled yet.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

    <br>

    <a href="index.php?page=admin" class="admin-btn">
        Back to Admin Dashboard
    </a>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>