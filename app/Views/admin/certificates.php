<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="container">

    <h1>Certificate Recipients</h1>

    <div class="admin-card">
        <h3>Total Certificates</h3>
        <h2><?= count($certificates) ?></h2>
    </div>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Student Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Certificate Number</th>
                    <th>Issue Date</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($certificates)): ?>

                    <?php foreach ($certificates as $index => $certificate): ?>

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($certificate['full_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($certificate['email']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($certificate['title']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($certificate['certificate_number']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($certificate['issued_at']) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">No certificates have been issued yet.</td>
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