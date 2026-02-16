<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'car_rental_system');

// Application settings
define('SITE_NAME', 'CarGo Rental System');
define('SITE_URL', 'http://localhost/car-rental-platform/');
define('ADMIN_EMAIL', 'admin@cargo.com');

// Session settings
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>