<?php
// Application Configuration
session_start();

// Site settings
define('SITE_NAME', 'Event Management System');
define('SITE_URL', 'http://localhost/event_management_system/');

// Timezone
date_default_timezone_set('America/New_York');

// Error reporting (turn off in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>