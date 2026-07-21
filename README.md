# MS Solutions - Student Management System

An internal HR application for managing student records, built with PHP, HTML, and CSS.

**Repository Link:** [https://github.com/MarkRamy1/student-management-system](https://github.com/MarkRamy1/student-management-system)

## 🚀 Features Implemented
- **Registration Form:** Full server-side validation and sanitization.
- **Session Storage:** No database required; uses PHP `$_SESSION` for memory.
- **Students Directory:** Interactive table to view all registered students.
- **CRUD Operations:** Ability to Edit and Delete specific student records.
- **Live Dashboard:** Real-time statistics (Total, Average Score, Pass/Fail count).
- **Clean UI:** Responsive, enterprise-style design using custom CSS.

## 🛠️ Setup Instructions
1. Clone this repository to your local machine:
   `git clone https://github.com/MarkRamy1/student-management-system.git`
2. Navigate into the project folder.
3. Run the built-in PHP server using this command:
   `php -S localhost:8000`
4. Open your web browser and navigate to `http://localhost:8000`.

## 📂 Architecture & Git Workflow
- Uses a unified `header.php` and `footer.php` across all views.
- Centralized logic inside `includes/functions.php` to adhere to DRY principles.
- Built using an atomic, 10-step Git Commit workflow to isolate feature development.
