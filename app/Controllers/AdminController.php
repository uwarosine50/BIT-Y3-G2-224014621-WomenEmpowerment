<?php

class AdminController
{
    private Course $courses;

    public function __construct(Course $courses)
    {
        $this->courses = $courses;
    }

    // Admin dashboard
    public function dashboard()
    {
        admin_required();

        require __DIR__ . '/../views/admin/dashboard.php';
    }

    // Display all courses
    public function courses()
    {
        admin_required();

        $courses = $this->courses->all();

        require __DIR__ . '/../views/admin/courses.php';
    }

    // Add course
    public function createCourse()
    {
        admin_required();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $duration = (int) ($_POST['duration_weeks'] ?? 0);

            if ($title === '' || $description === '' || $duration < 1) {
                flash('error', 'Please enter valid course information.');
                redirect('admin-create-course');
            }

            $this->courses->create($title, $description, $duration);

            flash('success', 'Course added successfully.');
            redirect('admin-courses');
        }

        require __DIR__ . '/../views/admin/create-course.php';
    }

    // Edit course
    public function editCourse()
    {
        admin_required();

        $id = (int) ($_GET['id'] ?? 0);
        $course = $this->courses->find($id);

        if (!$course) {
            die('Course not found.');
        }

        require __DIR__ . '/../views/admin/edit-course.php';
    }

    // Update course
    public function updateCourse()
    {
        admin_required();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin-courses');
        }

        verify_csrf();

        $id = (int) ($_POST['course_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $duration = (int) ($_POST['duration_weeks'] ?? 0);

        if ($id < 1 || $title === '' || $description === '' || $duration < 1) {
            die('Invalid course information.');
        }

        $this->courses->update($id, $title, $description, $duration);

        flash('success', 'Course updated successfully.');
        redirect('admin-courses');
    }

    // Delete course
    public function deleteCourse()
    {
        admin_required();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin-courses');
        }

        verify_csrf();

        $id = (int) ($_POST['course_id'] ?? 0);

        if ($id < 1) {
            die('Invalid course ID.');
        }

        try {
            $this->courses->delete($id);
            flash('success', 'Course deleted successfully.');
        } catch (PDOException $e) {
            flash('error', 'Cannot delete this course because students may already be enrolled.');
        }

        redirect('admin-courses');
    }
}