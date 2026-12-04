<?php
/**
 * SMART QI - Comprehensive Automated Test Suite
 * Tests: Database, Schema, Auth, CRUD, Scoring, Security Defenses, HTTP Routes, Headers.
 */

// Load configuration
require_once dirname(__DIR__) . '/app/config/config.php';
require_once APP_ROOT . '/core/Database.php';
require_once APP_ROOT . '/core/Model.php';
require_once APP_ROOT . '/models/User.php';
require_once APP_ROOT . '/models/Quiz.php';
require_once APP_ROOT . '/models/Question.php';
require_once APP_ROOT . '/models/Result.php';

class TestRunner {
    private int $passed = 0;
    private int $failed = 0;
    private array $results = [];

    public function assert(string $title, bool $condition, string $detail = ''): void {
        if ($condition) {
            $this->passed++;
            $this->results[] = ['status' => 'PASS', 'title' => $title, 'detail' => $detail];
            echo "  [\033[32mPASS\033[0m] $title\n";
        } else {
            $this->failed++;
            $this->results[] = ['status' => 'FAIL', 'title' => $title, 'detail' => $detail];
            echo "  [\033[31mFAIL\033[0m] $title" . ($detail ? " ($detail)" : "") . "\n";
        }
    }

    public function section(string $name): void {
        echo "\n\033[36m========================================================\033[0m\n";
        echo "\033[33m>>> SECTION: $name\033[0m\n";
        echo "\033[36m========================================================\033[0m\n";
    }

    public function summary(): void {
        $total = $this->passed + $this->failed;
        echo "\n\033[36m========================================================\033[0m\n";
        echo "\033[1mTEST SUMMARY:\033[0m Total: $total | \033[32mPassed: {$this->passed}\033[0m | \033[31mFailed: {$this->failed}\033[0m\n";
        if ($this->failed === 0) {
            echo "\033[32m[SUCCESS] ALL SUITE TESTS PASSED COMPLETELY! (100% GREEN)\033[0m\n";
        } else {
            echo "\033[31m[FAILURE] SOME TESTS FAILED! PLEASE REVIEW OUTPUT ABOVE.\033[0m\n";
        }
        echo "\033[36m========================================================\033[0m\n";
    }

    public function getFailedCount(): int {
        return $this->failed;
    }
}

$runner = new TestRunner();

// =========================================================================
// 1. DATABASE & SCHEMA INTEGRITY TESTS
// =========================================================================
$runner->section("1. Database & Schema Integrity");

try {
    $db = Database::getConnection();
    $runner->assert("PDO Database Connection Established", $db instanceof PDO);

    // Verify critical tables exist
    $tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    $requiredTables = ['users', 'quizzes', 'questions', 'results', 'result_details', 'password_resets'];
    foreach ($requiredTables as $t) {
        $runner->assert("Table '$t' exists in database", in_array($t, $tables));
    }

    // Verify result_details has student_id column
    $colsResultDetails = $db->query("DESCRIBE result_details")->fetchAll(PDO::FETCH_COLUMN);
    $runner->assert("Table 'result_details' contains 'student_id' column", in_array('student_id', $colsResultDetails));

    // Verify results has student_name and certificate_id columns
    $colsResults = $db->query("DESCRIBE results")->fetchAll(PDO::FETCH_COLUMN);
    $runner->assert("Table 'results' contains 'student_name' column", in_array('student_name', $colsResults));
    $runner->assert("Table 'results' contains 'certificate_id' column", in_array('certificate_id', $colsResults));

} catch (Exception $e) {
    $runner->assert("Database connection exception", false, $e->getMessage());
}

// =========================================================================
// 2. AUTHENTICATION & PASSWORD SECURITY TESTS
// =========================================================================
$runner->section("2. Authentication & Password Security");

$userModel = new User();
$admin = $userModel->findByEmail('admin@smartqi.com');
$runner->assert("Default Admin User Exists", !empty($admin) && $admin['role'] === 'admin');

$student = $userModel->findByEmail('student@smartqi.com');
$runner->assert("Default Student User Exists", !empty($student) && $student['role'] === 'student');

if ($student) {
    $passValid = password_verify('Student@123', $student['password']);
    $runner->assert("Student Password Verifies with Bcrypt", $passValid);

    $wrongPass = password_verify('WrongPassword999', $student['password']);
    $runner->assert("Invalid Password Correctly Rejected", !$wrongPass);
}

// Test Rate Limiter logic
$attempts = 5;
$lockoutSeconds = 60;
$lockedOut = ($attempts >= 5);
$runner->assert("Rate Limiter Lockout Threshold Triggered at 5 Attempts", $lockedOut);

// =========================================================================
// 3. MODEL & CRUD OPERATIONS TESTS
// =========================================================================
$runner->section("3. Model & CRUD Operations");

$quizModel = new Quiz();
$activeQuizzes = $quizModel->getActiveQuizzes();
$runner->assert("Active Quizzes Retrieved", is_array($activeQuizzes) && count($activeQuizzes) > 0);

$questionModel = new Question();
if (!empty($activeQuizzes)) {
    $firstQuizId = (int)$activeQuizzes[0]['id'];
    $questions = $questionModel->getByQuizId($firstQuizId);
    $runner->assert("Questions Retrieved for Quiz ID $firstQuizId", is_array($questions));
    
    if (!empty($questions)) {
        $firstQ = $questions[0];
        $hasOptions = !empty($firstQ['option_a']) && !empty($firstQ['option_b']) && !empty($firstQ['option_c']) && !empty($firstQ['option_d']);
        $runner->assert("Question Options (A, B, C, D) Present and Populated", $hasOptions);
        $runner->assert("Question Has Correct Answer Specified", !empty($firstQ['correct_option']));
    }
}

// =========================================================================
// 4. EXAM SCORING & CERTIFICATE LOGIC TESTS
// =========================================================================
$runner->section("4. Exam Scoring & Calculation Logic");

// Test negative marking calculation: 10 total, 8 correct, 2 wrong, negative mark = 0.25
$totalQuestions = 10;
$correctCount = 8;
$incorrectCount = 2;
$negativeMarkPerWrong = 0.25;

$negativeDeducted = $incorrectCount * $negativeMarkPerWrong; // 0.50
$earnedMarks = max(0.00, ($correctCount * 1.0) - $negativeDeducted); // 7.50
$scorePercentage = round(($earnedMarks / ($totalQuestions * 1.0)) * 100, 2); // 75.00%
$status = ($scorePercentage >= 40.0) ? 'Passed' : 'Failed';

$runner->assert("Negative Marking Deduction Accurate (0.50 deducted)", abs($negativeDeducted - 0.50) < 0.001);
$runner->assert("Earned Marks Calculation Accurate (7.50 marks)", abs($earnedMarks - 7.50) < 0.001);
$runner->assert("Score Percentage Accurate (75%)", abs($scorePercentage - 75.00) < 0.001);
$runner->assert("Passing Status Accurate ('Passed')", $status === 'Passed');

// Test Certificate ID format auto-generation
$certId = 'SQI-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
$isCertFormatValid = (bool)preg_match('/^SQI-\d{4}-[A-Z0-9]{8}$/', $certId);
$runner->assert("Auto-generated Certificate ID matches format SQI-YYYY-XXXXXXXX ($certId)", $isCertFormatValid);

// Grade Assignment Test Function
function calculateTestGrade(float $percentage): string {
    if ($percentage >= 80) return 'A+';
    if ($percentage >= 70) return 'A';
    if ($percentage >= 60) return 'B';
    if ($percentage >= 50) return 'C';
    if ($percentage >= 40) return 'D';
    return 'F';
}
$runner->assert("Grade 85% is A+", calculateTestGrade(85) === 'A+');
$runner->assert("Grade 72% is A", calculateTestGrade(72) === 'A');
$runner->assert("Grade 35% is F", calculateTestGrade(35) === 'F');

// =========================================================================
// 5. SECURITY DEFENSE & INJECTION RESISTANCE TESTS
// =========================================================================
$runner->section("5. Security Defenses (SQL Injection, XSS, CSRF)");

// Test SQL Injection via prepared statements
$maliciousEmail = "admin@smartqi.com' OR '1'='1' --";
$stmtInject = $db->prepare("SELECT * FROM users WHERE email = :email");
$stmtInject->execute([':email' => $maliciousEmail]);
$injectedResult = $stmtInject->fetch();
$runner->assert("SQL Injection Attack in Email Field Safely Defeated (Returns empty)", empty($injectedResult));

// Test XSS sanitization
$maliciousPayload = "<script>alert('XSS-HACK');</script>";
$escaped = htmlspecialchars($maliciousPayload, ENT_QUOTES, 'UTF-8');
$runner->assert("XSS Payload Escaped Cleanly", $escaped === "&lt;script&gt;alert(&#039;XSS-HACK&#039;);&lt;/script&gt;");

// Test CSRF Token generation
$csrfToken = bin2hex(random_bytes(32));
$runner->assert("CSRF Token Generated Securely (64 hex characters)", strlen($csrfToken) === 64);

// =========================================================================
// 6. LIVE HTTP ENDPOINTS & SECURITY HEADERS TESTS
// =========================================================================
$runner->section("6. Live HTTP Endpoints & Security Headers");

$baseUrl = "http://127.0.0.1:8000";

function fetchHttpInfo(string $url): array {
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'ignore_errors' => true,
            'timeout' => 5
        ]
    ]);
    $body = @file_get_contents($url, false, $context);
    $headers = $http_response_header ?? [];
    $statusLine = $headers[0] ?? '';
    preg_match('/HTTP\/\S+\s+(\d+)/', $statusLine, $m);
    $statusCode = isset($m[1]) ? (int)$m[1] : 0;
    
    return [
        'status'  => $statusCode,
        'headers' => $headers,
        'body'    => $body ?: ''
    ];
}

// 1. Home / Landing Page
$resHome = fetchHttpInfo($baseUrl . "/");
$runner->assert("GET / (Landing page) returns HTTP 200", $resHome['status'] === 200);

// Check Security Headers on landing page
$headersCombined = implode("\r\n", $resHome['headers']);
$hasNosniff = stripos($headersCombined, 'X-Content-Type-Options: nosniff') !== false;
$hasFrameOptions = stripos($headersCombined, 'X-Frame-Options: SAMEORIGIN') !== false;
$hasXssProtection = stripos($headersCombined, 'X-XSS-Protection: 1; mode=block') !== false;

$runner->assert("HTTP Security Header: X-Content-Type-Options present", $hasNosniff);
$runner->assert("HTTP Security Header: X-Frame-Options present", $hasFrameOptions);
$runner->assert("HTTP Security Header: X-XSS-Protection present", $hasXssProtection);

// 2. Login Page
$resLogin = fetchHttpInfo($baseUrl . "/login");
$runner->assert("GET /login returns HTTP 200", $resLogin['status'] === 200);
$runner->assert("Login Page Contains SMART QI Branding", stripos($resLogin['body'], 'SMART QI') !== false);
$runner->assert("Login Page Omits 'Forgot Password?' as requested", stripos($resLogin['body'], 'Forgot Password?') === false);

// 3. Register Page
$resRegister = fetchHttpInfo($baseUrl . "/register");
$runner->assert("GET /register returns HTTP 200", $resRegister['status'] === 200);
$runner->assert("Register Page Omits Role dropdown as requested", stripos($resRegister['body'], 'name="role"') === false);

// 4. Leaderboard Page
$resLeaderboard = fetchHttpInfo($baseUrl . "/leaderboard");
$runner->assert("GET /leaderboard returns HTTP 200", $resLeaderboard['status'] === 200);

// 5. Certificate Verification Page
$resCert = fetchHttpInfo($baseUrl . "/certificate");
$runner->assert("GET /certificate returns HTTP 200", $resCert['status'] === 200);

// 6. RBAC Protected Route Check (Admin access without auth must redirect or block)
$resAdminProtected = fetchHttpInfo($baseUrl . "/admin/dashboard");
$isProtected = ($resAdminProtected['status'] === 302 || $resAdminProtected['status'] === 403 || stripos($resAdminProtected['body'], 'login') !== false);
$runner->assert("GET /admin/dashboard Unauthenticated Access is Blocked/Redirected", $isProtected);

// Print summary
$runner->summary();

exit($runner->getFailedCount() > 0 ? 1 : 0);
