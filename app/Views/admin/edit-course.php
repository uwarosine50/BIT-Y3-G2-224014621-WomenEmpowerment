<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container">

    <h2>Edit Course</h2>

    <form method="POST" action="index.php?page=admin-update-course">

        <input type="hidden" name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <input type="hidden" name="course_id"
               value="<?= (int)$course['course_id'] ?>">

        <label>Course Title</label>
        <input type="text" name="title"
               value="<?= e($course['title']) ?>" required>

        <label>Description</label>
        <textarea name="description" required><?= e($course['description']) ?></textarea>

        <label>Duration (Weeks)</label>
        <input type="number" name="duration_weeks"
               value="<?= e($course['duration_weeks']) ?>"
               min="1" required>

        <button type="submit" class="button">Update Course</button>

    </form>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>