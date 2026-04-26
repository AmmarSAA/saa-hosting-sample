<?php
/**
 * WordPress-style configuration
 * SAA Hosting will auto-replace DB constants during deployment
 */
define('DB_NAME',     'your_db_name');
define('DB_USER',     'your_db_user');
define('DB_PASSWORD', 'your_db_password');
define('DB_HOST',     'localhost');
define('DB_CHARSET',  'utf8mb4');

define('WP_DEBUG', false);
define('WP_HOME',    'http://localhost');
define('WP_SITEURL', 'http://localhost');

// Load the site
require_once __DIR__ . '/index.php';
