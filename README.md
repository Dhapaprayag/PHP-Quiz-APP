# PHP Web Tech Quiz Application

A complete, college-level multiple-choice quiz application built with core PHP, HTML, CSS, and Bootstrap.

## 🎯 Project Overview
This is a simple, no-database web-based quiz application designed for student projects and beginners. It features a modern, responsive user interface and evaluates the user's web development knowledge (HTML, CSS, JS, PHP). The application calculates correct answers, wrong answers, skipped questions, and provides a final percentage score along with personalized feedback.

## ✨ Features
- **10 Multiple-Choice Questions:** Covers fundamental web technology concepts.
- **Dynamic Rendering:** Questions are stored in a PHP array and rendered dynamically using loops.
- **Form Validation:** Secure form submission using the `POST` method.
- **Comprehensive Grading:** Calculates correct, wrong, and skipped questions.
- **Result Dashboard:** A beautiful, responsive dashboard displaying final score percentage and statistics.
- **Feedback Engine:** Gives customized feedback messages based on the student's performance score.
- **Retry Mechanism:** Allows users to retake the quiz with a single click.

## 🛠️ Technologies Used
- **Backend:** Core PHP 8+
- **Frontend Framework:** HTML5, Bootstrap 5
- **Styling:** Custom CSS, Google Fonts ('Outfit')
- **Icons:** FontAwesome 6

## 📁 File Structure
```
quiz-app/
├── index.php                 # Main quiz form interface
├── result.php                # Evaluates submission and shows dashboard
├── includes/
│   └── questions.php         # Data file storing questions in PHP arrays
├── assets/
│   └── css/
│       └── style.css         # Custom UI styling
└── README.md                 # Project documentation
```

## 🚀 How to Run Locally

### Prerequisites
You need a local web server with PHP support to run this application (e.g., XAMPP, WAMP, MAMP, or Laragon).

### Installation Steps
1. **Download/Clone the Repository:** Extract the files into your local server's document root directory (e.g., `C:\xampp\htdocs\quiz-app` for XAMPP).
2. **Start the Server:** Open your local server control panel (like XAMPP Control Panel) and start the **Apache** service.
3. **Open in Browser:** Navigate your web browser to `http://localhost/quiz-app/` (adjust the URL if you named the folder differently).

## 📸 Screenshots

*(You can replace these placeholders with actual screenshots of your running app)*

- **Quiz Interface:** The user fills out the answers on a clean card-based layout.
- **Result Dashboard:** Shows the calculated score, percentage circle, and statistics.

---
*Created as a college-level PHP demonstration project.*
