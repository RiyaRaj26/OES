# Online Examination System (OES) 🎓

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00000F?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

A comprehensive, interactive, and user-friendly Online Examination System built with PHP and MySQL. This application allows educational institutions to seamlessly manage exams, questions, and students, providing a streamlined experience for both educators and learners.

> **Note:** This is a college capstone project demonstrating full-stack web development skills using core PHP.

---

## 🚀 Features

### For Administrators & Teachers 👨‍🏫
- **Dashboard Overview:** Comprehensive view of system statistics.
- **Exam Management:** Create, edit, and schedule examinations (`create_exam.php`).
- **Question Bank:** Easily manage questions for different subjects and exams (`manage_questions.php`).
- **Result Tracking:** View and analyze student performance (`view_results.php`).

### For Students 👨‍🎓
- **Interactive Dashboard:** View upcoming and past exams (`student_dashboard.php`).
- **Real-time Exam Interface:** Take exams seamlessly with an intuitive UI (`take_exam.php`, `submit_exam.php`).
- **Instant Results:** Immediate feedback and performance analysis after exam submission (`exam_result.php`).

---

## 🛠️ Tech Stack
- **Backend:** PHP (Core)
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript (integrated with modern libraries for UI/UX enhancements like SweetAlert2 and Chart.js)

---

## ⚙️ Installation & Setup

Want to run this project locally? Follow these steps:

1. **Clone the repository:**
   ```bash
   git clone https://github.com/yourusername/Online-Examination-System.git
   ```

2. **Set up the Database:**
   - Open your MySQL management tool (e.g., phpMyAdmin).
   - Create a new database named `oes_db` (or as configured).
   - Import the provided SQL file: `database.sql`.

3. **Configure the Application:**
   - Open `config.php` and update the database credentials to match your local setup:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'oes_db'); // or your db name
     ```

4. **Run the Application:**
   - Place the project folder in your local web server's root directory (e.g., `htdocs` for XAMPP or `www` for WAMP).
   - Start Apache and MySQL.
   - Access the system via your browser: `http://localhost/OES/index.php`

---

## 📸 Screenshots
*(Coming Soon - Add screenshots of the dashboards and exam interface here!)*

* Example format for when you add images:
* `![Student Dashboard](screenshots/student_dashboard.png)`

---

## 🤝 Contributing
Contributions, issues, and feature requests are welcome! Feel free to check [issues page](https://github.com/yourusername/Online-Examination-System/issues).

## 📝 License
This project is open-source and available under the [MIT License](LICENSE).
