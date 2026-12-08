
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';

try {

    $database = new Database();
    $conn = $database->connect();

    $search = trim($_GET['search'] ?? '');

    if ($search === '') {

        $stmt = $conn->prepare("
            SELECT
                course_id,
                title,
                description,
                duration_weeks
            FROM courses
            ORDER BY course_id DESC
        ");

        $stmt->execute();

    } else {

        $keyword = "%" . $search . "%";

        $stmt = $conn->prepare("
            SELECT
                course_id,
                title,
                description,
                duration_weeks
            FROM courses
            WHERE title LIKE ?
               OR description LIKE ?
            ORDER BY course_id DESC
        ");

        $stmt->execute([
            $keyword,
            $keyword
        ]);
    }

    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'count' => count($courses),
        'courses' => $courses
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'count' => 0,
        'courses' => [],
        'message' => 'Unable to load courses.'
    ]);
}
