<?php

class Enrollment
{
    private PDO $conn;

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function getByUser($userId)
    {
        $stmt = $this->conn->prepare("
            SELECT
                e.enrolment_id,
                e.course_id,
                e.user_id,
                e.enrolled_at,
                e.progress_pct,

                c.title,
                c.description,
                c.duration_weeks

            FROM enrolments e

            INNER JOIN courses c
                ON e.course_id = c.course_id

            WHERE e.user_id = ?

            ORDER BY e.enrolled_at DESC
        ");

        $stmt->execute([$userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function enroll($userId, $courseId)
    {
        /*
        Check whether user is already enrolled
        */

        $check = $this->conn->prepare("
            SELECT enrolment_id
            FROM enrolments
            WHERE user_id = ?
            AND course_id = ?
            LIMIT 1
        ");

        $check->execute([
            $userId,
            $courseId
        ]);

        if ($check->fetch()) {
            return false;
        }


        /*
        Check whether course exists
        */

        $course = $this->conn->prepare("
            SELECT course_id
            FROM courses
            WHERE course_id = ?
            LIMIT 1
        ");

        $course->execute([
            $courseId
        ]);

        if (!$course->fetch()) {
            return false;
        }


        /*
        Create enrollment
        */

        $stmt = $this->conn->prepare("
            INSERT INTO enrolments
                (
                    user_id,
                    course_id,
                    enrolled_at,
                    progress_pct
                )
            VALUES
                (?, ?, NOW(), 0)
        ");

        return $stmt->execute([
            $userId,
            $courseId
        ]);
    }

    public function completeCourse($userId, $courseId)
    {
        $stmt = $this->conn->prepare("
            UPDATE enrolments

            SET progress_pct = 100

            WHERE user_id = ?
            AND course_id = ?
        ");

        return $stmt->execute([
            $userId,
            $courseId
        ]);
    }
}