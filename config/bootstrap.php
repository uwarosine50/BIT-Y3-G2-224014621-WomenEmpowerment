<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/database.php";


$database = new Database();
$pdo = $database->connect();

require_once __DIR__ . "/../app/helpers.php";

require_once __DIR__ . "/../app/Models/User.php";
require_once __DIR__ . "/../app/Models/Course.php";
require_once __DIR__ . "/../app/Models/Lesson.php";
require_once __DIR__ . "/../app/Models/Enrollment.php";
require_once __DIR__ . "/../app/Models/Certificate.php";


require_once __DIR__ . "/../app/Controllers/AuthController.php";
require_once __DIR__ . "/../app/Controllers/CourseController.php";
require_once __DIR__ . "/../app/Controllers/LessonController.php";
require_once __DIR__ . "/../app/Controllers/EnrollmentController.php";
require_once __DIR__ . "/../app/Controllers/CertificateController.php";

require_once __DIR__ . "/../app/Controllers/AdminController.php";
require_once __DIR__ . "/../app/Controllers/AdminLessonController.php";
require_once __DIR__ . "/../app/Controllers/AdminReportcontroller.php";