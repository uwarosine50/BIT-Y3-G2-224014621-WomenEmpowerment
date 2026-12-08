<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="form-card">

    <h1>Add New Course</h1>

    <form method="POST" action="index.php?page=course-create">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <label>Course Title</label>

        <input
            type="text"
            name="title"
            required
        >

        <label>Description</label>

        <textarea
            name="description"
            rows="5"
            required
        ></textarea>

        <label>Duration (Weeks)</label>

        <input
            type="number"
            name="duration_weeks"
            min="1"
            required
        >

        <button type="submit">Save Course</button>

    </form>

    <a href="index.php?page=courses">Back to Courses</a>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>