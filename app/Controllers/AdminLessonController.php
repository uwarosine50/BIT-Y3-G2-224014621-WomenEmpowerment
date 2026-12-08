<?php

class AdminLessonController
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Display all notes
    public function index()
    {
        admin_required();

        $stmt = $this->pdo->query(
            "SELECT lessons.*, courses.title AS course_title
             FROM lessons
             INNER JOIN courses
             ON lessons.course_id = courses.course_id
             ORDER BY courses.title, lessons.lesson_order"
        );

        $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../Views/admin/notes.php';
    }

    // Add or edit note form
    public function form()
    {
        admin_required();

        $courses = $this->pdo->query(
            "SELECT * FROM courses ORDER BY title"
        )->fetchAll(PDO::FETCH_ASSOC);

        $note = null;

        if (isset($_GET['id'])) {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM lessons WHERE lesson_id = ?"
            );

            $stmt->execute([(int) $_GET['id']]);
            $note = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$note) {
                die('Note not found.');
            }
        }

        require __DIR__ . '/../Views/admin/note-form.php';
    }

    // Save note
    public function save()
    {
        admin_required();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=admin-notes');
            exit;
        }

        verify_csrf();

        $id = (int) ($_POST['lesson_id'] ?? 0);
        $courseId = (int) ($_POST['course_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $order = (int) ($_POST['lesson_order'] ?? 1);

        if ($courseId < 1 || $title === '' || $content === '' || $order < 1) {
            die('Please enter valid note information.');
        }

        if ($id > 0) {
            $stmt = $this->pdo->prepare(
                "UPDATE lessons
                 SET course_id = ?, title = ?, content = ?, lesson_order = ?
                 WHERE lesson_id = ?"
            );

            $stmt->execute([
                $courseId,
                $title,
                $content,
                $order,
                $id
            ]);
        } else {
            $stmt = $this->pdo->prepare(
                "INSERT INTO lessons
                 (course_id, title, content, lesson_order)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $courseId,
                $title,
                $content,
                $order
            ]);
        }

        header('Location: index.php?page=admin-notes');
        exit;
    }

    // Delete note
    public function delete()
    {
        admin_required();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=admin-notes');
            exit;
        }

        verify_csrf();

        $id = (int) ($_POST['lesson_id'] ?? 0);

        $stmt = $this->pdo->prepare(
            "DELETE FROM lessons WHERE lesson_id = ?"
        );

        $stmt->execute([$id]);

        header('Location: index.php?page=admin-notes');
        exit;
    }
}