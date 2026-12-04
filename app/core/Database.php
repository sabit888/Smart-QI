<?php
/**
 * Database Singleton Class
 * Ensures a single shared PDO database connection instance.
 */

class Database {
    private static ?PDO $instance = null;

    private function __construct() {}
    private function __clone() {}

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $config = require APP_ROOT . '/config/database.php';
            $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset={$config['charset']}";

            try {
                self::$instance = new PDO($dsn, $config['user'], $config['password'], $config['options']);
            } catch (PDOException $e) {
                // Return secure generic error message to browser, prevent credential leakage
                die("Database connection failed. Please ensure MySQL server is running and database 'online_exam_db' is imported. (Error: " . htmlspecialchars($e->getMessage()) . ")");
            }
        }
        return self::$instance;
    }
}
