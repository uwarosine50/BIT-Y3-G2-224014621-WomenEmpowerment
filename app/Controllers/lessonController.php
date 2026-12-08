<?php

class LessonController
{
    private Lesson $lessons;
    private Course $courses;
    private Enrollment $enrollments;

    public function __construct(
        Lesson $lessons,
        Course $courses,
        Enrollment $enrollments
    ) {
        $this->lessons = $lessons;
        $this->courses = $courses;
        $this->enrollments = $enrollments;
    }

    // VIEW LESSONS
    public function index()
    {
        login_required();

        $courseId = (int)($_GET['course_id'] ?? 0);

        if ($courseId <= 0) {
            flash('error', 'Please select a course.');
            redirect('courses');
        }

        // Check if course exists
        $course = $this->courses->find($courseId);

        if (!$course) {
            flash('error', 'Course not found.');
            redirect('courses');
        }

        // STUDENT MUST BE ENROLLED
        if ($_SESSION['user']['role'] === 'woman') {

            $userId = (int)$_SESSION['user']['user_id'];

            if (!$this->enrollments->exists($userId, $courseId)) {
                flash('error', 'You must enroll in this course before accessing lessons.');
                redirect('courses');
            }
        }

        $lessons = $this->lessons->allByCourse($courseId);

        require __DIR__ . '/../views/lessons/index.php';
    }

    // CREATE LESSON
    public function create()
    {
        admin_required();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $courseId = (int)$_POST['course_id'];
            $title = trim($_POST['title']);
            $content = trim($_POST['content']);
            $order = (int)($_POST['lesson_order'] ?? 1);

            if ($title === '' || $content === '') {
                flash('error', 'All fields are required.');
                redirect('lesson-create');
            }

            $this->lessons->create(
                $courseId,
                $title,
                $content,
                $order
            );

            flash('success', 'Lesson created successfully.');
            redirect('lessons&course_id=' . $courseId);
        }

        $courses = $this->courses->all();

        require __DIR__ . '/../views/lessons/create.php';
    }

    // EDIT LESSON
    public function edit()
    {
        admin_required();

        $id = (int)($_GET['id'] ?? 0);
        $lesson = $this->lessons->find($id);

        if (!$lesson) {
            flash('error', 'Lesson not found.');
            redirect('courses');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $title = trim($_POST['title']);
            $content = trim($_POST['content']);
            $order = (int)$_POST['lesson_order'];

            $this->lessons->update(
                $id,
                $title,
                $content,
                $order
            );

            flash('success', 'Lesson updated successfully.');
            redirect('lessons&course_id=' . (int)$lesson['course_id']);
        }

        require __DIR__ . '/../views/lessons/edit.php';
    }

    // DELETE LESSON
    public function delete()
    {
        admin_required();
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);
        $lesson = $this->lessons->find($id);

        if ($lesson) {
            $courseId = (int)$lesson['course_id'];

            $this->lessons->delete($id);

            flash('success', 'Lesson deleted successfully.');
            redirect('lessons&course_id=' . $courseId);
        }

        flash('error', 'Lesson not found.');
        redirect('courses');
    }
}