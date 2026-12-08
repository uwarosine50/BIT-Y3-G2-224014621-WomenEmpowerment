<?php

class Certificate
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Issue certificate after course completion
    public function issue(int $enrollmentId): bool
    {
        $number = 'WEC-' . strtoupper(bin2hex(random_bytes(4)));

        $stmt = $this->pdo->prepare(
            "INSERT IGNORE INTO certificates
             (enrollment_id, certificate_number, issued_at)
             VALUES (?, ?, NOW())"
        );

        return $stmt->execute([$enrollmentId, $number]);
    }

    // Get all certificates belonging to a student
    public function allForUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                c.certificate_number,
                c.issued_at,
                u.full_name,
                co.title AS course_title
             FROM certificates c
             INNER JOIN enrollments e
                ON c.enrollment_id = e.enrollment_id
             INNER JOIN users u
                ON e.user_id = u.user_id
             INNER JOIN courses co
                ON e.course_id = co.course_id
             WHERE e.user_id = ?
             ORDER BY c.issued_at DESC"
        );

        $stmt->execute([$userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}