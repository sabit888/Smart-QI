# SMART QI: Online Examination and Quiz Management System

> **Course:** CIS324 - Web Engineering (Theory)  
> **Assignment Title:** Design, Development and Evaluation of a Dynamic Database-Driven Web Application  
> **Faculty:** Faculty of Science and Information Technology (FSIT)  
> **Department:** Department of Computing and Information System (CIS), Daffodil International University (DIU)  
> **Topic Bank ID:** #15 — Online Examination and Quiz Management System  

---

## 📌 1. Project Overview & Features

**SMART QI** is a secure, responsive, database-driven web application architected using modern **PHP (OOP / MVC)**, **MySQL (PDO with prepared statements)**, **HTML5**, **CSS3**, and asynchronous **JavaScript (Fetch API)**.

### Key Capabilities
- **Role-Based Access Control (RBAC):** Distinct interfaces and privileges for Administrators/Instructors and Students.
- **Entity 1 CRUD (Quizzes):** Instructors can create, review, update, publish/unpublish, and delete quizzes.
- **Entity 2 CRUD (Questions):** Multiple-choice questions (MCQs with options A-D, answer key, and marks) can be managed per quiz.
- **Interactive Timed Exams:** Sticky countdown timer, auto-submission upon timeout, question navigation, and real-time state feedback.
- **Asynchronous Web API (JSON):** Exam submission is handled without page reloading using the JavaScript `fetch()` API and a server-side JSON endpoint (`/api/quiz/submit`).
- **Comprehensive Scorecards:** Instant grading, percentage calculation, pass/fail status determination, and per-question answer audits.
- **Enterprise-Grade Security:** Protection against SQL Injection, XSS, CSRF, Session Fixation, and Weak Passwords.

---

## 🚀 2. Quick Setup & Installation Guide

### Option A: Running with XAMPP (Standard DIU Lab Setup)
1. Copy or clone the project folder into your XAMPP `htdocs` directory:
   ```bash
   C:\xampp\htdocs\online-exam-system
   ```
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open **phpMyAdmin** in your browser: `http://localhost/phpmyadmin`.
4. Import the provided SQL schema script:
   - Select **Import** tab.
   - Choose file: `database/schema.sql`.
   - Click **Go**. This creates the `online_exam_db` database and seeds sample quizzes and questions.
5. Access the application in your browser:
   ```
   http://localhost/online-exam-system/public
   ```
   *(Or `http://localhost/online-exam-system/` if mod_rewrite is enabled).*

### Option B: Running with PHP Built-in Server
From the project root:
```bash
cd public
php -S localhost:8000
```
Open `http://localhost:8000` in your web browser.

---

## 🔑 3. Test Login Credentials

| Role | Email Address | Password | Privileges |
| :--- | :--- | :--- | :--- |
| **Administrator / Teacher** | `admin@smartqi.com` | `Admin@123` | Full CRUD on Quizzes & Questions, View All Student Results & Audit Logs |
| **Student** | `student@smartqi.com` | `Student@123` | Browse Active Exams, Participate in Proctored Tests, View Scorecards & Certificates |

*(Note: Passwords are encrypted using PHP `password_hash()` with BCRYPT; no raw passwords exist in the database).*

---

## 🗄️ 4. Normalized Relational Database Design (Task 2 - Q4)

The database schema (`online_exam_db`) is normalized to **Third Normal Form (3NF)** with 6 related tables:

```
[users] 1 ────< [quizzes] 1 ────< [questions]
   │                 │                 │
   │                 │                 │
   └────────1 ───< [results] >─── 1 ───┘
                      │
                      └──1 ───< [result_details]

[password_resets] (email verification codes & expiration timestamps)
```

### Table Definitions & Primary/Foreign Keys:
1. **`users`**: `id` (PK), `name`, `email` (UNIQUE), `password`, `role` (`admin`/`student`), `created_at`.
2. **`quizzes`** *(Entity 1 CRUD)*: `id` (PK), `title`, `category`, `description`, `duration_minutes`, `difficulty`, `pass_percentage`, `negative_marking`, `is_active`, `created_by` (FK $\rightarrow$ `users.id`), `created_at`.
3. **`questions`** *(Entity 2 CRUD)*: `id` (PK), `quiz_id` (FK $\rightarrow$ `quizzes.id`), `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option` (ENUM 'A','B','C','D'), `marks`, `explanation`, `created_at`.
4. **`results`**: `id` (PK), `user_id` (FK $\rightarrow$ `users.id`), `student_name`, `quiz_id` (FK $\rightarrow$ `quizzes.id`), `total_questions`, `correct_answers`, `incorrect_answers`, `unanswered_count`, `score_percentage`, `negative_marks_deducted`, `earned_marks`, `total_marks`, `status` (`Passed`/`Failed`), `time_taken_seconds`, `certificate_id` (UNIQUE), `attempted_at`.
5. **`result_details`**: `id` (PK), `result_id` (FK $\rightarrow$ `results.id`), `student_id`, `question_id` (FK $\rightarrow$ `questions.id`), `selected_option`, `is_correct`.
6. **`password_resets`**: `id` (PK), `email`, `code`, `expires_at`, `created_at`.

---

## 📂 5. MVC Directory Mapping (Task 4 - Q8)

The project cleanly follows the **Model-View-Controller (MVC)** design pattern:

```
online-exam-system/
├── .vscode/                 # VS Code launch (F5), tasks & workspace settings
│   ├── extensions.json
│   ├── launch.json
│   ├── settings.json
│   └── tasks.json
├── app/
│   ├── config/              # Application & PDO database configuration
│   │   ├── config.php
│   │   └── database.php
│   ├── core/                # Framework engine (Router, Session, Database, Middleware)
│   │   ├── AuthMiddleware.php
│   │   ├── Controller.php
│   │   ├── Database.php
│   │   ├── Model.php
│   │   ├── Router.php
│   │   └── Session.php
│   ├── models/              # Data models & SQL prepared queries (3NF Entities)
│   │   ├── Question.php
│   │   ├── Quiz.php
│   │   ├── Result.php
│   │   └── User.php
│   ├── controllers/         # HTTP & API request controllers
│   │   ├── AdminController.php
│   │   ├── ApiController.php
│   │   ├── AuthController.php
│   │   ├── CertificateController.php
│   │   ├── HomeController.php
│   │   └── StudentController.php
│   └── views/               # Presentation templates (HTML5 + PHP)
│       ├── admin/           # Instructor dashboard, quizzes, questions, results
│       ├── auth/            # Login, registration, password recovery
│       ├── errors/          # Custom HTTP error views (404)
│       ├── home/            # Landing page & leaderboard
│       ├── layouts/         # Shared header, navigation, footer
│       └── student/         # Dashboard, exam console, scorecard, certificates
├── database/                # SQL schema & seed data
│   └── schema.sql
├── public/                  # Web server document root
│   ├── css/
│   │   └── style.css        # Responsive CSS stylesheet
│   ├── js/
│   │   ├── exam.js          # Fetch API client, timer, palette & proctoring
│   │   ├── main.js          # UI interactions, theme toggle & search
│   │   └── qrcode.min.js    # Certificate QR code generator
│   ├── .htaccess            # Apache clean URL rewriting
│   ├── favicon.svg          # Site brand icon
│   ├── index.php            # Front controller entry point
│   └── robots.txt           # Crawler rules
├── routes/                  # Centralized HTTP & API route definitions
│   └── web.php
├── storage/                 # Runtime session storage
│   └── sessions/
├── tests/                   # Automated verification & security test suite
│   └── run_all_tests.php
├── .editorconfig            # Cross-editor formatting rules
├── .env.example             # Sample environment variables
├── .gitignore               # Git exclusions for secrets & runtime files
├── .htaccess                # Root redirect to public/
├── composer.json            # PHP package metadata & run/test scripts
├── DEPLOYMENT.md            # XAMPP, Nginx & Docker deployment guide
├── docker-compose.yml       # Container stack definition
├── Dockerfile               # PHP 8.2-FPM production image
├── nginx.conf               # Production Nginx server config
├── README.md                # Project documentation
└── Start SMART QI.bat       # 1-click launcher (starts MySQL + PHP + opens browser)
```

---

## 📝 6. Assignment Task Justifications & Academic Evidence

### Task 1: Web Development Fundamentals (Q1, Q2)
- **Q1 (Browser Request/Response Lifecycle):** Traces user interactions from DNS resolution to TCP/HTTP handshake $\rightarrow$ Web Server routing to `public/index.php` $\rightarrow$ Controller execution $\rightarrow$ PDO querying MySQL $\rightarrow$ View rendering HTML/CSS $\rightarrow$ Browser rendering DOM.
- **Q2 (WDLC Phases & Standards):**
  1. *Semantic HTML5:* Meaningful tags (`<nav>`, `<section>`, `<header>`, `<footer>`, `<form>`).
  2. *Responsive Web Design:* CSS Flexbox/Grid layout adaptable across mobile, tablet, and desktop viewports.
  3. *Color Contrast & Accessibility:* WCAG AA compliance with dark slate text (`#1e293b`) on pure white/soft gray backgrounds (`#f8fafc`).

### Task 2: Front-End and Back-End with PHP & MySQL (Q3, Q4)
- **Q3 (Functional Pages & Language Constructs):**
  - Includes 7 distinct functional pages: (1) Landing Home, (2) Login/Register, (3) Admin Dashboard, (4) Quiz Management, (5) Question Management, (6) Interactive Exam Room, (7) Detailed Result Breakdown.
  - Applies PHP operators (arithmetic for score calculations, logical for RBAC), loops (`foreach` to render questions and history), associative arrays, superglobals (`$_POST`, `$_GET`, `$_SESSION`), and persistent sessions.
- **Q4 (Relational Database & CRUD):**
  - Normalized 3NF design with cascading constraints.
  - Complete CRUD on Entity 1 (`quizzes`) and Entity 2 (`questions`) with 100% prepared statement parameter binding (`PDO::prepare()`).

### Task 3: Security & Web API Integration (Q5, Q6)
- **Q5 (Input Validation, Sanitization & Threats Mitigated):**
  1. *SQL Injection (SQLi):* Fully mitigated by utilizing parameterized PDO prepared statements throughout all models.
  2. *Cross-Site Scripting (XSS):* Sanitized user input using `htmlspecialchars(trim(...), ENT_QUOTES, 'UTF-8')` before HTML rendering.
  3. *Weak Password Storage:* Passwords hashed via standard `password_hash($pwd, PASSWORD_BCRYPT)`.
  4. *Cross-Site Request Forgery (CSRF):* Cryptographically secure tokens checked on all state-altering POST requests.
- **Q6 (Web API JSON Endpoint vs Traditional Submission):**
  - Implemented endpoint: `POST /api/quiz/submit`.
  - Frontend consumption: In `public/js/exam.js`, answers are submitted asynchronously using `fetch()`.
  - *Comparison:* Traditional form submission causes a disruptive full-page refresh, destroys client-side timer states, and increases bandwidth consumption. The Web API + Fetch approach provides a seamless SPA-like user experience, lower latency, decoupled client/server interaction, and prevents accidental double-submissions.

### Task 4: Security Evaluation, Architecture & Conclusion (Q7, Q8, Q9)
- **Q7 (State Management Hardening):**
  - `session_regenerate_id(true)` prevents session fixation upon login.
  - Session cookies configured with `HttpOnly` (preventing JS cookie theft) and `SameSite=Strict`.
  - 30-minute inactivity timeout automatically invalidates stale sessions.
  - Persistent 30-day "Remember Me" cookie (`setcookie('remember_user', ...)`).
  - Theme preference cookie (`setcookie('user_theme', ...)`).
  - Page visit counter cookie (`setcookie('visit_count', ...)`).
- **Q8 (MVC vs Procedural Analysis):**
  - Separation of concerns ensures database logic (`models/`), request handling (`controllers/`), and presentation (`views/`) are decoupled, dramatically improving maintainability, modularity, and testability compared to spaghetti procedural scripts.
- **Q9 (Conclusion & Future Work):**
  - *Main Limitation:* Current evaluation supports single-choice MCQs; subjective/essay questions require manual grading.
  - *Future Enhancement:* Integration of AI-driven automated grading for descriptive answers and real-time webcam proctoring.

---

## 📚 7. Course Slide & Lab Manual Method Mapping Table

This table maps each uploaded course lecture slide and lab manual from Daffodil International University (CIS324 Web Engineering - Md. Safayat Hossain) directly to its code implementation:

| Lecture / Lab Topic | Concepts & Specific Functions Taught | Project Implementation File(s) & Features |
| :--- | :--- | :--- |
| **L1 & L2: PHP Fundamentals** | Syntax, constants (`define`), data types, `date()`, string concatenation (`.`) | `app/config/config.php` (`define('APP_ROOT', ...)`), `app/views/layouts/footer.php` (`date('Y')`), dynamic URL construction |
| **L2 (Part 2): Operators** | Assignment (`+=`, `-=`, `.=`), Comparison (`==`, `===`, `!=`), Logical (`&&`, `\|\|`), Ternary operator | `app/core/Controller.php`, `app/models/Result.php`, `app/views/student/take_exam.php` |
| **L3: Control Structures** | `if`, `else if`, `else`, `switch` with `case`, `break`, `default` | `app/controllers/ApiController.php` (`switch($_SERVER['REQUEST_METHOD'])`), `app/views/student/result_view.php` grade calculation |
| **L4 & Lab 4: Loops & Arrays** | Loops (`for`, `while`, `foreach` key=>value), Indexed Arrays, Associative Arrays, `sort()`, `rsort()`, `asort()`, `arsort()` | `app/models/Result.php` (`getLeaderboard()` using `usort()` & ranking `foreach`), `app/views/home/leaderboard.php` (Podium & table display), `app/views/admin/diagnostics.php` (live sorting demo) |
| **L5 & Lab 5: Forms & Superglobals** | `$_GET` vs `$_POST`, Form validation, Radio buttons, Checkboxes, Hidden CSRF input, Dropdown select | `app/views/auth/login.php`, `app/views/student/take_exam.php` (MCQ radio option boxes), `app/views/home/leaderboard.php` (GET filter dropdown) |
| **L6 & Lab 6: Database (MySQLi & PDO)** | 5 Connection steps of MySQLi (`mysqli_connect`, check, `mysqli_query`, `mysqli_fetch_assoc`, `mysqli_close`) vs PDO Prepared Statements | `app/core/Database.php` (Singleton PDO), `app/views/admin/diagnostics.php` (Live dual-engine benchmark: executes both procedural MySQLi and OOP PDO side-by-side with execution time) |
| **L7: Functions & Scope** | User-defined functions, arguments, return type hinting, parameter passing | `app/core/Controller.php` (reusable helpers), `app/core/Session.php`, `app/models/` helper methods |
| **L8 & L9 & Lab 5: State Management** | Cookies (`setcookie()`, `$_COOKIE`), Sessions (`session_start()`, `$_SESSION`, `session_destroy()`), Theme Switcher, Page View counter, Remember Me | `app/core/Session.php` (`init()`, `getTheme()`, `setTheme()`), `app/controllers/ApiController.php` (`toggleTheme()`), `app/views/layouts/footer.php` (cookie/session counters), `app/views/auth/login.php` (Remember Me) |
| **L10: Web APIs (REST)** | REST principles, JSON over XML, `header('Content-Type: application/json')`, `file_get_contents('php://input')`, `json_decode()`, HTTP verbs & status codes (200, 201, 400, 401, 404, 500) | `app/controllers/ApiController.php` (`submitQuiz()`, `toggleTheme()`, `leaderboard()`, `quizzes()`), client-side Fetch API in `public/js/exam.js` and `public/js/main.js` |
| **Lab 5 Manual: Validation & Strings** | String functions: `strlen()`, `trim()`, `stripslashes()`, `htmlspecialchars()`, `strcmp()`, `strcasecmp()`, `ucwords()`, `strtolower()`, `strtoupper()`. Regex: `preg_match()` | `app/core/Controller.php` (`normalizeName()`, `compareExact()`, `compareCaseInsensitive()`, `validateName()`, `validateStudentId()`, `validateEmail()`), `app/controllers/AuthController.php` (registration & login) |

---

## 🎯 8. Verification of 8 Core Requirements

1. **Real-Life Website Feel:**
   - Real academic branding (Daffodil International University - Dept. of CIS).
   - Real CS/CIS courses (CIS324 Web Engineering, CIS231 Database Systems, CIS134 Data Structures, Cyber Security).
   - Interactive exam room, instant scorecard generation, printable PDF certificate/scorecard, and Class Leaderboard.
2. **Interactive UI / UX:**
   - Dark Mode / Light Mode toggle with instant DOM update and 30-day persistent cookie.
   - Interactive question palette (Answered, Marked for Review, Unvisited).
   - Live countdown timer with warning animations under 60 seconds and auto-submit.
   - Dynamic Leaderboard podium for top academic achievers.
3. **Better Responsiveness:**
   - Mobile-first responsive navigation bar, flexible grid layouts, fluid typography, touch-friendly option cards.
4. **Efficiency (High Performance):**
   - Singleton PDO connection pool.
   - 3NF relational database with indexed foreign keys.
   - Asynchronous JSON Web API eliminating full page refreshes.
5. **Fix Errors & Reliability:**
   - Resilient writable session path (`storage/sessions/`).
   - Null coalescing operators (`??`) and strict type hints preventing PHP warnings.
   - Graceful fallback for cookies and sessions.
6. **User Friendliness:**
   - Demo Credentials on login page for effortless evaluation.
   - Question review flagging, answer clearing, and confirmation alerts before submission.
   - Clean, professional university styling.
7. **Security and Privacy:**
   - 100% Prepared Statements preventing SQL Injection.
   - `htmlspecialchars()` HTML entity encoding preventing Cross-Site Scripting (XSS).
   - Cryptographic CSRF tokens preventing Cross-Site Request Forgery.
   - BCRYPT password hashing (`PASSWORD_BCRYPT`).
   - Session fixation protection via `session_regenerate_id(true)` and 30-minute inactivity auto-timeout.
   - Role-Based Access Control (RBAC) separating Admin/Instructor from Student interfaces.
8. **Exam Reports & Password Recovery:**
   - Detailed participation breakdown per quiz and filter by examination on `/admin/results`.
   - Complete email verification code and password reset workflow (`/forgot-password`).
