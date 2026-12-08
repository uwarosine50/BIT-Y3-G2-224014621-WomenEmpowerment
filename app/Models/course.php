<?php

class Course
{
    private PDO $conn;

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $stmt = $this->conn->prepare("
            SELECT
                course_id,
                title,
                description,
                instructor_id,
                created_at,
                duration_weeks
            FROM courses
            ORDER BY course_id DESC
        ");

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("
            SELECT
                course_id,
                title,
                description,
                instructor_id,
                created_at,
                duration_weeks
            FROM courses
            WHERE course_id = ?
        ");

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}