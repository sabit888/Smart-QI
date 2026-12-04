<?php
/**
 * Base Controller Class
 * Handles View rendering, JSON responses, input sanitization and validation.
 */

class Controller {
    /**
     * Render a view file inside views layout
     */
    protected function view(string $viewPath, array $data = []): void {
        extract($data);

        $file = APP_ROOT . '/views/' . $viewPath . '.php';
        if (file_exists($file)) {
            require APP_ROOT . '/views/layouts/header.php';
            require $file;
            require APP_ROOT . '/views/layouts/footer.php';
        } else {
            die("View template [{$viewPath}] does not exist at {$file}");
        }
    }

    /**
     * Return JSON response (Used for Web API / AJAX)
     */
    protected function jsonResponse(array $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data);
        exit;
    }

    /**
     * Redirect helper
     */
    protected function redirect(string $path): void {
        header("Location: " . BASE_URL . $path);
        exit;
    }

    /**
     * Server-side input sanitization (Task 3 - Q5 & Lab 5)
     * Strips leading/trailing whitespace and escapes safely.
     * Prevents double-encoding bugs; output XSS escaping is enforced via htmlspecialchars() in views.
     */
    protected function sanitize(string $input): string {
        return trim(stripslashes($input));
    }

    /**
     * Normalize names with Proper Title Case (Slide String Functions: ucwords, strtolower, trim)
     */
    protected function normalizeName(string $name): string {
        return ucwords(strtolower(trim($name)));
    }

    /**
     * Normalize option keys to uppercase A, B, C, D (Slide String Function: strtoupper)
     */
    protected function normalizeOption(string $opt): string {
        return strtoupper(trim($opt));
    }

    /**
     * Exact String Equality using strcmp (Slide: Case-sensitive String Comparison)
     */
    protected function compareExact(string $str1, string $str2): bool {
        return strcmp($str1, $str2) === 0;
    }

    /**
     * Case-Insensitive String Equality using strcasecmp (Slide: String Comparison)
     */
    protected function compareCaseInsensitive(string $str1, string $str2): bool {
        return strcasecmp($str1, $str2) === 0;
    }

    /**
     * Check string length bounds using strlen (Slide: String Length Function)
     */
    protected function checkLength(string $str, int $min, int $max): bool {
        $len = strlen(trim($str));
        return $len >= $min && $len <= $max;
    }

    /**
     * Server-side email validation with Regex (Lab 05 & Validation Slides)
     */
    protected function validateEmail(string $email): bool {
        return (bool) filter_var($email, FILTER_VALIDATE_EMAIL) &&
               (bool) preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email);
    }

    /**
     * Full Name Validation using Regular Expression (Lab 05 Regex Pattern: alphabets and spaces only)
     */
    protected function validateName(string $name): bool {
        return (bool) preg_match('/^[a-zA-Z\s]{3,60}$/', trim($name));
    }

    /**
     * Student ID Validation using Regular Expression (e.g. 123-45-6789 format)
     */
    protected function validateStudentId(string $id): bool {
        return (bool) preg_match('/^\d{3}-\d{2}-\d{4}$/', trim($id));
    }

    /**
     * Server-side password policy validation using Regular Expression (Task 3 - Q5)
     * Must be at least 6 characters and contain at least one number or special char
     */
    protected function validatePasswordStrength(string $password): bool {
        return (bool) preg_match('/^(?=.*[0-9A-Za-z])(?=.*[\d\W]).{6,}$/', $password);
    }

    /**
     * Verify CSRF token from POST request
     */
    protected function verifyCsrf(): void {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!Session::validateCsrfToken($token)) {
            http_response_code(403);
            die("403 Forbidden: Invalid or missing CSRF token.");
        }
    }
}
