<?php
// config/config.php

session_start();

// Timezone Configuration
date_default_timezone_set('Asia/Karachi');
define('CURRENT_DATE', date('d-m-Y'));
define('CURRENT_DATE_DB', date('Y-m-d'));

// Base URL configuration
define('BASE_URL', 'http://localhost/pso_erp');
define('APP_NAME', 'PSO Filling Station ERP');

// Include database class
require_once __DIR__ . '/database.php';

// Helper function to check if logged in
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Redirect helper
function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit;
}
?>
