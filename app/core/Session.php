<?php
/**
 * Hardened Session Manager
 * Implements security requirements (Task 4 - Q7):
 * - Secure cookie flags (HttpOnly, SameSite=Strict)
 * - Session Fixation mitigation (session_regenerate_id)
 * - Inactivity Session Timeout
 * - CSRF token generation and validation
 */

class Session {
    public static function init(): void {
        if (session_status() === PHP_SESSION_NONE) {
            // Ensure local session storage is writable
            $sessionDir = PROJECT_ROOT . '/storage/sessions';
            if (!is_dir($sessionDir)) {
                @mkdir($sessionDir, 0777, true);
            }
            if (is_dir($sessionDir) && is_writable($sessionDir)) {
                session_save_path($sessionDir);
            }

            // Hardening cookie params
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);

            session_set_cookie_params([
                'lifetime' => 0, // Until browser closes
                'path'     => '/',
                'domain'   => '',
                'secure'   => $isHttps,
                'httponly' => true,      // Mitigates cookie theft via XSS
                'samesite' => 'Strict'   // Mitigates CSRF
            ]);

            session_start();

            // Check for session timeout
            if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > SESSION_TIMEOUT)) {
                self::destroy();
                session_start();
                $_SESSION['flash_error'] = 'Session timed out due to inactivity. Please log in again.';
            }
            $_SESSION['LAST_ACTIVITY'] = time();

            // Track page view count in session (Lab 5 Practical Exercise 1)
            $_SESSION['page_views'] = ($_SESSION['page_views'] ?? 0) + 1;

            // Track total site visits in persistent cookie (Lab 5 Practical Exercise 2 with Secure Flags)
            $cookieOptsYear = [
                'expires'  => time() + (86400 * 365),
                'path'     => '/',
                'secure'   => $isHttps,
                'httponly' => true,
                'samesite' => 'Lax'
            ];

            if (!isset($_COOKIE['visit_count'])) {
                setcookie('visit_count', '1', $cookieOptsYear);
                $_COOKIE['visit_count'] = '1';
            } else {
                $newCount = (int)$_COOKIE['visit_count'] + 1;
                setcookie('visit_count', (string)$newCount, $cookieOptsYear);
                $_COOKIE['visit_count'] = (string)$newCount;
            }

            // Track last visit timestamp in persistent cookie (Lab 5 Practical Exercise 2)
            if (!isset($_COOKIE['last_visit'])) {
                setcookie('last_visit', date('M d, Y h:i A'), $cookieOptsYear);
                $_COOKIE['last_visit'] = date('M d, Y h:i A');
            }
        }
    }

    /**
     * Get theme preference from Cookie (Lab 5 Practical Exercise 3)
     */
    public static function getTheme(): string {
        return $_COOKIE['user_theme'] ?? 'light';
    }

    /**
     * Set theme preference via Cookie (Lab 5 Practical Exercise 3)
     */
    public static function setTheme(string $theme): void {
        $allowed = ['light', 'dark'];
        $cleanTheme = in_array($theme, $allowed, true) ? $theme : 'light';
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
        setcookie('user_theme', $cleanTheme, [
            'expires'  => time() + (86400 * 30),
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        $_COOKIE['user_theme'] = $cleanTheme;
    }

    public static function regenerate(): void {
        session_regenerate_id(true);
    }

    public static function set(string $key, $value): void {
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }

    public static function has(string $key): bool {
        return isset($_SESSION[$key]);
    }

    public static function remove(string $key): void {
        unset($_SESSION[$key]);
    }

    public static function destroy(): void {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    public static function setFlash(string $type, string $message): void {
        $_SESSION['flash_' . $type] = $message;
    }

    public static function getFlash(string $type): ?string {
        if (isset($_SESSION['flash_' . $type])) {
            $msg = $_SESSION['flash_' . $type];
            unset($_SESSION['flash_' . $type]);
            return $msg;
        }
        return null;
    }

    public static function getCsrfToken(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function validateCsrfToken(?string $token): bool {
        return !empty($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }
}
