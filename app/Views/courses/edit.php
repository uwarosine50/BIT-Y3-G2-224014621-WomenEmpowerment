<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="form-card">

    <h1>Edit Course</h1>

    <form
        method="POST"
        action="index.php?page=course-edit&id=<?= (int)$course['course_id'] ?>"
    >

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <label>Course Title</label>

        <input
            type="text"
            name="title"
            value="<?= e($course['title']) ?>"
            required
        >

        <label>Description</label>

        <textarea
            name="description"
            rows="5"
            required
        ><?= e($course['description']) ?></textarea>

        <label>Duration (Weeks)</label>

        <input
            type="number"
            name="duration_weeks"
            min="1"
            value="<?= (int)$course['duration_weeks'] ?>"
            required
        >

        <button type="submit">Update Course</button>

    </form>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>