<?php
/**
 * Application Configuration
 */

// App Info
define('APP_NAME', 'Reyal CRM');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/CRM');

// Paths
define('APPROOT', dirname(__DIR__));
define('PUBROOT', dirname(__DIR__) . '/public');
define('URLROOT', 'http://localhost/CRM');

// Timezone
date_default_timezone_set('Asia/Manila');

// Security
define('SESSION_LIFETIME', 3600); // 1 hour
define('LOGIN_ATTEMPTS_LIMIT', 5);
define('ACCOUNT_LOCKOUT_TIME', 900); // 15 mins

// Mail Settings (Placeholders)
define('SMTP_HOST', '');
define('SMTP_USER', '');
define('SMTP_PASS', '');
define('SMTP_PORT', 587);
define('MAIL_FROM_ADDRESS', 'noreply@reyal.com');
define('MAIL_FROM_NAME', 'Reyal CRM System');
