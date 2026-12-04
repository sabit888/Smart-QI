<?php
/**
 * Application Configuration
 * SMART QI - Online Examination System
 */

// Define application root directory
define('APP_ROOT', dirname(__DIR__));
define('PROJECT_ROOT', dirname(APP_ROOT));

// Timezone
date_default_timezone_set('Asia/Dhaka');

// Session timeout period (1800 seconds = 30 minutes)
define('SESSION_TIMEOUT', 1800);

// Default site name
define('APP_NAME', 'SMART QI');
define('APP_SUBTITLE', 'Online Examination and Quiz Management System');

// Helper to determine the dynamic base URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$baseUrl = rtrim($protocol . $host . $scriptName, '/');

// Base URL definition
define('BASE_URL', $baseUrl);
