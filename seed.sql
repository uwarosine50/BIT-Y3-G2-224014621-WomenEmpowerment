USE women_empowerment;

INSERT INTO users
(username, email, password_hash, role)
VALUES
(
    'Admin',
    'admin@gmail.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC1R7YQzK6q7QqQJQ8n6',
    'admin'
),
(
    'Jane Instructor',
    'jane@gmail.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC1R7YQzK6q7QqQJQ8n6',
    'instructor'
),
(
    'Woman One',
    'woman@gmail.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC1R7YQzK6qQqQJQ8n6',
    'woman'
);


INSERT INTO courses
(title, description, instructor_id, duration_weeks)
VALUES
(
    'Digital Skills for Women',
    'Learn essential computer, internet and digital communication skills.',
    2,
    4
),
(
    'Entrepreneurship and Business',
    'Learn how to develop a business idea and manage a small business.',
    2,
    6
),
(
    'Financial Literacy',
    'Learn budgeting, saving, money management and financial planning.',
    2,
    3
),
(
    'Women Leadership',
    'Develop leadership, communication, decision-making and teamwork skills.',
    2,
    5
);


INSERT INTO lessons
(course_id, title, content, lesson_order)
VALUES

(1,
 'Introduction to Digital Skills',
 'Introduction to digital skills and why digital literacy is important for women.',
 1),

(1,
 'Computer Basics',
 'Learn basic computer operations, files, folders, keyboard and mouse.',
 2),

(1,
 'Using the Internet',
 'Learn how to search for information and use the internet safely.',
 3),

(1,
 'Email Communication',
 'Learn how to create, send, receive and manage professional emails.',
 4),

(2,
 'Introduction to Entrepreneurship',
 'Understand entrepreneurship and the role of entrepreneurs in society.',
 1),

(2,
 'Developing a Business Idea',
 'Learn how to identify problems and develop useful business ideas.',
 2),

(2,
 'Business Planning',
 'Learn the basic elements of a simple business plan.',
 3),

(2,
 'Marketing Your Business',
 'Learn how to promote products and services to customers.',
 4),

(2,
 'Managing Business Finances',
 'Learn basic financial management for a small business.',
 5),

(3,
 'Understanding Money',
 'Understand income, expenses, needs, wants and responsible money management.',
 1),

(3,
 'Budgeting',
 'Learn how to prepare and manage a personal or household budget.',
 2),

(3,
 'Saving and Financial Planning',
 'Learn the importance of saving and planning for future financial goals.',
 3),

(4,
 'Introduction to Leadership',
 'Understand leadership and the qualities of an effective leader.',
 1),

(4,
 'Communication Skills',
 'Develop effective verbal and written communication skills.',
 2),

(4,
 'Decision Making',
 'Learn how to make effective decisions and solve problems.',
 3),

(4,
 'Teamwork',
 'Learn how to work effectively with others as a team.',
 4);