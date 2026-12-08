<?php

class AdminReportController
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Find a view file anywhere inside the project
    private function loadView($file, $data = [])
    {
        $projectRoot = dirname(__DIR__, 2);
        $foundFile = null;

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(
                $projectRoot,
                FilesystemIterator::SKIP_DOTS
            )
        );

        foreach ($iterator as $item) {
            if (
                $item->isFile() &&
                strtolower($item->getFilename()) === strtolower($file)
            ) {
                $foundFile = $item->getPathname();
                break;
            }
        }

        if ($foundFile === null) {
            die("View file not found: " . $file);
        }

        extract($data);

        require $foundFile;
    }

    // Admin Dashboard
    public function dashboard()
    {
        admin_required();

        $stats = [];

        $stats['students'] = $this->pdo->query(
            "SELECT COUNT(*) FROM users WHERE role = 'woman'"
        )->fetchColumn();

        $stats['courses'] = $this->pdo->query(
            "SELECT COUNT(*) FROM courses"
        )->fetchColumn();

        $stats['enrollments'] = $this->pdo->query(
            "SELECT COUNT(*) FROM enrollments"
        )->fetchColumn();

        $stats['certificates'] = $this->pdo->query(
            "SELECT COUNT(*) FROM certificates"
        )->fetchColumn();

        $this->loadView('dashboard.php', [
            'stats' => $stats
        ]);
    }

    // All Enrollments
    public function enrollments()
    {
        admin_required();

        $stmt = $this->pdo->query("
            SELECT
                enrollments.enrollment_id,
                users.full_name,
                users.email,
                courses.title,
                enrollments.progress,
                enrollments.enrolled_at
            FROM enrollments
            JOIN users
                ON enrollments.user_id = users.user_id
            JOIN courses
                ON enrollments.course_id = courses.course_id
            ORDER BY enrollments.enrolled_at DESC
        ");

        $enrollments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->loadView('enrollments.php', [
            'enrollments' => $enrollments
        ]);
    }

    // All Certificates
    public function certificates()
    {
        admin_required();

        $stmt = $this->pdo->query("
            SELECT
                certificates.certificate_number,
                certificates.issued_at,
                users.full_name,
                users.email,
                courses.title
            FROM certificates
            JOIN enrollments
                ON certificates.enrollment_id = enrollments.enrollment_id
            JOIN users
                ON enrollments.user_id = users.user_id
            JOIN courses
                ON enrollments.course_id = courses.course_id
            ORDER BY certificates.issued_at DESC
        ");

        $certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->loadView('certificates.php', [
            'certificates' => $certificates
        ]);
    }
}