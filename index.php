<?php
require_once __DIR__ . '/config/app.php';

// Redirect to dashboard if logged in, otherwise to login
if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'dashboard/');
} else {
    header('Location: ' . BASE_URL . 'login.php');
}
exit;
