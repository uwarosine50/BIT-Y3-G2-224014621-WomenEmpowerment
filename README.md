# Women Empowerment Courses System

[Download the project demo video (MP4)](https://github.com/uwarosine50/uwarosine50-uwarosine50-BIT-Y3-G2-224014621-WomenEmpowerment/releases/download/demo-video/demo_video.of.my.project.mp4)

## 1. Project Title

**Women Empowerment Courses System**

A web-based learning management system designed to provide women with access to educational and empowerment courses. Users can register, log in, browse courses, enrol in courses, study lessons, complete courses, and receive certificates.

Administrators can manage courses, lessons/notes, enrolments, and certificates through an administration dashboard.

---

## 2. Project Description

The Women Empowerment Courses System is developed using:

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- PDO
- MVC architecture
- Sessions
- JSON API
- AJAX/Fetch API

The system provides a simple and responsive platform where women can access courses and learning materials online.

---

## 3. Main Objectives

The main objectives of this project are:

1. To provide women with access to online empowerment courses.
2. To allow users to create accounts and securely log in.
3. To allow users to browse available courses.
4. To allow users to enrol in courses.
5. To provide lessons and study materials.
6. To track course progress.
7. To allow users to complete courses.
8. To generate certificates for completed courses.
9. To provide administrators with course and lesson management features.
10. To provide a searchable course API using Fetch/AJAX.

---

## 4. Technologies Used

### Frontend

- HTML5
- CSS3
- JavaScript
- DOM manipulation
- JavaScript events
- Client-side form validation
- Fetch API/AJAX
- Responsive design

### Backend

- PHP
- PHP Sessions
- PHP Includes
- MVC architecture
- PDO
- Prepared Statements
- Server-side validation
- Password hashing

### Database

- MySQL
- Primary Keys
- Foreign Keys
- Unique Constraints
- Relational database design

### Security

The project uses:

- `password_hash()`
- `password_verify()`
- PDO prepared statements
- `htmlspecialchars()`
- CSRF protection
- Server-side validation
- Session-based authentication
- Role-based access control

---

## 5. Project Structure

```text
women_empowerment_system/
│
├── app/
│   ├── Controllers/
│   │   ├── AdminController.php
│   │   ├── AdminLessonController.php
│   │   ├── AdminReportcontroller.php
│   │   ├── AuthController.php
│   │   ├── CertificateController.php
│   │   ├── CourseController.php
│   │   ├── EnrollmentController.php
│   │   └── lessonController.php
│   │
│   ├── Models/
│   │   ├── Certificate.php
│   │   ├── course.php
│   │   ├── Enrollment.php
│   │   ├── lesson.php
│   │   └── User.php
│   │
│   ├── Views/
│   │   ├── admin/
│   │   │   ├── certificates.php
│   │   │   ├── courses.php
│   │   │   ├── create-course.php
│   │   │   ├── dashboard.php
│   │   │   ├── edit-course.php
│   │   │   ├── enrollments.php
│   │   │   ├── note-form.php
│   │   │   └── notes.php
│   │   │
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   └── register.php
│   │   │
│   │   ├── courses/
│   │   │   ├── create.php
│   │   │   ├── edit.php
│   │   │   └── index.php
│   │   │
│   │   ├── dashboard/
│   │   │   ├── certificate.php
│   │   │   └── index.php
│   │   │
│   │   ├── enrollments/
│   │   │   └── index.php
│   │   │
│   │   ├── home/
│   │   │   └── index.php
│   │   │
│   │   ├── layouts/
│   │   │   ├── footer.php
│   │   │   └── header.php
│   │   │
│   │   ├── lessons/
│   │   │   └── index.php
│   │   │
│   │   ├── student/
│   │   │   ├── certificates.php
│   │   │   ├── enrolment.php
│   │   │   └── lessons.php
│   │   │
│   │   ├── certificates.php
│   │   ├── courses.php
│   │   ├── dashboard.php
│   │   ├── home.php
│   │   ├── learn.php
│   │   ├── login.php
│   │   ├── my-courses.php
│   │   ├── register.php
│   │   
│   │
│   └── helpers.php
│
├── config/
│   ├── bootstrap.php
│   └── database.php
│
├── css/
│   └── style.css
│
├── public/
│   ├── api/
│   │   └── search_courses.php
│   │
│   ├── js/
│   │   └── script.js
│   │
│   ├── admin.php
│   ├── auth.php
│   └── index.php
│
├── README.md
├── schema.sql
├── seed.sql
└── TEST_PLAN.md
```

---

## 6. Database

### Database Name

```text
women_empowerment
```

### Database Configuration

The project uses:

```text
Host: localhost
Database: women_empowerment
Username: root
Password: 
Port: 3306
```

If your MySQL server uses another port, update the port in:

```text
config/database.php
```

---

## 7. Database Tables

The system uses relational database tables for users, courses, enrolments, lessons, lesson completion and certificates.

Main tables include:

### users

Stores registered users and their roles.

Important fields include:

- user_id
- username
- email
- password_hash
- role
- created_at

### courses

Stores available courses.

Important fields include:

- course_id
- title
- description
- instructor_id
- duration_weeks

### enrolments

Stores users enrolled in courses.

Important fields include:

- enrolment_id
- course_id
- user_id
- enrolled_at
- progress_pct

### lessons

Stores lessons belonging to courses.

Important fields include:

- lesson_id
- course_id
- title
- content

### lesson_completions

Tracks lessons completed by users.

### certificates

Stores certificates issued after course completion.

Important fields include:

- certificate_id
- enrolment_id
- issued_at
- certificate_no

---

## 8. Installation and Setup

### Step 1: Install XAMPP

Install XAMPP with:

- Apache
- MySQL
- PHP
- phpMyAdmin

---

### Step 2: Start Apache and MySQL

Open XAMPP Control Panel.

Start:

```text
Apache
MySQL
```

Both services should be running.

---

### Step 3: Copy the Project

Copy the project folder into:

```text
C:\xampp\htdocs\
```

The final location should be:

```text
C:\xampp\htdocs\women_empowerment_system
```

---

### Step 4: Create the Database

Open:

```text
http://localhost/phpmyadmin
```

Create a database named:

```text
women_empowerment
```

---

### Step 5: Import Database Schema

Select the:

```text
women_empowerment
```

database.

Import:

```text
schema.sql
```

This creates the required database tables.

---

### Step 6: Insert Seed Data

Import:

```text
seed.sql
```

This inserts initial/sample data such as courses, lessons and test users where provided.

---

### Step 7: Configure Database Connection

Open:

```text
config/database.php
```

Confirm that the database settings match your MySQL configuration.

Default configuration:

```text
Host: localhost
Port: 3306
Database: women_empowerment
Username: root
Password: empty
```

---

## 9. Running the Project

After starting Apache and MySQL, open:

```text
http://localhost/women_empowerment_system/public/
```

The application homepage should appear.

---

## 10. Main Routes

### Home

```text
http://localhost/women_empowerment_system/public/
```

### Login

```text
http://localhost/women_empowerment_system/public/auth.php?page=login
```

### Registration

```text
http://localhost/women_empowerment_system/public/auth.php?page=register
```

### Admin

```text
http://localhost/women_empowerment_system/public/admin.php
```

### Course Search API

```text
http://localhost/women_empowerment_system/public/api/search_courses.php?search=Digital
```

---

## 11. User Features

A registered user can:

- Register an account
- Log in
- Browse courses
- View course details
- Enrol in courses
- View enrolled courses
- Access lessons
- Read study materials
- Complete lessons
- Track progress
- Complete courses
- Receive certificates
- View certificates

---

## 12. Administrator Features

The administrator can:

- Log in to the admin dashboard
- View dashboard information
- Create courses
- Edit courses
- Delete courses
- View courses
- Manage lessons
- Add notes/study materials
- Edit notes
- Delete notes
- View enrolments
- Manage certificates
- View reports

---

## 13. Course Search API

The project provides a JSON API for searching courses.

Example:

```text
http://localhost/women_empowerment_system/public/api/search_courses.php?search=Digital
```

The endpoint returns course information in JSON format.

JavaScript Fetch API is used to communicate with the endpoint without reloading the page.

Example functionality:

```text
User enters a search term
        ↓
JavaScript captures the input
        ↓
Fetch API sends request
        ↓
PHP API searches the database
        ↓
JSON response is returned
        ↓
Courses are displayed dynamically
```

---

## 14. Authentication

Users can register and log in through the authentication system.

Passwords are not stored as plain text.

The project uses:

```php
password_hash()
```

when creating passwords and:

```php
password_verify()
```

when checking login credentials.

---

## 15. User Roles

The system uses role-based access control.

Possible roles include:

```text
admin
woman
instructor
```

Administrators have access to administrative functions.

Normal users can access learning features available to them.

---

## 16. Security

The project includes several security measures.

### Password Security

Passwords are stored using secure password hashing.

### Prepared Statements

PDO prepared statements are used for database queries to reduce SQL injection risks.

### Output Escaping

User-controlled output is escaped using:

```php
htmlspecialchars()
```

### CSRF Protection

CSRF tokens are used for protected forms where implemented.

### Server-Side Validation

Important form data is validated on the server.

### Client-Side Validation

JavaScript validation is also used to provide immediate feedback to users.

### Sessions

PHP sessions are used to manage authenticated users.

---

## 17. JavaScript Features

The project uses JavaScript for:

- Form validation
- DOM manipulation
- Events
- Course search
- Fetch API/AJAX
- Dynamic content updates
- User feedback

The JavaScript file is located at:

```text
public/js/script.js
```

---

## 18. CSS

The main stylesheet is located at:

```text
css/style.css
```

The stylesheet provides:

- Responsive layout
- Navigation styling
- Course cards
- Dashboard styling
- Forms
- Buttons
- Certificate presentation
- Mobile-friendly design

---

## 19. Courses Included

The system can contain courses such as:

### Digital Skills for Women

Lessons may include:

- Introduction to Digital Skills
- Computer Basics
- Using the Internet
- Digital Safety

### Entrepreneurship and Business

Lessons include:

- Developing a Business Idea
- Business Planning
- Marketing Your Business
- Managing Business Finances

### Financial Literacy

Lessons include:

- Understanding Money
- Budgeting
- Saving and Financial Planning

### Women Leadership

Lessons include:

- Introduction to Leadership
- Communication Skills
- Decision Making
- Teamwork

---

## 20. Course Completion

A user can study lessons belonging to an enrolled course.

As lessons are completed, the user's course progress is updated.

When the required course is completed, the system can mark the enrolment as:

```text
100%
```

and issue a certificate.

---

## 21. Certificates

Certificates are generated for users who successfully complete courses.

A certificate can contain information such as:

- Woman's name
- Course name
- Certificate number
- Issue date
- Completion information

The certificate is associated with the user's course enrolment.

---

## 22. Testing

Testing is documented in:

```text
TEST_PLAN.md
```

The test plan contains positive and negative test cases covering areas such as:

- Registration
- Login
- Invalid login
- Course creation
- Course editing
- Course deletion
- Course enrolment
- Lesson access
- Course completion
- Certificate generation
- Search functionality
- Form validation

---

## 23. Troubleshooting

### Database Connection Failed

If you see:

```text
SQLSTATE[HY000] [2002]
No connection could be made because the target machine actively refused it
```

check that MySQL is running in XAMPP.

Also verify the database settings in:

```text
config/database.php
```

---

### Page Not Found

Check that the project is located inside:

```text
C:\xampp\htdocs\
```

and use:

```text
http://localhost/women_empowerment_system/public/
```

---

### CSS Not Loading

Check that:

```text
css/style.css
```

exists in the project root and that the PHP view uses the correct relative path.

---

### API Not Working

Check:

```text
public/api/search_courses.php
```

and verify that MySQL is running.

Test the API directly in the browser:

```text
http://localhost/women_empowerment_system/public/api/search_courses.php?search=Digital
```

---

## 24. Project Requirements

This project follows the required development skills:

### HTML5

- Semantic structure
- Forms
- Input fields
- Page layout

### CSS3

- Responsive design
- Styling
- Layout
- Navigation
- Cards
- Forms

### JavaScript

- DOM
- Events
- Validation
- Fetch/AJAX

### PHP

- Sessions
- Includes
- MVC
- PDO
- Prepared statements
- Server-side validation

### MySQL

- Relational database
- Primary keys
- Foreign keys
- Constraints
- Normalized tables

### JSON API

Course searching is provided through a JSON API.

---

## 25. Project Team

**Project:** Women Empowerment Courses System

**Institution:** University of Rwanda

**College:** College of Business and Economics

**School:** School of Business and Economics

**Department:** Business Information Technology (BIT)

**Academic Level:** Year 2

**Group:** Group 4

---

## 26. Demonstration

During the project demonstration, the following workflow can be shown:

```text
1. Open the website
        ↓
2. Register a new woman account
        ↓
3. Login
        ↓
4. View available courses
        ↓
5. Search for a course
        ↓
6. Enrol in a course
        ↓
7. Open lessons
        ↓
8. Read study materials
        ↓
9. Complete lessons
        ↓
10. Complete the course
        ↓
11. View generated certificate
        ↓
12. Login as administrator
        ↓
13. Demonstrate course/lesson management
```

---
My github repository is "BIT-Y3-G2-224014621-Women-Empowerment"

## 27. Conclusion

The Women Empowerment Courses System provides a simple online platform for women to access educational and empowerment courses.

The system combines frontend technologies, PHP backend development, MySQL database management, authentication, course enrolment, learning materials, progress tracking, certificates, JavaScript validation, and a JSON search API.

The project demonstrates practical implementation of HTML5, CSS3, JavaScript, PHP, MySQL, PDO, MVC architecture, security practices, and responsive web design.