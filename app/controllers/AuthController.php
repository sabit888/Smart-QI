<?php
/**
 * Auth Controller
 * Handles user login, registration, and logout with strict input validation and session security.
 */

require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/models/User.php';

class AuthController extends Controller {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function showLogin(): void {
        AuthMiddleware::redirectIfAuthenticated();
        $this->view('auth/login', ['pageTitle' => 'Sign In']);
    }

    public function login(): void {
        AuthMiddleware::redirectIfAuthenticated();
        $this->verifyCsrf();

        // Rate Limiting Defense (Brute Force Protection)
        $lockoutUntil = (int) Session::get('login_lockout_until', 0);
        if (time() < $lockoutUntil) {
            $remaining = $lockoutUntil - time();
            Session::setFlash('error', "Too many failed attempts. Login is temporarily locked. Please wait {$remaining} second(s).");
            $this->redirect('/login');
        }

        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        // Validation
        if (empty($email) || empty($password)) {
            Session::setFlash('error', 'Please provide both email and password.');
            $this->redirect('/login');
        }

        if (!$this->validateEmail($email)) {
            Session::setFlash('error', 'Invalid email address format.');
            $this->redirect('/login');
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $attempts = (int) Session::get('login_attempts', 0) + 1;
            Session::set('login_attempts', $attempts);
            if ($attempts >= 5) {
                Session::set('login_lockout_until', time() + 60); // 60s lockout
                Session::set('login_attempts', 0);
                Session::setFlash('error', 'Too many failed login attempts. Temporarily locked for 60 seconds.');
            } else {
                $left = 5 - $attempts;
                Session::setFlash('error', "Invalid credentials. Please check your email and password. ({$left} attempt(s) remaining)");
            }
            $this->redirect('/login');
        }

        // Reset rate limiter on successful authentication
        Session::remove('login_attempts');
        Session::remove('login_lockout_until');

        // Remember Me 30-Day Cookie with Secure Flags (Lecture 5 & 8)
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
        if (isset($_POST['remember_me'])) {
            setcookie('remember_user', $email, [
                'expires'  => time() + (86400 * 30),
                'path'     => '/',
                'secure'   => $isHttps,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
        } else {
            setcookie('remember_user', '', [
                'expires'  => time() - 3600,
                'path'     => '/',
                'secure'   => $isHttps,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
        }

        // Session Hardening: Regenerate ID to mitigate Session Fixation (Task 4 - Q7)
        Session::regenerate();

        // Store user state in session
        Session::set('user', [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role']
        ]);

        Session::setFlash('success', "Welcome back, " . htmlspecialchars($user['name']) . "!");
        $intended = Session::get('intended_url');
        if (!empty($intended)) {
            Session::remove('intended_url');
            $this->redirect($intended);
        } else {
            $this->redirect('/');
        }
    }

    public function showRegister(): void {
        AuthMiddleware::redirectIfAuthenticated();
        $this->view('auth/register', ['pageTitle' => 'Create Account']);
    }

    public function register(): void {
        AuthMiddleware::redirectIfAuthenticated();
        $this->verifyCsrf();

        $rawName = $_POST['name'] ?? '';
        $name = $this->normalizeName($this->sanitize($rawName)); // ucwords(strtolower(trim()))
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        // Always assign least-privilege 'student' role on public registration (prevent privilege escalation)
        $role = 'student';

        // Validation Checks using Slide Regex & String Functions
        if (empty($name) || empty($email) || empty($password)) {
            Session::setFlash('error', 'All fields are required.');
            $this->redirect('/register');
        }

        if (!$this->checkLength($name, 3, 100)) {
            Session::setFlash('error', 'Name must be between 3 and 100 characters (strlen validation).');
            $this->redirect('/register');
        }

        if (!$this->validateName($name)) {
            Session::setFlash('error', 'Name must contain only alphabetic characters and spaces (Regex: ^[a-zA-Z\s]+$).');
            $this->redirect('/register');
        }

        if (!$this->validateEmail($email)) {
            Session::setFlash('error', 'Please enter a valid email address matching standard format.');
            $this->redirect('/register');
        }

        // Exact comparison with strcmp (Slide string function)
        if (!$this->compareExact($password, $confirmPassword)) {
            Session::setFlash('error', 'Passwords do not match (verified via strcmp).');
            $this->redirect('/register');
        }

        // Regex check for password policy
        if (!$this->validatePasswordStrength($password)) {
            Session::setFlash('error', 'Password must be at least 6 characters and include both letters and numbers/symbols.');
            $this->redirect('/register');
        }

        // Check uniqueness
        if ($this->userModel->findByEmail($email)) {
            Session::setFlash('error', 'This email is already registered. Please log in.');
            $this->redirect('/register');
        }

        // Create user
        $userId = $this->userModel->create($name, $email, $password, $role);

        if ($userId) {
            Session::setFlash('success', 'Registration successful! You can now log in.');
            $this->redirect('/login');
        } else {
            Session::setFlash('error', 'Failed to register account. Please try again.');
            $this->redirect('/register');
        }
    }

    public function logout(): void {
        Session::destroy();
        $this->redirect('/login');
    }

    // ========================================================
    // Forgot Password & Verification Flow
    // ========================================================

    public function showForgotPassword(): void {
        AuthMiddleware::redirectIfAuthenticated();
        $this->view('auth/forgot_password', ['pageTitle' => 'Forgot Password - Reset Verification']);
    }

    public function sendResetCode(): void {
        AuthMiddleware::redirectIfAuthenticated();
        $this->verifyCsrf();

        $email = strtolower(trim($_POST['email'] ?? ''));

        if (empty($email) || !$this->validateEmail($email)) {
            Session::setFlash('error', 'Please enter a valid academic/registered email address.');
            $this->redirect('/forgot-password');
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            Session::setFlash('error', 'No registered account was found matching this email address.');
            $this->redirect('/forgot-password');
        }

        // Generate 6-digit random code
        $code = str_pad((string)random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        // Save in database
        $this->userModel->createPasswordResetCode($email, $code);

        // Store reset email and dev preview in session
        Session::set('reset_email', $email);
        Session::set('reset_code_preview', $code);

        // Dispatch email
        $subject = "SMART QI - Password Reset Verification Code";
        $message = "Hello {$user['name']},\n\nYour 6-digit verification code to reset your password is: {$code}\n\nThis verification code expires in 15 minutes.\nIf you did not request a password reset, please disregard this email.";
        $headers = "From: noreply@smartqi.com\r\nReply-To: noreply@smartqi.com\r\nX-Mailer: PHP/" . phpversion();
        @mail($email, $subject, $message, $headers);

        Session::setFlash('success', "A 6-digit verification code has been dispatched to {$email}. Please enter it below.");
        $this->redirect('/verify-reset-code');
    }

    public function showVerifyCode(): void {
        AuthMiddleware::redirectIfAuthenticated();
        $resetEmail = Session::get('reset_email');
        if (!$resetEmail) {
            $this->redirect('/forgot-password');
        }

        $this->view('auth/verify_code', [
            'pageTitle'   => 'Enter Verification Code',
            'email'       => $resetEmail,
            'codePreview' => Session::get('reset_code_preview')
        ]);
    }

    public function verifyResetCode(): void {
        AuthMiddleware::redirectIfAuthenticated();
        $this->verifyCsrf();

        $email = Session::get('reset_email');
        $code = trim($_POST['code'] ?? '');

        if (!$email) {
            $this->redirect('/forgot-password');
        }

        if (empty($code) || strlen($code) !== 6 || !ctype_digit($code)) {
            Session::setFlash('error', 'Please enter a valid 6-digit numeric verification code.');
            $this->redirect('/verify-reset-code');
        }

        $isValid = $this->userModel->verifyPasswordResetCode($email, $code);

        if (!$isValid) {
            Session::setFlash('error', 'Invalid or expired verification code. Please check and try again.');
            $this->redirect('/verify-reset-code');
        }

        // Code verified successfully
        Session::set('reset_verified', true);
        Session::remove('reset_code_preview');
        Session::setFlash('success', 'Email verification confirmed! Please set your new password.');
        $this->redirect('/reset-password');
    }

    public function showResetPassword(): void {
        AuthMiddleware::redirectIfAuthenticated();
        if (!Session::get('reset_verified') || !Session::get('reset_email')) {
            $this->redirect('/forgot-password');
        }

        $this->view('auth/reset_password', [
            'pageTitle' => 'Set New Password',
            'email'     => Session::get('reset_email')
        ]);
    }

    public function resetPassword(): void {
        AuthMiddleware::redirectIfAuthenticated();
        $this->verifyCsrf();

        $email = Session::get('reset_email');
        if (!Session::get('reset_verified') || !$email) {
            $this->redirect('/forgot-password');
        }

        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($newPassword) || empty($confirmPassword)) {
            Session::setFlash('error', 'Please fill in both password fields.');
            $this->redirect('/reset-password');
        }

        if (!$this->checkLength($newPassword, 6, 128)) {
            Session::setFlash('error', 'Password must be at least 6 characters in length.');
            $this->redirect('/reset-password');
        }

        if (!$this->validatePasswordStrength($newPassword)) {
            Session::setFlash('error', 'Password must include both letters and numbers/symbols.');
            $this->redirect('/reset-password');
        }

        if (!$this->compareExact($newPassword, $confirmPassword)) {
            Session::setFlash('error', 'New password and confirm password do not match.');
            $this->redirect('/reset-password');
        }

        // Update password in database
        $this->userModel->updatePassword($email, $newPassword);
        $this->userModel->clearPasswordResetCodes($email);

        // Clear session flags
        Session::remove('reset_email');
        Session::remove('reset_verified');
        Session::remove('reset_code_preview');

        Session::setFlash('success', 'Your password has been successfully updated. You may now sign in.');
        $this->redirect('/login');
    }
}
