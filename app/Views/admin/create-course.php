<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container">

    <h2>Add New Course</h2>

    <form method="POST" action="index.php?page=admin-create-course">

        <input type="hidden" name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>Course Title</label>
        <input type="text" name="title" required>

        <label>Description</label>
        <textarea name="description" required></textarea>

        <label>Duration (Weeks)</label>
        <input type="number" name="duration_weeks" min="1" required>

        <button type="submit" class="button">Save Course</button>

    </form>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>