<?php
/**
 * Auth Middleware
 * Role-Based Access Control (RBAC) implementation (Task 4 - Q7)
 */

class AuthMiddleware {
    /**
     * Ensure the user is logged in
     */
    public static function requireAuth(): array {
        $user = Session::get('user');
        if (!$user) {
            $currentUri = $_SERVER['REQUEST_URI'] ?? '/';
            if ($currentUri !== '/login' && $currentUri !== '/logout') {
                Session::set('intended_url', $currentUri);
            }
            Session::setFlash('error', 'Please sign in to attempt examinations.');
            header("Location: " . BASE_URL . '/login');
            exit;
        }
        return $user;
    }

    /**
     * Ensure the authenticated user has 'admin' role
     */
    public static function requireAdmin(): array {
        $user = self::requireAuth();
        if ($user['role'] !== 'admin') {
            Session::setFlash('error', 'Access denied. Administrator privileges required.');
            header("Location: " . BASE_URL . '/student/dashboard');
            exit;
        }
        return $user;
    }

    /**
     * Ensure the authenticated user has 'student' role
     */
    public static function requireStudent(): array {
        $user = self::requireAuth();
        if ($user['role'] !== 'student' && $user['role'] !== 'admin') {
            Session::setFlash('error', 'Access restricted to students.');
            header("Location: " . BASE_URL . '/');
            exit;
        }
        return $user;
    }

    /**
     * Redirect if already logged in (for login/register pages)
     */
    public static function redirectIfAuthenticated(): void {
        $user = Session::get('user');
        if ($user) {
            if ($user['role'] === 'admin') {
                header("Location: " . BASE_URL . '/admin/dashboard');
            } else {
                header("Location: " . BASE_URL . '/student/dashboard');
            }
            exit;
        }
    }
}
