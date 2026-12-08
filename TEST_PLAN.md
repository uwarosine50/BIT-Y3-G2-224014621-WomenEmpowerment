# WOMEN EMPOWERMENT COURSES - TEST PLAN

## 1. Purpose

This document describes the test cases used to verify that the Women Empowerment Courses system works correctly.

## 2. Test Cases

| Test ID | Test Description | Input | Expected Result |
|---|---|---|---|
| TC01 | Register new user | Valid username, email and password | Account created |
| TC02 | Register duplicate user | Existing email | Error displayed |
| TC03 | Login successfully | Correct email and password | User dashboard opens |
| TC04 | Login unsuccessfully | Incorrect password | Error displayed |
| TC05 | Search course | Digital Skills | Matching course displayed |
| TC06 | Search unavailable course | Unknown course | No courses found |
| TC07 | Enroll in course | Select available course | Enrollment saved |
| TC08 | Duplicate enrollment | Enroll in same course twice | Duplicate prevented |
| TC09 | View course notes | Open enrolled course | Lessons displayed |
| TC10 | Complete lesson | Click Finish Lesson | Lesson marked completed |
| TC11 | Complete all lessons | Finish every lesson | Progress reaches 100% |
| TC12 | View certificate | Complete all lessons | Certificate displayed |
| TC14 | Admin access | Login as administrator | Admin dashboard opens |
| TC15 | Certificate layout | Complete all lessons and open Certificates | Designed certificate shows learner, course, number, and issue date |
| TC16 | Print certificate | Click Print Certificate | Print preview shows the certificate in landscape without navigation/buttons |

## 3. Test Evidence

For submission, capture screenshots showing:

1. Home page.
2. Registration page.
3. Login page.
4. Courses page.
5. Live course search.
6. My Courses page.
7. Course notes.
8. Lesson completion.
9. Certificate.
10. Admin dashboard.
11. Certificate print preview.

## 4. Conclusion

Testing helps ensure that the system performs its required functions and handles invalid inputs appropriately.