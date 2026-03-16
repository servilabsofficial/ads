<?php
/**
 * Root index - redirect to dashboard or login
 */
require_once __DIR__ . '/config/app.php';

if (isLoggedIn()) {
    header('Location: /dashboard/');
} else {
    header('Location: /login.php');
}
exit;
