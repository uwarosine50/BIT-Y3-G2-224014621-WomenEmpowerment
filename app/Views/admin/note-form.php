<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="note-form-container">

    <h1><?= $note ? 'Edit Course Note' : 'Add Course Note' ?></h1>

    <form method="POST" action="index.php?page=admin-save-note">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <input type="hidden"
               name="lesson_id"
               value="<?= (int) ($note['lesson_id'] ?? 0) ?>">

        <label>Select Course</label>

        <select name="course_id" required>

            <option value="">Choose a course</option>

            <?php foreach ($courses as $course): ?>

                <option value="<?= (int) $course['course_id'] ?>"
                    <?= (int) ($note['course_id'] ?? 0) === (int) $course['course_id'] ? 'selected' : '' ?>>

                    <?= e($course['title']) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <label>Note Title</label>

        <input type="text"
               name="title"
               placeholder="Enter note title"
               value="<?= e($note['title'] ?? '') ?>"
               required>

        <label>Note Content</label>

        <textarea name="content"
                  rows="10"
                  placeholder="Write your course notes here..."
                  required><?= e($note['content'] ?? '') ?></textarea>

        <label>Lesson Order</label>

        <input type="number"
               name="lesson_order"
               min="1"
               value="<?= (int) ($note['lesson_order'] ?? 1) ?>"
               required>

        <button type="submit" class="admin-btn">
            Save Note
        </button>

        <a href="index.php?page=admin-notes" class="cancel-btn">
            Cancel
        </a>

    </form>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>