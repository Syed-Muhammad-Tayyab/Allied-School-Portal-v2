<?php
// Copy this file to config/config.local.php and edit it for your machine.
// config.local.php is git-ignored, so your real password never reaches GitHub.

define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'allied_portal');
define('DB_USER', 'root');
define('DB_PASS', '');        // XAMPP default is an empty password
define('APP_DEBUG', false);   // true shows SQL errors in API responses — never on a live server
