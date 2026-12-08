<?php

class Lesson
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // CREATE
    public function create(
        int $courseId,
        string $title,
        string $content,
        int $lessonOrder
    ): bool {

        $sql = "
            INSERT INTO lessons
            (
                course_id,
                title,
                content,
                lesson_order
            )
            VALUES (?, ?, ?, ?)
        ";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $courseId,
            $title,
            $content,
            $lessonOrder
        ]);
    }

    // READ ALL LESSONS
    public function all(): array
    {
        $sql = "
            SELECT
                l.*,
                c.title AS course_title
            FROM lessons l
            JOIN courses c
                ON c.course_id = l.course_id
            ORDER BY
                l.course_id,
                l.lesson_order
        ";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    // READ LESSONS BY COURSE
    public function allByCourse(int $courseId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM lessons
            WHERE course_id = ?
            ORDER BY lesson_order
        ");

        $stmt->execute([$courseId]);

        return $stmt->fetchAll();
    }

    // READ ONE
    public function find(int $lessonId): array|false
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM lessons
            WHERE lesson_id = ?
        ");

        $stmt->execute([$lessonId]);

        return $stmt->fetch();
    }

    // UPDATE
    public function update(
        int $lessonId,
        int $courseId,
        string $title,
        string $content,
        int $lessonOrder
    ): bool {

        $sql = "
            UPDATE lessons
            SET course_id = ?,
                title = ?,
                content = ?,
                lesson_order = ?
            WHERE lesson_id = ?
        ";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $courseId,
            $title,
            $content,
            $lessonOrder,
            $lessonId
        ]);
    }

    // DELETE
    public function delete(int $lessonId): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM lessons WHERE lesson_id = ?"
        );

        return $stmt->execute([$lessonId]);
    }
}