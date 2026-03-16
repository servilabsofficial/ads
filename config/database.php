<?php
// Database Configuration
// Update these values with your cPanel PostgreSQL credentials

define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'ads_marketing');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');

function getDBConnection() {
    $conn_string = sprintf(
        "host=%s port=%s dbname=%s user=%s password=%s",
        DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS
    );

    $conn = pg_connect($conn_string);

    if (!$conn) {
        // In production, log this error instead of displaying it
        die("Database connection failed.");
    }

    return $conn;
}
