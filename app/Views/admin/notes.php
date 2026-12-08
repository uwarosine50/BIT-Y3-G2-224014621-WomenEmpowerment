<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="admin-dashboard">

    <div class="admin-welcome">
        <h1>Course Notes Management</h1>
        <p>Add and manage learning notes for students.</p>

        <a href="index.php?page=admin-add-note" class="admin-btn">
            + Add New Note
        </a>
    </div>

    <div class="notes-container">

        <?php if (empty($notes)): ?>

            <p>No notes available yet.</p>

        <?php else: ?>

            <?php foreach ($notes as $note): ?>

                <div class="note-card">

                    <h2><?= e($note['title']) ?></h2>

                    <p>
                        <strong>Course:</strong>
                        <?= e($note['course_title']) ?>
                    </p>

                    <p>
                        <strong>Lesson:</strong>
                        <?= (int) $note['lesson_order'] ?>
                    </p>

                    <div class="note-actions">

                        <a class="admin-btn"
                           href="index.php?page=admin-edit-note&id=<?= (int) $note['lesson_id'] ?>">
                            Edit
                        </a>

                        <form method="POST"
                              action="index.php?page=admin-delete-note"
                              onsubmit="return confirm('Delete this note?');">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?= e(csrf_token()) ?>">

                            <input type="hidden"
                                   name="lesson_id"
                                   value="<?= (int) $note['lesson_id'] ?>">

                            <button type="submit" class="delete-btn">
                                Delete
                            </button>

                        </form>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>