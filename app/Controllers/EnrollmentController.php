<?php

require_once __DIR__ . '/../models/Enrollment.php';

class EnrollmentController
{
    private Enrollment $enrollment;

    public function __construct(PDO $db)
    {
        $this->enrollment =
            new Enrollment($db);
    }


    public function index($userId)
    {
        if (
            !filter_var(
                $userId,
                FILTER_VALIDATE_INT
            )
        ) {
            return [];
        }

        return $this->enrollment
            ->getByUser($userId);
    }


    public function create(
        $userId,
        $courseId
    ) {

        if (
            !filter_var(
                $userId,
                FILTER_VALIDATE_INT
            )
        ) {
            return false;
        }


        if (
            !filter_var(
                $courseId,
                FILTER_VALIDATE_INT
            )
        ) {
            return false;
        }


        return $this->enrollment->enroll(
            $userId,
            $courseId
        );
    }


    public function complete(
        $userId,
        $courseId
    ) {

        if (
            !filter_var(
                $userId,
                FILTER_VALIDATE_INT
            )
        ) {
            return false;
        }


        if (
            !filter_var(
                $courseId,
                FILTER_VALIDATE_INT
            )
        ) {
            return false;
        }


        return $this->enrollment
            ->completeCourse(
                $userId,
                $courseId
            );
    }
}