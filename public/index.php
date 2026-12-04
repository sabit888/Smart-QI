<?php
/**
 * Front Controller
 * Single entry point for all incoming requests (MVC pattern - Task 4 - Q8)
 */

require_once dirname(__DIR__) . '/app/config/config.php';
require_once APP_ROOT . '/core/Database.php';
require_once APP_ROOT . '/core/Session.php';
require_once APP_ROOT . '/core/AuthMiddleware.php';
require_once APP_ROOT . '/core/Router.php';

// HTTP Security Headers (OWASP Security Best Practices)
if (!headers_sent()) {
    header("X-Content-Type-Options: nosniff");
    header("X-Frame-Options: SAMEORIGIN");
    header("X-XSS-Protection: 1; mode=block");
    header("Referrer-Policy: strict-origin-when-cross-origin");
    header("Permissions-Policy: camera=(), microphone=(), geolocation=()");
}

// Initialize hardened session
Session::init();

// Initialize router and load route definitions
$router = new Router();
require_once PROJECT_ROOT . '/routes/web.php';

// Dispatch the current request
$router->dispatch();
