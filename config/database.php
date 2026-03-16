<?php
/**
 * Database Configuration
 * Update these values with your cPanel PostgreSQL credentials
 */

define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'marketing_db');
define('DB_USER', 'marketing_user');
define('DB_PASS', 'your_password_here');

/**
 * Get database connection
 */
function getDB() {
    static $db = null;
    if ($db === null) {
        try {
            $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;
            $db = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            // In production, log this error instead of displaying it
            die("Database connection failed. Please check your configuration.");
        }
    }
    return $db;
}
