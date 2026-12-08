CREATE DATABASE  women_empowerment;
USE women_empowerment;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('woman', 'admin', 'instructor') NOT NULL DEFAULT 'woman',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    instructor_id INT NULL,
    duration_weeks INT NOT NULL,

    CONSTRAINT fk_courses_instructor
        FOREIGN KEY (instructor_id)
        REFERENCES users(user_id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
);


CREATE TABLE enrolments (
    enrolment_id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    user_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    progress_pct DECIMAL(5,2) NOT NULL DEFAULT 0,

    CONSTRAINT fk_enrolments_course
        FOREIGN KEY (course_id)
        REFERENCES courses(course_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_enrolments_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT uq_user_course
        UNIQUE (user_id, course_id),

    CONSTRAINT chk_progress
        CHECK (progress_pct >= 0 AND progress_pct <= 100)
);


CREATE TABLE lessons (
    lesson_id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    lesson_order INT NOT NULL,

    CONSTRAINT fk_lessons_course
        FOREIGN KEY (course_id)
        REFERENCES courses(course_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT uq_course_lesson_order
        UNIQUE (course_id, lesson_order)
);


CREATE TABLE lesson_completions (
    completion_id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    user_id INT NOT NULL,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_completion_lesson
        FOREIGN KEY (lesson_id)
        REFERENCES lessons(lesson_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_completion_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT uq_user_lesson
        UNIQUE (user_id, lesson_id)
);



CREATE TABLE certificates (
    certificate_id INT AUTO_INCREMENT PRIMARY KEY,
    enrolment_id INT NOT NULL,
    issued_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    certificate_no VARCHAR(100) NOT NULL UNIQUE,

    CONSTRAINT fk_certificates_enrolment
        FOREIGN KEY (enrolment_id)
        REFERENCES enrolments(enrolment_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT uq_certificate_enrolment
        UNIQUE (enrolment_id)
);