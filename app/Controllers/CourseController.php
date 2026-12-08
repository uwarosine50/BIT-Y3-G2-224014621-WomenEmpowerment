<?php

require_once __DIR__ . '/../models/Course.php';

class CourseController
{
    private Course $course;

    public function __construct(PDO $db)
    {
        $this->course = new Course($db);
    }


    public function index()
    {
        return $this->course->getAll();
    }


    public function show($courseId)
    {
        if (
            !filter_var(
                $courseId,
                FILTER_VALIDATE_INT
            )
        ) {
            return null;
        }

        return $this->course->getById(
            $courseId
        );
    }
}